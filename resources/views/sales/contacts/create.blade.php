@extends('layouts/master')

@section('title', 'CONTATOS')

@section('image-top')
    <i class="fas fa-address-book"></i>
@endsection

@section('description')
@endsection

@section('buttons')
    <x-buttons.list model="contact" :principalColor="$principalColor" />
@endsection

@section('main')
    <form action="{{ route('contact.store') }}" method="post">
        @csrf
        @include('sales.contacts._form')

        <x-form.actions saveTitle="Criar contato" />
    </form>
@endsection
