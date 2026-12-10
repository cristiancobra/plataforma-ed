{{--
    Envolve tabelas largas de relatório (ex.: 12 meses + total): no celular rolam na horizontal em vez de espremer
    as colunas. minWidth: largura mínima do conteúdo.
--}}
@props(['minWidth' => '1100px'])
<div {{ $attributes->merge(['class' => 'report-scroll']) }}>
    <div class="report-scroll-inner" style="min-width: {{ $minWidth }};">
        {{ $slot }}
    </div>
</div>
