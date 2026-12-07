# Plano: integração das tarefas com o Google Agenda

Status (07/12/2026): plano escrito, aguardando requisitos da cliente (ver "Perguntas em aberto"). Nada implementado.
Feito antes, independente do Google: o prazo da tarefa (`tasks.date_due`) é `datetime` (migration de 07/12/2026), as
comparações com o dia usam `dateOnly()`, e a agenda mensal (`task.calendar`, menu Operacional → AGENDA) foi refeita.

## Objetivo

1. **Tarefas viram prazos no Google.** Cada tarefa pendente com prazo aparece na agenda do Google do responsável, na
   data e hora do `date_due`, e acompanha as mudanças feitas na plataforma (prazo, nome, responsável, conclusão,
   lixeira).
2. **A agenda pessoal aparece na plataforma.** Os compromissos do Google do usuário aparecem na AGENDA junto com as
   tarefas, para ele se organizar sem sair do sistema.

O que não entra na primeira versão:
- Mudanças feitas no Google voltarem para a tarefa (a plataforma é a fonte da verdade).
- Criar ou editar compromissos do Google pela plataforma.
- Escolher outras agendas do Google além da principal para exibir.

## Diferenças em relação ao ServiceFlow

O ServiceFlow (`serviceflow/docs/plano-agenda-google.md`) só **lê e edita compromissos do Google**; as tarefas nunca vão
para o Google. Aqui o centro é o contrário: **a tarefa é gravada no Google**, então cada tarefa precisa guardar o id do
evento e ser atualizada a cada mudança. Do ServiceFlow aproveitamos o desenho da conexão (OAuth por usuário, tokens
criptografados, sem SDK) e a leitura dos compromissos com cache curto.

Outras diferenças:
- A agenda daqui é Blade (`tasks/monthly_calendar.blade.php`), não Vue.
- Produção roda com `QUEUE_CONNECTION=sync`, sem worker de fila e sem cron do `schedule:run`. Ver decisão 6.
- O app do Google é outro: projeto e cliente OAuth próprios, com a marca SciBlock e o domínio `sciblock.xyz`.

## Decisões

1. **Cada usuário conecta a própria conta Google.** A conexão é do usuário (não da `Account`), porque a agenda é
   pessoal. Quem não conecta continua como hoje.
2. **A tarefa vai para a agenda do responsável (`user_id`)**, não de quem a criou. Trocar o responsável apaga o evento
   da agenda do antigo e cria na do novo (se ele tiver conectado).
3. **A tarefa entra como prazo com hora**, não como evento de dia inteiro (confirmado em 07/12/2026). Formato exato do
   evento em "Perguntas em aberto".
4. **Agenda separada "SciBlock" no Google**, criada pelo app na conexão. O usuário pode escondê-la, mudar a cor ou
   apagá-la sem misturar com a agenda pessoal, e ao desconectar ela é removida inteira. A leitura dos compromissos
   pessoais (objetivo 2) usa a agenda principal (`primary`), ignorando a "SciBlock" para não duplicar as tarefas.
5. **Sincronização só de ida (plataforma → Google).** Se o usuário mexer no evento pelo Google, a próxima alteração da
   tarefa sobrescreve. No evento vai o link para a tarefa e o aviso "Edite pela plataforma".
6. **Gravação no Google na hora, sem fila, mas sem travar o salvamento.** Com `QUEUE_CONNECTION=sync`, a chamada ao
   Google acontece dentro da requisição (cerca de 0,3 a 1 s). Se o Google falhar, a tarefa é salva mesmo assim e a
   falha fica em `tasks.google_sync_error`; um comando `google:sync-tasks` reenvia as pendentes. Quando houver cron no
   servidor, o comando entra no `schedule` (a cada 10 minutos). Fila de verdade (worker) fica para quando incomodar.
7. **Sem SDK do Google.** OAuth e Calendar chamados pelo `Http` do Laravel (como no ServiceFlow); poucos endpoints,
   sem dependência nova, testes com `Http::fake`. O `laravel/socialite` está no `composer.json` mas não é usado e não
   ajuda no refresh token; não usar.
8. **Privacidade dos compromissos pessoais.** A AGENDA permite ver as tarefas de outro usuário da conta, mas os
   compromissos do Google aparecem **só quando o usuário está vendo a própria agenda**. Nem dono nem administrador veem
   a agenda pessoal dos outros.
9. **Permissões pedidas ao Google** (a confirmar na etapa 0): `calendar.app.created` (criar a agenda "SciBlock" e
   gravar nela) e `calendar.events.readonly` (ler os compromissos da agenda principal). Se `calendar.app.created` não
   permitir algo de que precisamos, usar `calendar.events` + `calendar.calendarlist`. As duas leituras são permissões
   sensíveis: o app fica "não verificado" (limite de 100 usuários) até pedirmos a verificação do Google.

## Perguntas em aberto (cliente)

1. **Quais tarefas vão para o Google?** Proposta: status `fazer` e `aguardar`, fora da lixeira, de qualquer
   departamento, inclusive "tarefa pessoal". Tarefas de bug (`type = bug`) ficam de fora?
2. **Como o prazo aparece:** marcador no horário (início = fim, aparece como linha fina) ou bloco de 15/30 minutos
   terminando no prazo? E com lembrete do Google antes do prazo (30 min, 1 dia)?
3. **Tarefa concluída:** apagar o evento ou manter com "✓" no título (fica o histórico)? Cancelada: apagar.
4. **Tarefas antigas com hora 00:00** (cerca de dois terços das tarefas não têm hora): tratar como "sem hora" e usar
   um horário padrão (ex.: 18:00), ou como dia inteiro só nesse caso? E a hora passa a ser obrigatória no formulário?
5. **Ao conectar, mandar as tarefas que já existem?** Proposta: só as pendentes com prazo de hoje em diante.
6. **Compromissos do Google em outros lugares**, além da AGENDA: no painel HOJE da tela inicial?

## Etapa 0: projeto no Google Cloud (Cristian, fora do código)

1. Criar o projeto (ex.: `sciblock-plataforma`) e ativar a **Google Calendar API**.
2. Tela de permissão **Externo** (não há organização do Workspace), app "SciBlock", com:
   - página inicial `https://sciblock.xyz`, política de privacidade `https://sciblock.xyz/privacidade` (criada na
     etapa 1) e domínio autorizado `sciblock.xyz`;
   - as permissões da decisão 9.
3. Credencial "ID do cliente OAuth", tipo **Aplicativo da Web**, com os retornos:
   - produção: `https://sciblock.xyz/google/callback`
   - local: `http://localhost:8090/google/callback`
4. `.env` local e de produção (nunca no repositório), e vazias no `.env.example`:
   ```
   GOOGLE_CLIENT_ID=...
   GOOGLE_CLIENT_SECRET=...
   GOOGLE_REDIRECT_URI=https://sciblock.xyz/google/callback
   ```
   Lidas em `config/services.php` (`services.google.*`). Em produção, `php artisan config:cache` depois.
5. Enquanto o app estiver "em teste", só os usuários de teste cadastrados conectam e a conexão vence a cada 7 dias.
   Publicar ("Em produção") depois da etapa 1, quando a `/privacidade` estiver no ar.

## Etapa 1: conectar a conta Google

**Banco:** tabela `google_calendar_connections`
- `user_id` (único), `account_id`, `google_email`
- `access_token` e `refresh_token` com cast `encrypted`
- `token_expires_at`, `scopes`, `tasks_calendar_id` (id da agenda "SciBlock" criada)
- `last_error`, `disconnected_at`, timestamps

**Backend** (`app/Services/GoogleCalendar/`)
- `GoogleOAuthService`: URL de autorização (`access_type=offline`, `prompt=consent`), troca do `code` pelos tokens,
  renovação do access token quando faltar menos de 1 minuto, revogação ao desconectar.
- `state` do OAuth assinado com o `user_id` e validade de 30 minutos (no ServiceFlow, 10 minutos não bastou).
- `GoogleCalendarConnectionController` na raiz de `app/Http/Controllers` (como os módulos recentes):
  - `GET google/conectar` (autenticada): redireciona para o Google.
  - `GET google/callback`: valida o `state`, grava a conexão, cria a agenda "SciBlock" e volta para o perfil com
    `->with('success', ...)` ou `->with('failed', ...)`.
  - `DELETE google/conexao`: apaga a agenda "SciBlock", revoga o token e remove a linha (limpa `google_event_id` das
    tarefas do usuário).
- `invalid_grant` (usuário revogou pelo Google): marca `disconnected_at` e `last_error`; a plataforma mostra
  "Reconecte o Google Agenda", sem erro 500.

**Telas**
- Seção "Google Agenda" na tela do próprio usuário (`administrative/users/show` ou `/perfil`): botão "Conectar" ou,
  conectado, o email e "Desconectar" (com confirmação), usando `<x-form.section>`.
- Página pública `/privacidade` (sem login): quais dados do Google são lidos e gravados, que só os tokens são guardados,
  como desconectar. Exigida pelo Google para publicar o app.

**Testes:** fluxo OAuth com `Http::fake` (conectar, callback com state inválido/vencido, renovação, `invalid_grant`,
desconectar).

## Etapa 2: tarefas viram prazos no Google

**Banco:** em `tasks`, `google_event_id`, `google_event_user_id` (em qual agenda o evento está, para tratar troca de
responsável), `google_synced_at` e `google_sync_error`.

**Backend**
- `GoogleTaskSync::sync(Task)`: decide criar, atualizar ou apagar o evento:
  - tarefa elegível (pergunta 1) e responsável conectado → cria ou atualiza (`events.insert` / `events.patch`) na
    agenda "SciBlock" do responsável;
  - deixou de ser elegível (concluída, cancelada, lixeira, sem prazo) → apaga ou marca "✓" (pergunta 3);
  - responsável mudou → apaga da agenda do `google_event_user_id` e cria na do novo.
- Evento: título = nome da tarefa (com o nome da empresa/contato, se houver), início e fim pela pergunta 2, fuso
  `America/Sao_Paulo` (ou o da conta), descrição com link para `task.show` e "Edite pela plataforma", lembretes pela
  pergunta 2, `extendedProperties.private.task_id` para achar o evento sem depender do id guardado.
- Disparo: `TaskObserver` (`saved`, `deleted`) chamando o `sync` depois do commit (`afterCommit`). Também cobre
  `completeTask`, `sendToTrash` e `restoreFromTrash`, que salvam a tarefa.
- Falha do Google: grava `google_sync_error`, não lança exceção para a tela.
- Comando `google:sync-tasks`: reenvia as tarefas com erro ou nunca sincronizadas dos usuários conectados; usado
  também na conexão (pergunta 5) e, com cron, no `schedule`.
- Na tela da tarefa (`tasks/show`), um ícone discreto do Google quando sincronizada, ou o aviso do erro.

**Testes:** criar, mudar prazo, trocar responsável, concluir, mandar para a lixeira e restaurar, responsável sem
conexão, falha do Google sem quebrar o salvamento.

## Etapa 3: compromissos do Google na AGENDA

**Backend**
- `GoogleCalendarService::events(User, start, end)`: `events.list` na agenda `primary` com `singleEvents=true`,
  `orderBy=startTime`, paginação, sem cancelados e recusados. Cache de 2 minutos por usuário + período.
- `TaskController::monthlyCalendar` busca os compromissos do mesmo período da grade, **só quando `userId` é o próprio
  usuário** (decisão 8). Falha do Google não derruba a página: mostra as tarefas e um aviso.

**Tela** (`tasks/monthly_calendar.blade.php`)
- Compromissos como chips com outro visual (ícone `fab fa-google`, fundo neutro, horário "09:00–10:00"); dia inteiro no
  topo do dia. Clique abre o evento no Google (`htmlLink`).
- Checkbox "Google Agenda" ao lado de "Mostrar concluídas" para mostrar/esconder.
- Conexão caída: aviso com link "Reconectar".

## Etapa 4: depois

- Criar e editar compromissos do Google pela plataforma (como a etapa 3 do ServiceFlow).
- Mudanças no Google voltando para a tarefa (notificações `events.watch` ou leitura periódica).
- Escolher quais agendas pessoais aparecem (`calendarList`).
- Compromissos do dia no painel HOJE da tela inicial.
- Cron do `schedule:run` e worker de fila em produção, se a gravação na hora passar a incomodar.
- Verificação do app no Google quando o limite de 100 usuários ou o aviso de "app não verificado" atrapalharem.
