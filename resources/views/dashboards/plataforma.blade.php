@extends('layouts/master')

@section('title', 'PLATAFORMA')

@section('image-top')
    <i class="fas fa-rocket"></i>
@endsection

@section('buttons')
@endsection

@section('main')
    <p class="labels">INFORMAÇÕES DA PLATAFORMA</p>
    <x-dashboard.cards>
        <x-dashboard.card icon="fas fa-store" title="CONTAS" :links="[
            ['icon' => 'fas fa-chart-bar', 'title' => 'contas', 'href' => route('account.report')],
        ]" />
        <x-dashboard.card icon="fas fa-id-card-alt" title="USUÁRIOS" :links="[
            ['icon' => 'fas fa-chart-bar', 'title' => 'usuários', 'href' => route('user.report')],
        ]" />
        <x-dashboard.card icon="fas fa-bug" title="BUGS" :links="[
            ['icon' => 'fas fa-list-alt', 'title' => 'bugs', 'href' => route('task.index', ['type' => 'bug'])],
        ]" />
        <x-dashboard.card icon="fas fa-id-card-alt" title="IMPORTAR CONTATOS" :links="[
            ['icon' => 'fas fa-file-import', 'title' => 'importar contatos', 'href' => route('contact.config')],
        ]" />
        <x-dashboard.card icon="fas fa-palette" title="PALETAS DE CORES" :links="[
            ['icon' => 'fas fa-palette', 'title' => 'paletas de cores', 'href' => route('configurations')],
        ]" />
    </x-dashboard.cards>

    <p class="labels mt-4">INFORMAÇÕES DA PLATAFORMA</p>
    <x-dashboard.cards>
        <x-dashboard.card icon="fas fa-university" title="ADICIONAR BANCO" :links="[
            ['icon' => 'fas fa-list-alt', 'title' => 'adicionar banco', 'href' => route('bank.index')],
        ]" />
        <x-dashboard.card icon="fas fa-question" title="QUESTÕES DO RELATÓRIO" :links="[
            ['icon' => 'fas fa-list-alt', 'title' => 'questões do relatório', 'href' => route('question.index')],
        ]" />
        <x-dashboard.card icon="fas fa-file-alt" title="TEXTOS DO SISTEMA" :links="[
            ['icon' => 'fas fa-list-alt', 'title' => 'textos do sistema', 'href' => route('systemText.index')],
        ]" />
        <x-dashboard.card icon="fas fa-server" title="SERVIDOR SITES E PLATAFORMA" :links="[
            ['icon' => 'fas fa-external-link-alt', 'title' => 'servidor sites e plataforma', 'href' => 'https://62.171.185.126:8090/', 'external' => true],
        ]">
            <p class="small text-center mb-0 pb-2 text-white">login: admin</p>
        </x-dashboard.card>
        <x-dashboard.card icon="fas fa-server" title="SERVIDOR NUVEM" :links="[
            ['icon' => 'fas fa-external-link-alt', 'title' => 'servidor nuvem', 'href' => 'https://167.86.97.159:2087/', 'external' => true],
        ]">
            <p class="small text-center mb-0 pb-2 text-white">login: admin</p>
        </x-dashboard.card>
        <x-dashboard.card icon="fas fa-server" title="PAGAR SERVIDOR" :links="[
            ['icon' => 'fas fa-external-link-alt', 'title' => 'pagar servidor', 'href' => 'https://my.contabo.com/account/login/', 'external' => true],
        ]">
            <p class="small text-center mb-0 pb-2 text-white">login: admin</p>
        </x-dashboard.card>
    </x-dashboard.cards>

    <p class="labels mt-4">LINKS EXTERNOS</p>
    <x-dashboard.cards>
        <x-dashboard.card icon="fas fa-file-invoice" title="EMITIR NOTA FISCAL" :links="[
            ['icon' => 'fas fa-external-link-alt', 'title' => 'emitir nota fiscal', 'href' => 'https://saocarlos.ginfes.com.br/', 'external' => true],
        ]">
            <p class="small text-center mb-0 pb-2 text-white">lnsc. Municipal : 58029</p>
        </x-dashboard.card>
        <x-dashboard.card icon="fas fa-window-maximize" title="SITES antigo" :links="[
            ['icon' => 'fas fa-list-alt', 'title' => 'sites antigo', 'href' => '/sites'],
        ]" />
        <x-dashboard.card icon="fas fa-window-maximize" title="DOMÍNIOS antigo" :links="[
            ['icon' => 'fas fa-list-alt', 'title' => 'domínios antigo', 'href' => '/domains'],
        ]" />
        <x-dashboard.card icon="fas fa-envelope" title="EMAILS antigo" :links="[
            ['icon' => 'fas fa-list-alt', 'title' => 'emails antigo', 'href' => route('email.index')],
        ]" />
    </x-dashboard.cards>

    <p class="labels mt-4">EMAIL (MX Route)</p>
    <x-dashboard.cards>
        <x-dashboard.card icon="fas fa-envelope" title="ACESSAR EMAIL DO USUÁRIO" :links="[
            ['icon' => 'fas fa-external-link-alt', 'title' => 'acessar email do usuário', 'href' => 'https://acadia.mxroute.com:2083/', 'external' => true],
        ]" />
        <x-dashboard.card icon="fas fa-envelope" title="GERENCIAR EMAILS" :links="[
            ['icon' => 'fas fa-external-link-alt', 'title' => 'gerenciar emails', 'href' => 'https://acadia.mxroute.com:2096/', 'external' => true],
        ]">
            <p class="small text-center mb-0 pb-2 text-white">login: solucoes</p>
        </x-dashboard.card>
        <x-dashboard.card icon="fas fa-envelope" title="GERENCIAR CONTA" :links="[
            ['icon' => 'fas fa-external-link-alt', 'title' => 'gerenciar conta', 'href' => 'https://portal.mxroute.com/index.php', 'external' => true],
        ]">
            <p class="small text-center mb-0 pb-2 text-white">login: solucoes</p>
        </x-dashboard.card>
        <x-dashboard.card icon="fas fa-envelope" title="SUPORTE DO EMAIL" :links="[
            ['icon' => 'fas fa-external-link-alt', 'title' => 'suporte do email', 'href' => 'https://chat.mxroute.com/channel/support', 'external' => true],
        ]">
            <p class="small text-center mb-0 pb-2 text-white">login: contato@empresadigital.net.br</p>
        </x-dashboard.card>
    </x-dashboard.cards>
@endsection
