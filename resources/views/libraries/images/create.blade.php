@extends('layouts/master')

@section('title', 'IMAGENS')

@section('image-top')
    <i class="fas fa-image"></i>
@endsection

@section('description')
@endsection

@section('buttons')
    <x-buttons.list model="image" :principalColor="$principalColor ?? null" />
@endsection

@section('main')
    <form action="{{ route('image.store') }}" method="post" enctype="multipart/form-data">
        @csrf
        @include('libraries.images._form', ['image' => new \App\Models\Image()])
        <x-form.actions saveTitle="Criar imagem" />
    </form>
@endsection
