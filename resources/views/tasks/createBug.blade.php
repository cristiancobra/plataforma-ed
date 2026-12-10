@extends('layouts/master')

@section('title', 'BUGS')

@section('image-top')
    <i class="fas fa-tasks"></i>
@endsection

@section('description')
@endsection

@section('buttons')
@endsection

@section('main')
    <form action="{{ route('task.storeBug') }}" method="post" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="contact_id" value="{{ auth()->user()->contact_id }}">

        <x-form.section title="RELATO" icon="fas fa-bug">
            <div class="row">
                <div class="col-12 col-md-6 mb-3">
                    <x-form.label>RELATADO POR:</x-form.label>
                    <div class="form-control-plaintext">
                        {{ auth()->user()->contact->name }}
                        <span class="labels">da</span>
                        {{ auth()->user()->account->name }}
                    </div>
                </div>
                <x-form.select name="priority" label="PRIORIDADE:" :options="$priorities" :placeholder="false"
                    col="md-6" />
            </div>
            <div class="row">
                <x-form.select name="module" label="ONDE OCORREU:" :options="$modules" :placeholder="false"
                    col="md-6" />
                <x-form.select name="action" label="O QUE VOCÊ ESTAVA FAZENDO:" :options="$actions"
                    :placeholder="false" col="md-6" />
            </div>
        </x-form.section>

        <x-form.section title="DETALHES" icon="fas fa-align-left">
            <div class="mb-3">
                <x-form.label for="image">ANEXAR IMAGEM (opcional):</x-form.label>
                <input type="file" name="image" id="image" class="form-control">
            </div>
            <x-form.textarea name="description" label="OBSERVAÇÕES:" rows="8" editor />
        </x-form.section>

        <x-form.actions saveTitle="Reportar bug" />
    </form>
@endsection
