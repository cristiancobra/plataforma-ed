@extends('layouts/master')

@section('title', 'METAS')

@section('image-top')
    <i class="fa fa-tasks"></i>
@endsection

@section('description')
@endsection

@section('buttons')
    <x-buttons.list model='goal' :principalColor=$principalColor ?? null />
@endsection

@section('main')
    <form action="{{ route('goal.store') }}" method="post" enctype="multipart/form-data">
        @csrf
        @include('goals._form', ['goal' => new \App\Models\Goal()])
        <x-form.actions saveTitle="Criar meta" />
    </form>
@endsection
