@extends('layouts/master')

@section('title', 'DOMÍNIOS')

@section('image-top')
    <i class="fas fa-globe"></i>
@endsection

@section('description')
@endsection

@section('buttons')
    <x-buttons.list model='domain' :principalColor=$principalColor ?? null />
@endsection

@section('main')
    <form action="{{ route('domain.update', ['domain' => $domain->id]) }}" method="post">
        @csrf
        @method('put')
        @include('marketing.domains._form')
        <x-form.actions saveTitle="Salvar alterações" :cancelHref="route('domain.show', ['domain' => $domain->id])" />
    </form>
@endsection
