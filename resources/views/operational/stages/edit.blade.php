@extends('layouts/master')

@section('title', $title)

@section('image-top')
    <i class="fas fa-money-bill"></i>
@endsection

@section('description')
@endsection

@section('buttons')
    <x-buttons.list model='stage' :principalColor=$principalColor ?? null />
@endsection

@section('main')
    @php
        $date = fn ($value) => $value && strtotime($value) > 0 ? date('Y-m-d', strtotime($value)) : null;
    @endphp
    <form id="stage-form" action="{{ route('stage.update', ['stage' => $stage->id]) }}" method="post">
        @csrf
        @method('put')
        @if ($stage->department == 'desenvolvimento')
            <input type="hidden" name="department" value="{{ $stage->department }}">
        @endif

        <x-form.section title="IDENTIFICAÇÃO" icon="fas fa-money-bill">
            <div class="row">
                <x-form.input name="name" label="NOME:" :value="$stage->name" col="md-8" />
                <x-form.select name="user_id" label="RESPONSÁVEL:" :options="$users" labelField="contact.name"
                    :selected="$stage->user_id" :placeholder="false" col="md-4" />
            </div>
        </x-form.section>

        <x-form.section title="PRAZOS E SITUAÇÃO" icon="fas fa-calendar-alt">
            <div class="row">
                <x-form.input type="date" name="start" label="DATA DE CRIAÇÃO:" :value="$date($stage->start)" col="md-3" />
                <x-form.input type="date" name="end" label="PRAZO FINAL:" :value="$date($stage->end)" col="md-3" />
                <x-form.input type="date" name="date_conclusion" label="DATA DE CONCLUSÃO:"
                    :value="$date($stage->date_conclusion)" col="md-3" />
                <x-form.select name="status" label="SITUAÇÃO:" :options="$status" :selected="$stage->status"
                    :placeholder="false" col="md-3" />
            </div>
        </x-form.section>

        <x-form.section title="DESCRIÇÃO" icon="fas fa-align-left">
            <x-form.textarea name="description" :value="$stage->description" rows="8" editor />
        </x-form.section>
    </form>
    <x-form.actions formId="stage-form" :cancelHref="route('stage.index')">
        <x-buttons.delete :action="route('stage.destroy', ['stage' => $stage->id])" />
    </x-form.actions>
@endsection
