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
    <form action="{{ route('contractTemplate.update', ['contractTemplate' => $contractTemplate->id]) }}" method="post">
        @csrf
        @method('put')
        @include('sales.contractsTemplates._form')
        <x-form.actions />
    </form>
@endsection
