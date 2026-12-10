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
    <form id="email-form" action="{{ route('email.update', ['email' => $email->id]) }}" method="post">
        @csrf
        @method('put')
        @include('emails._form')
    </form>
    <x-form.actions formId="email-form" :cancelHref="route('email.show', ['email' => $email->id])">
        <a class="btn btn-secondary" href="https://acadia.mxroute.com:2083/" target="_blank">
            <i class="fa fa-edit"></i> EDITAR
        </a>
    </x-form.actions>
@endsection
