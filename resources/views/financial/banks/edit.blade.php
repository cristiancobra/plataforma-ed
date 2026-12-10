@extends('layouts/master')

@section('title', 'BANCOS')

@section('image-top')
    <i class="fas fa-university"></i>
@endsection

@section('buttons')
    <x-buttons.list model='bank' :principalColor=$principalColor ?? null />
@endsection

@section('main')
    <form action="{{ route('bank.update', ['bank' => $bank->id]) }}" method="post">
        @csrf
        @method('put')
        @include('financial.banks._form')
        <x-form.actions :cancelHref="route('bank.show', ['bank' => $bank->id])" />
    </form>
@endsection
