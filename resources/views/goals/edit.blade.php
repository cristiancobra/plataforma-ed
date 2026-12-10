@extends('layouts/master')

@section('title', 'METAS')

@section('image-top')
    <i class="fa fa-tasks"></i>
@endsection

@section('description')
@endsection

@section('buttons')
    <x-buttons.list model="goal" :principalColor="$principalColor" />
@endsection

@section('main')
    <form action="{{ route('goal.update', ['goal' => $goal]) }}" method="post">
        @csrf
        @method('put')
        @include('goals._form')
        <x-form.actions :cancelHref="route('goal.show', ['goal' => $goal])" />
    </form>
@endsection
