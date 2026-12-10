@extends('layouts/master')

@section('title', $title)

@section('image-top')
    <i class="fa fa-bullseye"></i>
@endsection

@section('description')
@endsection

@section('buttons')
    <x-buttons.list model="opportunity" parameter="department" :value="$opportunity->department" :principalColor="$principalColor" />
@endsection

@section('main')
    <form id="opportunity-form" action="{{ route('opportunity.update', ['opportunity' => $opportunity]) }}" method="post">
        @csrf
        @method('put')
        @include('opportunities._form', ['department' => $opportunity->department])
    </form>
    <x-form.actions formId="opportunity-form" :cancelHref="route('opportunity.show', ['opportunity' => $opportunity])">
        <x-buttons.delete :action="route('opportunity.destroy', ['opportunity' => $opportunity])" />
    </x-form.actions>
@endsection
