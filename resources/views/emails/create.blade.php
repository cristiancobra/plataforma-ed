@extends('layouts/master')

@section('title', 'EMAIL')

@section('image-top')
    <i class="fas fa-envelope"></i>
@endsection

@section('description')
@endsection

@section('buttons')
    <x-buttons.list model='email' :principalColor=$principalColor ?? null />
@endsection

@section('main')
    <form action="{{ route('email.store') }}" method="post">
        @csrf
        @include('emails._form', ['email' => new \App\Models\Email()])
        <x-form.actions saveTitle="Criar e-mail" />
    </form>
@endsection
