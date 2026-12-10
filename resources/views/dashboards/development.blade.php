@extends('layouts/master')

@section('title', 'DESENVOLVIMENTO')

@section('image-top')
    <i class="fa fa-bullhorn"></i>
@endsection

@section('buttons')
@endsection

@section('main')
    <x-dashboard.cards>
        <x-dashboard.card icon="fas fa-bullseye" title="METAS TRIMESTRAIS" :links="[
            ['icon' => 'fas fa-list-alt', 'title' => 'metas trimestrais', 'href' => route('goal.index', ['department' => 'desenvolvimento'])],
        ]" />
        <x-dashboard.card icon="fas fa-project-diagram" title="PROJETOS" :links="[
            ['icon' => 'fas fa-list-alt', 'title' => 'projetos', 'href' => route('opportunity.index', ['department' => 'desenvolvimento'])],
        ]" />
        <x-dashboard.card icon="fas fa-check" title="TAREFAS" :links="[
            ['icon' => 'fas fa-list-alt', 'title' => 'tarefas', 'href' => route('task.index', ['department' => 'desenvolvimento'])],
        ]" />
    </x-dashboard.cards>
@endsection
