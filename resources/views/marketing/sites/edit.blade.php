@extends('layouts/master')

@section('title', 'SITES')

@section('image-top')
    <i class="fas fa-window-maximize"></i>
@endsection

@section('description')
@endsection

@section('buttons')
    <x-buttons.list model='site' :principalColor=$principalColor ?? null />
@endsection

@section('main')
    <form action="{{ route('site.update', ['site' => $site->id]) }}" method="post">
        @csrf
        @method('put')
        @include('marketing.sites._form')
        <x-form.actions saveTitle="Salvar alterações" :cancelHref="route('site.show', ['site' => $site->id])" />
    </form>
@endsection
