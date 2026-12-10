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
    <form action="{{ route('site.store') }}" method="post">
        @csrf
        @include('marketing.sites._form', ['site' => new \App\Models\Site()])
        <x-form.actions saveTitle="Criar site" />
    </form>
@endsection
