{{--
    Select .form-select. Aceita coleção Eloquent, array associativo (valor => rótulo) ou array simples
    (valor = rótulo).
    Uso: <x-form.select name="contact_id" label="CONTATO:" :options="$contacts" :selected="$model->contact_id" col="md-4" />
    - labelField/valueField: campos usados na coleção (labelField aceita notação de ponto, ex.: "contact.name").
    - placeholder: primeira opção vazia; passe :placeholder="false" para não ter opção vazia.
    - O slot vai logo abaixo do select (ex.: link "+ novo contato").
    - Sem label e sem col, mantém o formato antigo (só o select), usado nos filtros.
--}}
@props([
    'name',
    'options' => [],
    'placeholder' => 'Selecione...',
    'selected' => null,
    'labelField' => 'name',
    'valueField' => 'id',
    'label' => null,
    'col' => null,
    'required' => false,
    'hint' => null,
    'id' => null,
])

@php
    $selectOptions = [];
    if (is_object($options) && method_exists($options, 'toArray')) {
        foreach ($options as $item) {
            $selectOptions[data_get($item, $valueField)] = data_get($item, $labelField);
        }
    } elseif (is_array($options)) {
        $isAssoc = array_keys($options) !== range(0, count($options) - 1);
        $selectOptions = $isAssoc ? $options : array_combine($options, $options);
    }
    $current = old($name, $selected);
    $id = $id ?? trim(str_replace(['[', ']'], ['_', ''], $name), '_');
    $field = $label !== null || $col !== null;
@endphp

<div class="{{ $field ? ($col ? 'col-12 col-' . $col . ' mb-3' : 'mb-3') : 'col-auto' }}">
    @if ($label)
        <x-form.label :for="$id" :required="$required">{{ $label }}</x-form.label>
    @endif
    <select name="{{ $name }}" id="{{ $id }}" @if ($required) required @endif
        {{ $attributes->class(['form-select', 'is-invalid' => $errors->has($name)]) }}>
        @if ($placeholder !== false && !is_null($placeholder))
            <option value="">{{ $placeholder }}</option>
        @endif
        @foreach ($selectOptions as $value => $optionLabel)
            <option value="{{ $value }}" {{ (string) $current === (string) $value ? 'selected' : '' }}>
                {{ $optionLabel }}
            </option>
        @endforeach
    </select>
    {{ $slot }}
    @if ($hint)
        <div class="form-text">{{ $hint }}</div>
    @endif
    @if ($field)
        @error($name)
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    @endif
</div>
