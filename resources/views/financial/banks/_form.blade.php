{{-- Campos do banco, compartilhados entre criar e editar. Variável: $bank (novo ou existente). --}}
<x-form.section title="DADOS DO BANCO" icon="fas fa-university">
    <div class="row">
        <x-form.input name="name" label="NOME:" :value="$bank->name" col="md-8" />
        <x-form.input name="bank_code" label="CÓDIGO:" :value="$bank->bank_code" col="md-4" />
    </div>
</x-form.section>
