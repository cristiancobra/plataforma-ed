{{-- Rodapé do formulário: cancelar + salvar, alinhados à direita. --}}
@props(['saveTitle' => 'Salvar alterações', 'cancelHref' => null, 'formId' => null])
<div {{ $attributes->merge(['class' => 'd-flex gap-2 justify-content-end align-items-center mt-4']) }}>
    {{ $slot }}
    <x-buttons.cancel :href="$cancelHref" />
    <x-buttons.save :title="$saveTitle" :principalColor="$principalColor ?? null" :formId="$formId" />
</div>
