{{-- Link pequeno abaixo de um select para cadastrar um novo registro (substitui o helper createButtonAdd). --}}
@props(['route', 'params' => [], 'label' => 'Novo'])
<a href="{{ route($route, $params) }}" {{ $attributes->merge(['class' => 'small d-inline-block mt-1']) }}
    style="color: {{ $principalColor ?? '#874983' }};">
    <i class="fas fa-plus-circle"></i> {{ $label }}
</a>
