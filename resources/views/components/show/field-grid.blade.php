{{--
    Grade de pares rótulo/valor no padrão das telas de detalhe (rótulo na cor da conta, valor com borda),
    dois pares por linha no desktop e um por linha no celular.
    $items: array de ['label' => ..., 'value' => string|HtmlString|null, 'href' => url opcional (vira link)].
--}}
@props(['items'])
@foreach (array_chunk($items, 2) as $pair)
    <div class="row g-0 mb-md-3">
        @foreach ($pair as $item)
            <div class="col-4 col-md-2 text-white text-center py-2 px-1 d-flex align-items-center justify-content-center mb-2 mb-md-0"
                style="background-color: {{ $principalColor }}; font-size: clamp(0.68rem, 3vw, 1rem);">
                {{ $item['label'] }}
            </div>
            <div class="col-8 {{ count($pair) === 1 ? 'col-md-10' : 'col-md-4' }} border border-start-0 text-center py-2 px-1 d-flex align-items-center justify-content-center mb-2 mb-md-0"
                style="word-break: break-word;">
                @if ($item['value'] === null || $item['value'] === '')
                    -
                @elseif (!empty($item['href']))
                    <a href="{{ $item['href'] }}">{{ $item['value'] }}</a>
                @else
                    {{ $item['value'] }}
                @endif
            </div>
        @endforeach
    </div>
@endforeach
