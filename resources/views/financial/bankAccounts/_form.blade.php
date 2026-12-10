{{--
    Campos da conta bancária, compartilhados entre criar e editar.
    Variáveis: $bankAccount (novo ou existente), $banks, $types
--}}
@php
    $date = fn ($value) => $value && strtotime($value) > 0 ? date('Y-m-d', strtotime($value)) : null;
@endphp

<x-form.section title="IDENTIFICAÇÃO" icon="fas fa-university">
    <div class="row">
        <x-form.input name="name" label="NOME / APELIDO:" :value="$bankAccount->name" col="md-6" />
        <x-form.select name="bank_id" label="BANCO:" :options="$banks" :selected="$bankAccount->bank_id"
            :placeholder="false" col="md-6" />
    </div>
    <div class="row">
        <x-form.select name="type" label="TIPO DE CONTA:" :options="$types" :selected="$bankAccount->type"
            :placeholder="false" col="md-6" />
        <x-form.select name="status" label="SITUAÇÃO:" :options="returnBankAccountStatus()"
            :selected="$bankAccount->status" :placeholder="false" col="md-6" />
    </div>
</x-form.section>

<x-form.section title="DADOS DA CONTA" icon="fas fa-id-card">
    <div class="row">
        <x-form.input name="agency" label="NÚMERO DA AGÊNCIA:" :value="$bankAccount->agency" col="md-4" />
        <x-form.input name="account_number" label="NÚMERO DA CONTA:" :value="$bankAccount->account_number" col="md-4" />
        <x-form.input name="pix" label="CHAVE PIX:" :value="$bankAccount->pix" col="md-4" />
    </div>
    <div class="row">
        <x-form.input type="date" name="date_creation" label="DATA DE ABERTURA:"
            :value="$date($bankAccount->date_creation)" col="md-4" />
        <x-form.input type="date" name="date_closing" label="DATA DE FECHAMENTO:"
            :value="$date($bankAccount->date_closing)" col="md-4" />
        <x-form.input name="opening_balance" label="SALDO INICIAL (R$):" currency
            :value="formatCurrency($bankAccount->opening_balance ?? 0)" col="md-4" />
    </div>
</x-form.section>

<x-form.section title="OBSERVAÇÕES" icon="fas fa-align-left">
    <x-form.textarea name="observations" :value="$bankAccount->observations" rows="8" editor />
</x-form.section>
