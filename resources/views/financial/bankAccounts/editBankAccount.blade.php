@extends('layouts/master')

@section('title', 'CONTAS BANCÁRIAS')

@section('image-top')
    <i class="fas fa-university"></i>
@endsection

@section('description')
@endsection

@section('buttons')
    <x-buttons.list model='bankAccount' :principalColor=$principalColor ?? null />
@endsection

@section('main')
    <form action="{{ route('bankAccount.update', ['bankAccount' => $bankAccount]) }}" method="post">
        @csrf
        @method('put')
        @include('financial.bankAccounts._form')
        <x-form.actions :cancelHref="route('bankAccount.show', ['bankAccount' => $bankAccount])" />
    </form>
@endsection
