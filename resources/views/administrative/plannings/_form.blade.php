{{--
    Campos do planejamento, compartilhados entre criar e editar.
    Variáveis: $planning (novo ou existente), $allStatus
--}}
@php
    $expenses = [
        'expenses_prolabore' => 'PROLABORE',
        'expenses_salary' => 'SALÁRIO',
        'expenses_marketing' => 'MARKETING',
        'expenses_production' => 'PRODUÇÃO',
        'expenses_accounting' => 'CONTABILIDADE',
        'expenses_legal' => 'JURÍDICO',
        'expenses_infrastructure' => 'INFRAESTRUTURA',
        'expenses_working_capital' => 'CAPITAL DE GIRO',
    ];
@endphp

<x-form.section title="IDENTIFICAÇÃO" icon="fas fa-calendar-check">
    <div class="row">
        <x-form.input name="name" label="NOME:" :value="$planning->name" col="md-6" required />
        <x-form.input type="date" name="date_creation" label="DATA DE CRIAÇÃO:" :value="$planning->date_creation"
            col="md-3" />
        <x-form.input type="number" name="months" label="PREVISÃO EM MESES:" :value="$planning->months ?? 12"
            min="1" max="24" col="md-3" class="text-end" />
    </div>
    <div class="row">
        <x-form.select name="status" label="SITUAÇÃO:" :options="$allStatus" :selected="$planning->status"
            :placeholder="false" col="md-3" />
    </div>
</x-form.section>

<x-form.section title="DESPESAS MENSAIS (R$)" icon="fas fa-money-bill-wave"
    hint="Previsão de todas as despesas fixas e variáveis (não incluir custos fixos de produtos).">
    <div class="row">
        @foreach ($expenses as $field => $label)
            <x-form.input :name="$field" :label="$label . ':'" :value="formatCurrency($planning->{$field})" currency
                col="md-3" />
        @endforeach
    </div>
    <div class="row">
        <x-form.input type="number" name="increased_expenses" label="CRESCIMENTO DA DESPESA (%):"
            :value="$planning->increased_expenses ?? 1" step=".01" max="1000" class="text-end" col="md-3"
            hint="Previsão do aumento mensal das despesas em percentual." />
        <x-form.input type="number" name="growth_rate" label="CRESCIMENTO DAS VENDAS (%):"
            :value="$planning->growth_rate ?? 1" step=".01" max="1000" class="text-end" col="md-3"
            hint="Previsão de crescimento das vendas em percentual." />
    </div>
</x-form.section>

<x-form.section title="OBSERVAÇÕES" icon="fas fa-align-left">
    <x-form.textarea name="observations" :value="$planning->observations" rows="8" editor />
</x-form.section>
