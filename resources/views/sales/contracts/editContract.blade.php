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
    <form action="{{ route('contract.update', ['contract' => $contract->id]) }}" method="post">
        @csrf
        @method('put')
        @include('sales.contracts._form')
        <x-form.actions />
    </form>
@endsection
