@extends('layouts/master')

@section('title', 'LOJA')

@section('image-top')
    <i class="fas fa-window-maximize"></i>
@endsection

@section('buttons')
    <x-buttons.list model='shop' :principalColor=$principalColor ?? null />
@endsection

@section('main')
    <form action="{{ route('shop.store') }}" method="post" enctype="multipart/form-data">
        @csrf
        @include('sales.shops._form', ['shop' => new \App\Models\Shop()])
        <x-form.actions saveTitle="Criar loja" />
    </form>
@endsection
