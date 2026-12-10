{{--
    Área de texto com rótulo e erro. editor: liga o editor de texto rico Jodit (propostas, contratos, descrições).
    Uso: <x-form.textarea name="description" label="DESCRIÇÃO:" :value="$model->description" editor />
--}}
@props([
    'name',
    'label' => null,
    'value' => null,
    'rows' => 4,
    'required' => false,
    'hint' => null,
    'col' => null,
    'editor' => false,
    'id' => null,
])
@php
    $id = $id ?? trim(str_replace(['[', ']'], ['_', ''], $name), '_');
@endphp
<div class="{{ $col ? 'col-12 col-' . $col : '' }} mb-3">
    @if ($label)
        <x-form.label :for="$id" :required="$required">{{ $label }}</x-form.label>
    @endif
    <textarea name="{{ $name }}" id="{{ $id }}" rows="{{ $rows }}" @if ($required) required @endif
        {{ $attributes->class(['form-control', 'is-invalid' => $errors->has($name)]) }}>{{ old($name, $value) }}</textarea>
    @if ($hint)
        <div class="form-text">{{ $hint }}</div>
    @endif
    @error($name)
        <div class="invalid-feedback d-block">{{ $message }}</div>
    @enderror
    @if ($editor)
        <script>
            Jodit.make('#{{ $id }}', { language: 'pt_BR' });
        </script>
    @endif
</div>
