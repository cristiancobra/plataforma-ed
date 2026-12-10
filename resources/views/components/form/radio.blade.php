{{--
    Opção de radio Bootstrap com rótulo. Mantém a escolha após erro de validação (old()).
    Uso: <x-form.radio name="type" value="receita" :current="$goal->type">RECEITA</x-form.radio>
    - current: valor atualmente gravado (comparado com value); o slot é o rótulo (aceita HTML).
--}}
@props(['name', 'value', 'current' => null, 'id' => null])
@php
    $id = $id ?? $name . '_' . \Illuminate\Support\Str::slug((string) $value, '_');
    $selected = (string) old($name, $current) === (string) $value;
@endphp
<div {{ $attributes->merge(['class' => 'form-check']) }}>
    <input class="form-check-input" type="radio" name="{{ $name }}" id="{{ $id }}" value="{{ $value }}" @checked($selected)>
    <label class="form-check-label" for="{{ $id }}">{{ $slot }}</label>
</div>
