@extends('layouts/master')

@section('title', 'PÁGINAS')

@section('image-top')
    <i class="fas fa-window-maximize"></i>
@endsection

@section('buttons')
    <x-buttons.list model='page' :principalColor=$principalColor ?? null />
@endsection

@section('main')
    <form action="{{ route('page.store') }}" method="post" enctype="multipart/form-data">
        @csrf
        @include('marketing.pages._form', ['page' => new \App\Models\Page()])
        <x-form.actions saveTitle="Criar página" />
    </form>
@endsection
