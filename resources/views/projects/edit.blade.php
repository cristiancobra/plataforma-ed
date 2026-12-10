@extends('layouts/master')

@section('title', $title)

@section('image-top')
    <i class="fa fa-folder"></i>
@endsection

@section('description')
@endsection

@section('buttons')
    <x-buttons.list model='project' :principalColor=$principalColor ?? null />
@endsection

@section('main')
    <form action="{{ route('project.update', ['project' => $project->id]) }}" method="post">
        @csrf
        @method('put')
        @include('projects._form')
        <x-form.actions :cancelHref="route('project.show', ['project' => $project->id])" />
    </form>
@endsection
