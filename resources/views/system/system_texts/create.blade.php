@extends('layouts/master')

@section('title', 'TEXTOS DO SISTEMA')

@section('image-top')
    <i class="fas fa-rocket"></i>
@endsection

@section('description')
@endsection

@section('buttons')
    <x-buttons.list model="text" :principalColor="$principalColor ?? null" />
@endsection

@section('main')
    <form action="{{ route('systemText.store') }}" method="post">
        @csrf
        @include('system.system_texts._form', ['systemText' => new \App\Models\SystemText()])
        <x-form.actions saveTitle="Criar texto" />
    </form>
@endsection
