{{--
    Campos do texto do sistema, compartilhados entre criar e editar.
    Variáveis: $systemText (novo ou existente), $departments, $types, $status
--}}
@php
    $fixedType = in_array(request('type'), ['proposta de valor', 'apresentação da empresa', 'força']) ? request('type') : null;
@endphp

<x-form.section title="IDENTIFICAÇÃO" icon="fas fa-file-alt">
    <div class="row">
        <x-form.input name="name" label="NOME INTERNO:" :value="$systemText->name" col="md-6" />
        <x-form.input name="title" label="TÍTULO PÚBLICO:" :value="$systemText->title" col="md-6" />
    </div>
    <div class="row">
        <x-form.select name="department" label="DEPARTAMENTO:" :options="$departments" :selected="$systemText->department"
            :placeholder="false" col="md-4" />
        @if (!$systemText->exists && $fixedType)
            <input type="hidden" name="type" value="{{ $fixedType }}">
        @else
            <x-form.select name="type" label="TIPO:" :options="$types" :selected="$systemText->type" :placeholder="false" col="md-4" />
        @endif
        <x-form.select name="status" label="SITUAÇÃO:" :options="$status" :selected="$systemText->status" :placeholder="false" col="md-4" />
    </div>
</x-form.section>

<x-form.section title="TEXTO" icon="fas fa-align-left">
    <x-form.textarea name="text" :value="$systemText->text" rows="20" editor />
</x-form.section>
