@extends('layouts/show')

@section('title', 'TEXTOS DO SISTEMA')

@section('image-top')
    <i class="fas fa-rocket"></i>
@endsection

@section('actions')
    <x-buttons.edit model="systemText" :object="$systemText" />
@endsection

@section('buttons')
    <x-buttons.list model='systemText' :principalColor=$principalColor ?? null />
@endsection

@section('name', $systemText->name)

@section('priority')
@endsection


@section('status')
    {{ formatShowStatus($systemText) }}
@endsection


@section('fieldsId')
    <x-show.field-grid :items="[
        ['label' => 'DEPARTAMENTO', 'value' => $systemText->department],
    ]" />
@endsection


@section('description')
    <br>
    {!! html_entity_decode($systemText->title) !!}
    <br>
    <br>
    {!! html_entity_decode($systemText->text) !!}

    <br>
    <br>
@endsection

@section('editButton', route('systemText.edit', ['systemText' => $systemText->id]))

@section('backButton', route('systemText.index'))

@section('createdAt')
    <div class='row' style='margin-top: 30px'>
        <div class='col-12'style='padding-top: -10px'>
            Primeiro registro em: {{ date('d/m/Y H:i', strtotime($systemText->created_at)) }}
        </div>
    </div>
@endsection
