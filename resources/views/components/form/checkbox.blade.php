{{--
    Checkbox Bootstrap com rótulo. Mantém a marcação após erro de validação (old()).
    Uso: <x-form.checkbox name="authorization_email" label="Aceita e-mails" :checked="$contact->authorization_email" />
    Lista (name com []): <x-form.checkbox name="contacts[]" :value="$contact->id" :label="$contact->name" :checked="..." spacing="" />
    - spacing: classes de margem do wrapper (padrão "mt-4", para alinhar com campos ao lado).
--}}
@props(['name', 'label', 'checked' => false, 'value' => 1, 'id' => null, 'spacing' => 'mt-4'])
@php
    $isArray = str_ends_with($name, '[]');
    $baseName = $isArray ? substr($name, 0, -2) : $name;
    $id = $id ?? ($isArray ? $baseName . '_' . $value : $name);
    if (session()->hasOldInput()) {
        $isChecked = $isArray
            ? in_array((string) $value, array_map('strval', (array) old($baseName, [])), true)
            : (string) old($baseName) === (string) $value;
    } else {
        $isChecked = (bool) $checked;
    }
@endphp
<div {{ $attributes->merge(['class' => trim('form-check ' . $spacing)]) }}>
    <input class="form-check-input" type="checkbox" name="{{ $name }}" id="{{ $id }}" value="{{ $value }}"
        @checked($isChecked)>
    <label class="form-check-label text-break" for="{{ $id }}">{{ $label }}</label>
</div>
