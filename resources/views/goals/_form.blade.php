{{--
    Campos da meta, compartilhados entre criar e editar.
    Variáveis: $goal (novo ou existente), $departments, $status
--}}
@php
    $date = fn ($value) => $value && strtotime($value) > 0 ? date('Y-m-d', strtotime($value)) : null;
    $money = fn ($value) => is_null($value) || $value === '' ? null : formatCurrency($value);
    $types = [
        ['value' => 'execução', 'label' => 'EXECUÇÃO:', 'text' => 'concluir todas as tarefas'],
        ['value' => 'contatos', 'label' => 'MARKETING:', 'text' => 'aumentar contatos para', 'field' => 'goal_contacts', 'kind' => 'number'],
        ['value' => 'receita', 'label' => 'RECEITA:', 'text' => 'atingir faturamento de', 'field' => 'goal_invoices_revenues', 'kind' => 'currency'],
        ['value' => 'despesa', 'label' => 'DESPESA:', 'text' => 'manter despesas abaixo de', 'field' => 'goal_invoices_expenses', 'kind' => 'currency'],
        ['value' => 'entrada', 'label' => 'ENTRADAS:', 'text' => 'atingir entradas de', 'field' => 'goal_transactions_revenues', 'kind' => 'currency'],
        ['value' => 'saída', 'label' => 'SAÍDAS:', 'text' => 'manter saídas abaixo de', 'field' => 'goal_transactions_expenses', 'kind' => 'currency'],
    ];
@endphp

<x-form.section title="IDENTIFICAÇÃO" icon="fas fa-tasks">
    <div class="row">
        <x-form.input name="name" label="NOME:" :value="$goal->name" col="md-8" required />
        <x-form.select name="department" label="DEPARTAMENTO:" :options="$departments" :selected="$goal->department"
            :placeholder="false" col="md-4" />
    </div>
</x-form.section>

<x-form.section title="PRAZOS E SITUAÇÃO" icon="fas fa-calendar-alt">
    <div class="row">
        <x-form.input type="date" name="date_start" label="INÍCIO:"
            :value="$goal->exists ? $date($goal->date_start) : date('Y-m-d')" col="md-4" />
        <x-form.input type="date" name="date_due" label="PRAZO FINAL:"
            :value="$goal->exists ? $date($goal->date_due) : date('Y-m-d')" col="md-4" />
        @if ($goal->exists)
            <x-form.input type="date" name="date_conclusion" label="CONCLUSÃO:" :value="$date($goal->date_conclusion)"
                col="md-4" />
        @endif
    </div>
    @if ($goal->exists)
        <div class="row">
            <x-form.select name="status" label="SITUAÇÃO:" :options="$status" :selected="$goal->status"
                :placeholder="false" col="md-4" />
        </div>
    @endif
</x-form.section>

<x-form.section title="TIPO DE META" icon="fas fa-bullseye">
    @foreach ($types as $type)
        <div class="row align-items-center mb-2">
            <div class="col-12 col-md-6">
                <x-form.radio name="type" :value="$type['value']" :current="$goal->type">
                    <span class="fw-bold" style="color: {{ $principalColor ?? '#874983' }};">{{ $type['label'] }}</span>
                    {{ $type['text'] }}
                </x-form.radio>
            </div>
            @if (isset($type['field']))
                <div class="col-12 col-md-3">
                    @if ($type['kind'] == 'currency')
                        <x-form.input :name="$type['field']" :value="$money($goal->{$type['field']})" currency
                            maxlength="11" class="mb-0" />
                    @else
                        <x-form.input type="number" :name="$type['field']" :value="$goal->{$type['field']}"
                            class="text-end" />
                    @endif
                </div>
            @endif
        </div>
    @endforeach
</x-form.section>

<x-form.section title="DESCRIÇÃO" icon="fas fa-align-left">
    <x-form.textarea name="description" :value="$goal->description" rows="10" editor />
</x-form.section>

@unless ($goal->exists)
    <x-form.section title="IMAGEM" icon="fas fa-image">
        <div class="mb-3">
            <x-form.label for="image">ANEXAR IMAGEM:</x-form.label>
            <input type="file" name="image" id="image" class="form-control">
        </div>
    </x-form.section>
@endunless
