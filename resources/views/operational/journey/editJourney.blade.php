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
    <form id="journey-form" action="{{ route('journey.update', ['journey' => $journey]) }}" method="post">
        @csrf
        @method('put')
        @include('operational.journey._form')
    </form>
    <x-form.actions formId="journey-form" :cancelHref="route('journey.index')">
        <x-buttons.trash :object="$journey" model="journey" />
    </x-form.actions>
@endsection
