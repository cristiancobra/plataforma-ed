@extends('layouts/master')

@section('title', 'LOJA')

@section('image-top')
    <i class="fas fa-window-maximize"></i>
@endsection

@section('buttons')
    <x-buttons.list model='shop' :principalColor=$principalColor ?? null />
@endsection

@section('main')
    <form action="{{ route('shop.update', ['shop' => $shop->id]) }}" method="post" enctype="multipart/form-data">
        @csrf
        @method('put')
        @include('sales.shops._form')
        <x-form.actions />
    </form>
@endsection
