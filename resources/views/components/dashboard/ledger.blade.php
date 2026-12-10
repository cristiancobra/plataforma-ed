{{--
    Painel do dashboard com card lateral (x-dashboard.card) e, ao lado, uma lista de linhas (x-dashboard.ledger-row)
    com link "ver todas" no rodapé. Empilha no celular.
    Uso: <x-dashboard.ledger icon="fas fa-check-square" title="PAGAMENTOS" :links="[...]" moreHref="{{ route('x.index') }}" moreLabel="ver todos">
             @foreach (...) <x-dashboard.ledger-row ...> ... </x-dashboard.ledger-row> @endforeach
         </x-dashboard.ledger>
--}}
@props(['icon', 'title', 'links' => [], 'moreHref' => null, 'moreLabel' => 'ver todos'])
<div {{ $attributes->merge(['class' => 'dash-ledger']) }}>
    <x-dashboard.card :icon="$icon" :title="$title" :links="$links" class="dash-ledger-side" />
    <div class="dash-ledger-body">
        {{ $slot }}
        @if ($moreHref)
            <div class="dash-ledger-more"><a href="{{ $moreHref }}">{{ $moreLabel }}</a></div>
        @endif
    </div>
</div>
