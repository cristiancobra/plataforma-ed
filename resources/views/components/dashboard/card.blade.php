{{--
    Card de atalho do dashboard: ícone + título na cor da conta e uma faixa branca com links em ícone.
    Uso: <x-dashboard.card icon="fas fa-donate" title="PROPOSTAS" :links="[
            ['icon' => 'fas fa-plus-circle', 'title' => 'nova proposta', 'href' => route('proposal.create')],
         ]" />
    Cada link aceita também 'color' (cor do ícone) e 'external' (abre em nova aba).
--}}
@props(['icon', 'title', 'links' => []])
<div {{ $attributes->merge(['class' => 'dash-card']) }}>
    <div class="dash-card-head">
        <i class="{{ $icon }}"></i>
        <div class="dash-card-title">{{ $title }}</div>
    </div>
    @if (count($links))
        <div class="dash-card-links">
            @foreach ($links as $link)
                <a href="{{ $link['href'] }}" title="{{ $link['title'] ?? '' }}" @if (!empty($link['color'])) style="color: {{ $link['color'] }};" @endif @if (!empty($link['external'])) target="_blank" rel="noopener" @endif>
                    <i class="{{ $link['icon'] }}"></i>
                </a>
            @endforeach
        </div>
    @endif
    {{ $slot }}
</div>
