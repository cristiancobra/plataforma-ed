@extends('layouts/master')

@section('title', 'CONTAS')

@section('image-top')
    <i class="fas fa-store"></i>
@endsection

@section('description')
@endsection

@section('buttons')
@endsection

@section('main')
    <form action="{{ route('account.update', ['account' => $account->id]) }}" method="post">
        @csrf
        @method('put')
        @include('administrative.accounts._form')
        <x-form.actions :cancelHref="route('account.show', ['account' => $account->id])" />
    </form>
@endsection
