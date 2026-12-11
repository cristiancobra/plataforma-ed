# Como contribuir

## Branches

| Branch       | Para que serve                         | Publicado em                  |
|--------------|----------------------------------------|-------------------------------|
| `master`     | Código em produção                     | https://sciblock.xyz          |
| `develop`    | Código em teste, próximo a ir pro ar   | https://teste.sciblock.xyz    |
| `feature/*`, `fix/*` | Uma tarefa por branch          | —                             |

**Ninguém commita direto no `master` nem no `develop`.** Tudo entra por Pull Request, e o PR só pode ser
mergeado com os testes (GitHub Actions) passando.

PRs de colaboradores precisam da aprovação do administrador do repositório (@cristiancobra) antes do merge.
Se o PR receber novos commits depois de aprovado, a aprovação cai e é preciso aprovar de novo.

## Passo a passo de uma tarefa

1. Atualize o `develop` e crie o seu branch a partir dele:

   ```bash
   git checkout develop
   git pull
   git checkout -b feature/nome-curto-da-tarefa
   ```

2. Trabalhe e faça commits no seu branch. Rode os testes antes de subir:

   ```bash
   docker-compose exec app php artisan test
   ```

3. Suba o branch e abra o PR **para o `develop`**:

   ```bash
   git push -u origin feature/nome-curto-da-tarefa
   gh pr create --base develop
   ```

4. Quando o PR for aprovado e mergeado, o `develop` é publicado sozinho em https://teste.sciblock.xyz.
   Confira lá se está tudo certo.

5. Para ir para produção, abre-se um PR de `develop` → `master`. Ao mergear, o deploy em produção roda
   sozinho (com backup do banco antes).

## Ambiente de teste

- É uma cópia da produção, **com dados reais de clientes** — trate como dado de produção (não exporte,
  não compartilhe).
- E-mails não são enviados (ficam no log).
- Integrações com redes sociais usam os tokens reais das contas: evite publicar ou agendar posts por lá.
- Os dados podem ser recopiados da produção a qualquer momento (o que foi feito no teste é apagado).

## Migrations

- No teste, migrations novas rodam sozinhas no deploy do `develop`.
- Na produção, o deploy é cancelado se houver migrations novas, até alguém autorizar rodando o workflow
  manualmente: `gh workflow run ci-cd.yml --ref master -f run_migrations=true`.
