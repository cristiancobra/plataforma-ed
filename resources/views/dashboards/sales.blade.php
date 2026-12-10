@extends('layouts/master')

@section('title', 'CAPTAÇÃO')

@section('image-top')
    <i class="fas fa-funnel-dollar"></i>
@endsection

@section('buttons')
@endsection

@section('main')
    <x-dashboard.cards>
        <x-dashboard.card icon="fas fa-donate" title="PROPOSTAS" :links="[
            ['icon' => 'fas fa-plus-circle', 'title' => 'nova proposta', 'href' => route('proposal.create', ['type' => 'receita'])],
            ['icon' => 'fas fa-list-alt', 'title' => 'todas as propostas', 'href' => route('proposal.index', ['type' => 'receita'])],
            ['icon' => 'fas fa-paperclip', 'title' => 'minhas propostas', 'href' => route('proposal.index', ['type' => 'receita', 'user_id' => auth()->id()])],
        ]" />
        <x-dashboard.card icon="fas fa-file-signature" title="CONTRATOS" :links="[
            ['icon' => 'fas fa-plus-circle', 'title' => 'novo contrato', 'href' => route('contract.create')],
            ['icon' => 'fas fa-list-alt', 'title' => 'todos os contratos', 'href' => route('contract.index')],
            ['icon' => 'fas fa-stamp', 'title' => 'autenticação digital', 'href' => 'https://painel.autentique.com.br/', 'external' => true],
        ]" />
        <x-dashboard.card icon="fas fa-user-plus" title="CONTATOS" :links="[
            ['icon' => 'fas fa-plus-circle', 'title' => 'novo contato', 'href' => route('contact.create')],
            ['icon' => 'fas fa-list-alt', 'title' => 'todos os contatos', 'href' => route('contact.index')],
        ]" />
        <x-dashboard.card icon="fas fa-building" title="ORGANIZAÇÕES" :links="[
            ['icon' => 'fas fa-plus-circle', 'title' => 'nova organização', 'href' => route('company.create', ['typeCompanies' => 'cliente'])],
            ['icon' => 'fas fa-list-alt', 'title' => 'todas as organizações', 'href' => route('company.index', ['typeCompanies' => 'cliente'])],
        ]" />
        <x-dashboard.card icon="fas fa-store" title="LOJA" :links="[
            $shop == null
                ? ['icon' => 'fas fa-plus-circle', 'title' => 'criar loja', 'href' => route('shop.create')]
                : ['icon' => 'fas fa-edit', 'title' => 'editar loja', 'href' => route('shop.edit', ['shop' => $shop])],
            ['icon' => 'fas fa-shopping-basket', 'title' => 'novo produto', 'href' => route('product.create', ['variation' => 'receita'])],
            ['icon' => 'fas fa-list-alt', 'title' => 'todos os produtos', 'href' => route('product.index', ['variation' => 'receita'])],
        ]" />
    </x-dashboard.cards>

    <x-dashboard.panel icon="fas fa-funnel-dollar" title="OPORTUNIDADES" statsTitle="esta semana" asideTitle="aguardando contato"
        :links="[
            ['icon' => 'fas fa-plus-circle', 'title' => 'nova oportunidade', 'href' => route('opportunity.create')],
            ['icon' => 'fas fa-list-alt', 'title' => 'todas as oportunidades', 'href' => route('opportunity.index')],
            ['icon' => 'fas fa-paperclip', 'title' => 'minhas oportunidades', 'href' => route('opportunity.index', ['user_id' => auth()->id()])],
        ]">
        <x-slot:stats>
            <x-dashboard.stat :href="route('opportunity.index', ['status' => 'ganhamos', 'updated_at' => date('Y-m-d', strtotime('-7 days'))])"
                :value="$opportunitiesWon" icon="fas fa-thumbs-up" variant="info" />
            <x-dashboard.stat :href="route('opportunity.index', ['status' => 'perdemos', 'updated_at' => date('Y-m-d', strtotime('-7 days'))])"
                :value="$opportunitiesLost" icon="fas fa-thumbs-down" variant="danger" />
        </x-slot:stats>
        <x-slot:chart>
            <canvas id="opportunitiesChart" width="400" height="250"></canvas>
        </x-slot:chart>
        @foreach ($opportunitiesNews as $opportunity)
            <x-dashboard.list-item :href="route('opportunity.show', ['opportunity' => $opportunity])" :title="$opportunity->name"
                :subtitle="$opportunity->company?->name" />
        @endforeach
    </x-dashboard.panel>

    <x-dashboard.panel icon="fas fa-user-plus" title="CONTATOS" statsTitle="contatos recentes" asideTitle="novos contatos" class="pb-5"
        :links="[
            ['icon' => 'fas fa-plus-circle', 'title' => 'novo contato', 'href' => route('contact.create')],
            ['icon' => 'fas fa-list-alt', 'title' => 'todos os contatos', 'href' => route('contact.index')],
        ]">
        <x-slot:stats>
            <x-dashboard.stat :href="route('contact.index', ['created_at' => date('Y-m-d', strtotime('-7 days'))])"
                :value="$contactsNewsTotal" icon="fas fa-arrow-alt-circle-up" variant="info" />
        </x-slot:stats>
        <x-slot:chart>
            <canvas id="contactsChart" width="400" height="250"></canvas>
        </x-slot:chart>
        @foreach ($contactsNews as $contactNew)
            <x-dashboard.list-item :href="route('contact.show', ['contact' => $contactNew])" :title="$contactNew->name"
                :subtitle="$contactNew->company?->name ?? $contactNew->email" />
        @endforeach
    </x-dashboard.panel>
@endsection

@section('js-scripts')
    <script>
        //Cria o gráfico para contatos
        var ctx = document.getElementById('contactsChart');
        var contactsChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Curiosos', 'Interessados', 'Qualificados'],
                datasets: [{
                    label: 'FUNIL DE MARKETING',
                    data: {!! json_encode($contacts) !!},
                    backgroundColor: [
                        'rgba(255, 206, 86, 0.2)',
                        'rgba(54, 162, 235, 0.2)',
                        'rgba(153, 102, 255, 0.2)',
                        'rgba(255, 99, 132, 0.2)',
                    ],
                    borderColor: [
                        'rgba(255, 206, 86, 1)',
                        'rgba(54, 162, 235, 1)',
                        'rgba(153, 102, 255, 1)',
                        'rgba(255, 99, 132, 1)',
                    ],
                    borderWidth: 2,
                }]
            },
            options: {
                indexAxis: 'y',
            }
        });
        //Cria o gráfico para oportunidades
        var ctx = document.getElementById('opportunitiesChart');
        var contactsChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Prospectar', 'Apresentar', 'Proposta', 'Contrato', 'Cobrança', 'Produção', 'Concluídas'],
                datasets: [{
                    label: 'FUNIL DE VENDAS',
                    data: {!! json_encode($opportunities) !!},
                    backgroundColor: [
                        'rgba(255, 99, 132, 0.2)',
                        'rgba(54, 162, 235, 0.2)',
                        'rgba(255, 206, 86, 0.2)',
                        'rgba(75, 192, 192, 0.2)',
                        'rgba(153, 102, 255, 0.2)',
                        'rgba(255, 159, 64, 0.2)'
                    ],
                    borderColor: [
                        'rgba(255, 99, 132, 1)',
                        'rgba(54, 162, 235, 1)',
                        'rgba(255, 206, 86, 1)',
                        'rgba(75, 192, 192, 1)',
                        'rgba(153, 102, 255, 1)',
                        'rgba(255, 159, 64, 1)'
                    ],
                    borderWidth: 2,
                }]
            },
            options: {
                indexAxis: 'y',
            }
        });
    </script>
@endsection
