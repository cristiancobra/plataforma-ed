{{-- Indicador clicável (número + ícone) usado nos painéis do dashboard. variant: classe btn-* do Bootstrap. --}}
@props(['href', 'value', 'icon' => null, 'variant' => 'info'])
<a href="{{ $href }}" {{ $attributes->merge(['class' => 'text-button btn-' . $variant . ' mt-2']) }}>
    {{ $value }} @if ($icon)<i class="{{ $icon }}"></i>@endif
</a>
