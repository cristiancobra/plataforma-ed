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
    <form action="{{ route('text.update', ['text' => $text]) }}" method="post" enctype="multipart/form-data">
        @csrf
        @method('put')
        @include('libraries.texts._form')
        <x-form.actions saveTitle="Salvar alterações" :cancelHref="route('text.show', ['text' => $text])" />
    </form>
@endsection
