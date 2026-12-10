@extends('layouts/master')

@section('title', 'MODELOS DE CONTRATO')

@section('image-top')
    <i class="fas fa-file-signature"></i>
@endsection

@section('description')
@endsection

@section('buttons')
    <x-buttons.list model='contractTemplate' :principalColor=$principalColor ?? null />
@endsection

@section('main')
    <form action="{{ route('contractTemplate.store') }}" method="post">
        @csrf
        @include('sales.contractsTemplates._form', ['contractTemplate' => new \App\Models\ContractTemplate()])
        <x-form.actions saveTitle="Criar modelo" />
    </form>
@endsection
