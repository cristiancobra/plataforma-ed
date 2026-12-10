@extends('layouts/master')

@section('title', 'IMAGENS')

@section('image-top')
    <i class="fas fa-image"></i>
@endsection

@section('description')
@endsection

@section('buttons')
    <x-buttons.list model="image" :object="$image ?? null" :principalColor="$principalColor ?? null" />
@endsection

@section('main')
    <form action="{{ route('image.update', ['image' => $image->id]) }}" method="post" enctype="multipart/form-data">
        @csrf
        @method('put')
        @include('libraries.images._form')
        <x-form.actions saveTitle="Salvar alterações" :cancelHref="route('image.show', ['image' => $image->id])" />
    </form>
@endsection
