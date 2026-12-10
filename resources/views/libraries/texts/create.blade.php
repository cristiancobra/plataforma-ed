@extends('layouts/master')

@section('title', 'DOCUMENTOS')

@section('image-top')
    <i class="fa fa-file"></i>
@endsection

@section('description')
@endsection

@section('buttons')
    <x-buttons.list model="text" :principalColor="$principalColor ?? null" />
@endsection

@section('main')
    <form action="{{ route('text.store') }}" method="post" enctype="multipart/form-data">
        @csrf
        @include('libraries.texts._form', ['text' => new \App\Models\Text()])
        <x-form.actions saveTitle="Criar documento" />
    </form>
@endsection
