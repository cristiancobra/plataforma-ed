@extends('layouts/master')

@section('title', 'CONCORRENTES')

@section('image-top')
    <i class="fas fa-trophy"></i>
@endsection

@section('description')
@endsection

@section('buttons')
    <x-buttons.list model="competitor" :principalColor="$principalColor ?? null" />
@endsection

@section('main')
    <form action="{{ route('competitor.update', ['competitor' => $competitor->id]) }}" method="post">
        @csrf
        @method('put')
        @include('market.competitors._form')
        <x-form.actions />
    </form>
@endsection
