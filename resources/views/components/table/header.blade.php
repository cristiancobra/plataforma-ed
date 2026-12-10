@props([
    'columns' => [],
    'backgroundColor' => null,
    'class' => '',
])

{{--
    No celular (< 768px) o cabeçalho some e as linhas .row-link seguintes viram cards (ver
    resources/css/index.css e o script "mlist" em layouts/assets). Cada coluna aceita a chave opcional
    'mobile': 'title' (vira o título do card; padrão: primeira coluna) ou 'hide' (oculta no celular).
--}}
<div class="mlist-head row text-center text-white px-2 py-1 mb-2 mt-5 rounded-pill align-items-center {{ $class }}"
    style="font-size: 0.9rem; background-color: {{ $backgroundColor ?? '#6c757d' }}">
    @foreach ($columns as $column)
        <div class="{{ $column['class'] ?? 'col' }} fw-bold" data-mobile="{{ $column['mobile'] ?? '' }}">
            {{ $column['label'] ?? '' }}
        </div>
    @endforeach
</div>
