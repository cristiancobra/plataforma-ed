@extends('layouts/master')

@section('title', 'CONTAS')

@section('image-top')
    <i class="fas fa-store"></i>
@endsection

@section('description')
@endsection

@section('buttons')
    <x-buttons.list model='account' :principalColor=$principalColor ?? null />
@endsection

@section('main')
    <form action="{{ route('account.store') }}" method="post">
        @csrf
        @include('administrative.accounts._form', ['account' => new \App\Models\Account()])
        <x-form.actions saveTitle="Solicitar empresa" />
    </form>
@endsection
