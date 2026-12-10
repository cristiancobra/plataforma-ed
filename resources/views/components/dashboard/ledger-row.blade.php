{{--
    Linha clicável de x-dashboard.ledger. O slot recebe as células:
    <span class="dash-ledger-date">, <span class="dash-ledger-text"> (pode conter <a>) e <span class="dash-ledger-value">.
    color: cor da data/valores e da borda esquerda.
--}}
@props(['href', 'color' => null])
<div {{ $attributes->merge(['class' => 'dash-ledger-row']) }} style="--ledger-color: {{ $color ?? 'var(--principal-color, #874983)' }}">
    <a class="stretched-link" href="{{ $href }}" aria-label="abrir"></a>
    {{ $slot }}
</div>
