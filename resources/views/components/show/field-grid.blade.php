{{--
    Grade de pares rótulo/valor no padrão das telas de detalhe (rótulo na cor da conta, valor com borda),
    dois pares por linha no desktop e um por linha no celular (estilos .field-grid em resources/css/show.css).
    $items: array de ['label' => ..., 'value' => string|HtmlString|null, 'href' => url opcional (vira link)].
--}}
@props(['items'])
<div class="field-grid">
    @foreach (array_values($items) as $i => $item)
        {{-- item ímpar que sobra no fim ocupa a linha inteira --}}
        <div class="field-grid-item {{ $loop->last && count($items) % 2 === 1 ? 'field-grid-wide' : '' }}">
            <div class="field-grid-label" style="background-color: {{ $principalColor }};">
                {{ $item['label'] }}
            </div>
            <div class="field-grid-value">
                @if ($item['value'] === null || $item['value'] === '')
                    -
                @elseif (!empty($item['href']))
                    <a href="{{ $item['href'] }}">{{ $item['value'] }}</a>
                @else
                    {{ $item['value'] }}
                @endif
            </div>
        </div>
    @endforeach
</div>
