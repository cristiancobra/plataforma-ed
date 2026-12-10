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
    <form action="{{ route('bankAccount.store') }}" method="post">
        @csrf
        @include('financial.bankAccounts._form', ['bankAccount' => new \App\Models\BankAccount()])
        <x-form.actions saveTitle="Criar conta bancária" />
    </form>
@endsection
