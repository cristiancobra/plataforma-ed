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
    <form action="{{ route('competitor.store') }}" method="post">
        @csrf
        @include('market.competitors._form', ['competitor' => new \App\Models\Competitor()])
        <x-form.actions saveTitle="Criar concorrente" />
    </form>
@endsection
