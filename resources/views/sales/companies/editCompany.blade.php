@extends('layouts/master')

@section('title', 'ORGANIZAÇÕES')

@section('image-top')
    <i class="fa fa-building"></i>
@endsection

@section('description')
@endsection

@section('buttons')
    <x-buttons.list model="company" parameter="typeCompanies" :value="$typeCompanies" :principalColor="$principalColor" />
@endsection

@section('main')
    <form action="{{ route('company.update', $company) }}" method="post">
        @csrf
        @method('PUT')
        @include('sales.companies._form')

        <x-form.actions />
    </form>
@endsection
