{{-- Grade de cards de atalho do dashboard (x-dashboard.card): se ajusta à largura, 2 por linha no celular. --}}
<div {{ $attributes->merge(['class' => 'dash-cards']) }}>
    {{ $slot }}
</div>
