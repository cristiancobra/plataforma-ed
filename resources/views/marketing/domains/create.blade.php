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
    <form action="{{ route('domain.store') }}" method="post">
        @csrf
        @include('marketing.domains._form', ['domain' => new \App\Models\Domain()])
        <x-form.actions saveTitle="Criar domínio" />
    </form>
@endsection
