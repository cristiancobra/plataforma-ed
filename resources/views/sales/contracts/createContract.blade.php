@extends('layouts/master')

@section('title', 'CONTRATOS')

@section('image-top')
    <i class="fas fa-file-signature"></i>
@endsection

@section('description')
@endsection

@section('buttons')
    <x-buttons.list model='contract' :principalColor=$principalColor ?? null />
@endsection

@section('main')
    <form action="{{ route('contract.store') }}" method="post">
        @csrf
        @include('sales.contracts._form', ['contract' => new \App\Models\Contract()])
        <x-form.actions saveTitle="Criar contrato" />
    </form>
@endsection
