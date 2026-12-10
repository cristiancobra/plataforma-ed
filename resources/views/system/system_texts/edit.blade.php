@extends('layouts/master')

@section('title', 'TEXTOS DO SISTEMA')

@section('image-top')
    <i class="fas fa-file-alt"></i>
@endsection

@section('description')
@endsection

@section('buttons')
    <x-buttons.list model="systemText" :principalColor="$principalColor ?? null" />
@endsection

@section('main')
    <form action="{{ route('systemText.update', ['systemText' => $systemText]) }}" method="post">
        @csrf
        @method('put')
        @include('system.system_texts._form')
        <x-form.actions saveTitle="Salvar alterações" :cancelHref="route('systemText.show', ['systemText' => $systemText])" />
    </form>
@endsection
