@extends('layouts/master')

@section('title', $title)

@section('image-top')
    <i class="fa fa-bullseye"></i>
@endsection

@section('description')
@endsection

@section('buttons')
    <x-buttons.list model='opportunity' :principalColor=$principalColor ?? null />
@endsection

@section('main')
    <form action="{{ route('opportunity.store') }}" method="post">
        @csrf
        @include('opportunities._form', ['opportunity' => new \App\Models\Opportunity()])
        <x-form.actions saveTitle="Criar oportunidade" />
    </form>
@endsection
