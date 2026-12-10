@extends('layouts/master')

@section('title', 'BANCOS')

@section('image-top')
    <i class="fas fa-university"></i>
@endsection

@section('buttons')
    <x-buttons.list model='bank' :principalColor=$principalColor ?? null />
@endsection

@section('main')
    <form action="{{ route('bank.store') }}" method="post">
        @csrf
        @include('financial.banks._form', ['bank' => new \App\Models\Bank()])
        <x-form.actions saveTitle="Criar banco" />
    </form>
@endsection
