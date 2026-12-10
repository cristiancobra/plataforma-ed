@extends('layouts/master')

@section('title', 'PROJETOS')

@section('image-top')
    <i class="fa fa-folder"></i>
@endsection

@section('description')
@endsection

@section('buttons')
    <x-buttons.list model='project' :principalColor=$principalColor ?? null />
@endsection

@section('main')
    <form action="{{ route('project.store') }}" method="post">
        @csrf
        @include('projects._form', ['project' => new \App\Models\Project()])
        <x-form.actions saveTitle="Criar projeto" />
    </form>
@endsection
