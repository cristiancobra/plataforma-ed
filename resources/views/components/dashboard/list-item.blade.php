{{-- Item de lista dos painéis do dashboard: título e subtítulo opcional, clicável. --}}
@props(['href', 'title', 'subtitle' => null])
<a href="{{ $href }}" {{ $attributes->merge(['class' => 'dash-list-item']) }}>
    <span class="dash-list-item-title">{{ $title }}</span>
    @if ($subtitle)
        <span class="dash-list-item-subtitle">{{ $subtitle }}</span>
    @endif
</a>
