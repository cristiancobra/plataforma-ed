@extends('layouts/master')

@section('title', 'PLANEJAMENTO')

@section('image-top')
    <i class="fas fa-calendar-check"></i>
@endsection

@section('description')
@endsection

@section('buttons')
    <x-buttons.list model="planning" :principalColor="$principalColor" />
@endsection

@section('main')
    <form action="{{ route('planning.update', ['planning' => $planning]) }}" method="post">
        @csrf
        @method('put')
        @include('administrative.plannings._form')
        <x-form.actions :cancelHref="route('planning.show', ['planning' => $planning])" />
    </form>
@endsection
