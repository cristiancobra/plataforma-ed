@extends('layouts/master')

@section('title', 'ADMINISTRATIVO')

@section('image-top')
    <i class="fa fa-bullhorn"></i>
@endsection

@section('buttons')
@endsection

@section('main')
    <x-dashboard.cards>
        <x-dashboard.card icon="fas fa-store" title="MEU PROJETO" :links="[
            ['icon' => 'fas fa-eye', 'title' => 'ver informaçoes da empresa', 'href' => route('account.show', ['account' => auth()->user()->account_id])],
            ['icon' => 'fas fa-th-large', 'title' => 'modelo de negócio', 'href' => route('account.dashboard', ['account' => auth()->user()->account_id])],
        ]" />
        <x-dashboard.card icon="fas fa-id-card-alt" title="USUÁRIOS" :links="[
            ['icon' => 'fas fa-plus-circle', 'title' => 'novo usuário', 'href' => route('user.create')],
            ['icon' => 'fas fa-list-alt', 'title' => 'todos os usuários', 'href' => route('user.index')],
            ['icon' => 'fas fa-users', 'title' => 'relatórios de produtividade', 'href' => route('journey.reportUsers')],
        ]" />
        <x-dashboard.card icon="fas fa-bullseye" title="METAS" :links="[
            ['icon' => 'fas fa-plus-circle', 'title' => 'nova meta', 'href' => route('goal.create')],
            ['icon' => 'fas fa-list-alt', 'title' => 'todas as metas', 'href' => route('goal.index')],
            ['icon' => 'fas fa-paperclip', 'title' => 'minhas metas', 'href' => route('goal.index', ['user_id' => auth()->user()->id])],
            ['icon' => 'fas fa-dollar-sign', 'title' => 'planejamento financeiro', 'href' => route('planning.index')],
        ]" />
        <x-dashboard.card icon="fas fa-trophy" title="CONCORRENTES" :links="[
            ['icon' => 'fas fa-plus-circle', 'title' => 'novo concorrente', 'href' => route('company.create', ['typeCompanies' => 'concorrente'])],
            ['icon' => 'fas fa-list-alt', 'title' => 'todos os concorrentes', 'href' => route('company.index', ['typeCompanies' => 'concorrente'])],
        ]" />
        <x-dashboard.card icon="fas fa-chart-bar" title="RELATÓRIOS DE FINANCEIROS" :links="[
            ['icon' => 'fas fa-expand-alt', 'title' => 'fluxo de caixa presente (pagamentos)', 'href' => route('transaction.report')],
            ['icon' => 'fas fa-chart-area', 'title' => 'faturamento e previsão de gastos', 'href' => route('invoice.report')],
        ]" />
        <x-dashboard.card icon="fas fa-chart-bar" title="RELATÓRIOS DE CAPTAÇÃO" :links="[
            ['icon' => 'fas fa-shopping-basket', 'title' => 'totais de vendas', 'href' => route('proposal.report')],
            ['icon' => 'fas fa-trophy', 'title' => 'vendas por produto', 'href' => route('product.report')],
        ]" />
    </x-dashboard.cards>
@endsection
