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
    <form action="{{ route('socialmedia.store') }}" method="post">
        @csrf
        @include('marketing.socialmedia._form', ['socialmedia' => new \App\Models\Socialmedia()])
        <x-form.actions saveTitle="Cadastrar página" />
    </form>
@endsection
