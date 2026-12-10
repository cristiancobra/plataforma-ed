@extends('layouts/master')

@section('title', 'JORNADAS')

@section('image-top')
    <i class="fa fa-coffee"></i>
@endsection

@section('description')
@endsection

@section('buttons')
    <x-buttons.list model='journey' :principalColor=$principalColor ?? null />
@endsection

@section('main')
    <form action="{{ route('journey.store') }}" method="post">
        @csrf
        @include('operational.journey._form', ['journey' => new \App\Models\Journey()])
        <x-form.actions saveTitle="Registrar jornada" />
    </form>
@endsection
