{{--
    Linha de painel do dashboard: card lateral (x-dashboard.card, com indicadores no slot "stats"), um gráfico
    (slot "chart") e uma lista (slot padrão, com título asideTitle). Empilha no celular e no tablet.
--}}
@props(['icon', 'title', 'links' => [], 'statsTitle' => null, 'asideTitle' => null])
<div {{ $attributes->merge(['class' => 'dash-panel']) }}>
    <x-dashboard.card :icon="$icon" :title="$title" :links="$links" class="dash-panel-side">
        @isset($stats)
            <div class="dash-card-stats">
                @if ($statsTitle)
                    <p class="labels text-center mb-1">{{ $statsTitle }}</p>
                @endif
                <div class="d-flex justify-content-center flex-wrap gap-2">
                    {{ $stats }}
                </div>
            </div>
        @endisset
    </x-dashboard.card>
    @isset($chart)
        <div class="dash-panel-chart">
            {{ $chart }}
        </div>
    @endisset
    <div class="dash-panel-aside">
        @if ($asideTitle)
            <p class="labels text-center">{{ $asideTitle }}</p>
        @endif
        {{ $slot }}
    </div>
</div>
