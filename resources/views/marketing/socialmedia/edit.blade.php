@extends('layouts/master')

@section('title', 'REDES SOCIAIS')

@section('image-top')
    <i class="fas fa-share-alt"></i>
@endsection

@section('description')
@endsection

@section('buttons')
    <x-buttons.list model='socialmedia' :principalColor=$principalColor ?? null />
@endsection

@section('main')
    <form action="{{ route('socialmedia.update', ['socialmedia' => $socialmedia]) }}" method="post">
        @csrf
        @method('put')
        @include('marketing.socialmedia._form')
        <x-form.actions saveTitle="Salvar alterações" :cancelHref="route('socialmedia.show', ['socialmedia' => $socialmedia])" />
    </form>
@endsection
