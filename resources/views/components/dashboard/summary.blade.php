{{--
    Quadro-resumo colorido do dashboard: imagem + linhas rótulo/valor.
    Uso: <x-dashboard.summary image="images/invoice.png" :rows="[['label' => 'SALDO:', 'value' => 'R$ 10,00', 'href' => null]]" />
    Para listas livres (ex.: contas bancárias) o mesmo formato de rows serve: label e value com href opcional.
--}}
@props(['image', 'rows' => []])
<div {{ $attributes->merge(['class' => 'dash-summary']) }}>
    <img class="dash-summary-image" src="{{ asset($image) }}" alt="">
    <div class="dash-summary-rows">
        @foreach ($rows as $row)
            @if (!empty($row['href']))
                <a class="dash-summary-row" href="{{ $row['href'] }}">
                    <span class="dash-summary-label">{{ $row['label'] }}</span>
                    <span class="dash-summary-value">{{ $row['value'] }}</span>
                </a>
            @else
                <div class="dash-summary-row">
                    <span class="dash-summary-label">{{ $row['label'] }}</span>
                    <span class="dash-summary-value">{{ $row['value'] }}</span>
                </div>
            @endif
        @endforeach
    </div>
</div>
