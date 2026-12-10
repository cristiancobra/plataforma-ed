{{--
    Campo de formulário com rótulo, input .form-control e mensagem de erro.
    Uso: <x-form.input name="name" label="NOME:" :value="$model->name" col="md-6" required />
    - col: largura da coluna a partir do breakpoint (ex.: "md-6"); no celular ocupa a linha inteira.
    - currency: aplica a máscara de moeda (formatCurrencyReal, formato 1.234,56) e alinha à direita.
    - Demais atributos (placeholder, step, min, max, readonly...) vão para o <input>.
--}}
@props([
    'name',
    'label' => null,
    'type' => 'text',
    'value' => null,
    'required' => false,
    'hint' => null,
    'col' => null,
    'currency' => false,
    'id' => null,
])
@php
    $id = $id ?? trim(str_replace(['[', ']'], ['_', ''], $name), '_');
    $errorKey = trim(str_replace(['[', ']'], ['.', ''], $name), '.');
    $current = $type === 'password' || $type === 'file' ? null : old($errorKey, $value);
@endphp
<div class="{{ $col ? 'col-12 col-' . $col : '' }} mb-3">
    @if ($label)
        <x-form.label :for="$id" :required="$required">{{ $label }}</x-form.label>
    @endif
    <input type="{{ $type }}" name="{{ $name }}" id="{{ $id }}"
        @if (!is_null($current)) value="{{ $current }}" @endif
        @if ($required) required @endif
        @if ($currency) onkeyup="formatCurrencyReal('{{ $id }}')" inputmode="decimal" @endif
        {{ $attributes->class(['form-control', 'text-end' => $currency, 'is-invalid' => $errors->has($errorKey)]) }}>
    @if ($hint)
        <div class="form-text">{{ $hint }}</div>
    @endif
    @error($errorKey)
        <div class="invalid-feedback d-block">{{ $message }}</div>
    @enderror
</div>
