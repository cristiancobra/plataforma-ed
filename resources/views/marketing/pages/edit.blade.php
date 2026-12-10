@extends('layouts/master')

@section('title', 'PÁGINAS')

@section('image-top')
    <i class="fas fa-window-maximize"></i>
@endsection

@section('buttons')
    <a class='circular-button primary' title='Visualizar página' href="{{ route('page.public', ['page' => $page]) }}"
        target='_blank'>
        <i class='fas fa-eye'></i>
    </a>
    <x-buttons.list model='page' :principalColor=$principalColor ?? null />
@endsection

@section('main')
    <form action="{{ route('page.update', ['page' => $page->id]) }}" method="post" enctype="multipart/form-data">
        @csrf
        @method('put')
        @include('marketing.pages._form')
        <x-form.actions saveTitle="Salvar alterações" :cancelHref="route('page.show', ['page' => $page->id])" />
    </form>
@endsection
