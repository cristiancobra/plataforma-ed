@extends('layouts/master')

@section('title', 'COMUNICAÇÃO')

@section('image-top')
    <i class="fa fa-bullhorn"></i>
@endsection

@section('buttons')
@endsection

@section('main')
    <x-dashboard.cards>
        <x-dashboard.card icon="fas fa-file" title="DOCUMENTOS" :links="[
            ['icon' => 'fas fa-plus-circle', 'title' => 'novo documento', 'href' => route('text.create')],
            ['icon' => 'fas fa-list-alt', 'title' => 'todos os documentos', 'href' => route('text.index')],
            ['icon' => 'fas fa-paperclip', 'title' => 'meus documentos', 'href' => route('text.index', ['user_id' => auth()->user()->id])],
        ]" />
        <x-dashboard.card icon="fas fa-images" title="IMAGENS" :links="[
            ['icon' => 'fas fa-plus-circle', 'title' => 'subir nova imagem', 'href' => route('image.create')],
            ['icon' => 'fas fa-list-alt', 'title' => 'todas as imagens', 'href' => route('image.index')],
            ['icon' => 'fas fa-paperclip', 'title' => 'minhas imagens', 'href' => route('image.index', ['user_id' => auth()->user()->id])],
        ]" />
        <x-dashboard.card icon="fab fa-facebook" title="REDES SOCIAIS" :links="[
            ['icon' => 'fas fa-plus-circle', 'title' => 'nova rede social', 'href' => route('socialmedia.create')],
            ['icon' => 'fas fa-list-alt', 'title' => 'todos as redes', 'href' => route('socialmedia.index')],
        ]" />
        <x-dashboard.card icon="fas fa-window-maximize" title="PÁGINAS" :links="[
            ['icon' => 'fas fa-plus-circle', 'title' => 'nova página', 'href' => route('page.create')],
            ['icon' => 'fas fa-list-alt', 'title' => 'todas as páginas', 'href' => route('page.index')],
        ]" />
        <x-dashboard.card icon="fas fa-store" title="LOJA" :links="[
            $shop == null
                ? ['icon' => 'fas fa-plus-circle', 'title' => 'criar loja', 'href' => route('shop.create')]
                : ['icon' => 'fas fa-edit', 'title' => 'editar loja', 'href' => route('shop.edit', ['shop' => $shop])],
            ['icon' => 'fas fa-list-alt', 'title' => 'ver produtos', 'href' => route('product.index', ['variation' => 'receita'])],
        ]" />
        <x-dashboard.card icon="fas fa-chart-bar" title="RELATÓRIOS" :links="[
            ['icon' => 'fas fa-plus-circle', 'title' => 'novo relatório', 'href' => route('report.create')],
            ['icon' => 'fas fa-list-alt', 'title' => 'todos os relatórios', 'href' => route('report.index')],
        ]" />
        <x-dashboard.card icon="fas fa-user-plus" title="PÚBLICO-ALVO" :links="[
            ['icon' => 'fas fa-users', 'title' => 'ver público-alvo', 'href' => route('contact.target')],
        ]" />
    </x-dashboard.cards>
@endsection
