{{-- Filtro por ano dos relatórios anuais (POST para a própria rota do relatório). Lista do próximo ano até $from. --}}
@props(['action', 'year' => null, 'from' => 2019])
<form action="{{ $action }}" method="post" {{ $attributes->merge(['class' => 'd-flex flex-wrap gap-2 justify-content-end align-items-center']) }}>
    @csrf
    <select name="year" class="form-select w-auto">
        @for ($y = (int) date('Y') + 1; $y >= $from; $y--)
            <option value="{{ $y }}" @selected((int) ($year ?? date('Y')) === $y)>{{ $y }}</option>
        @endfor
    </select>
    <input class="text-button secondary" type="submit" value="FILTRAR">
    <a class="text-button secondary" href="{{ $action }}">LIMPAR</a>
</form>
