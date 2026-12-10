{{--
    Campos da jornada, compartilhados entre criar e editar.
    Variáveis: $journey (nova ou existente), $tasks, $users (edição)
--}}
@php
    $taskOptions = $tasks->pluck('name', 'id')->all();
    $selectedTask = $journey->task_id ?? request('taskId');
    if ($journey->exists && $journey->task && !isset($taskOptions[$journey->task_id])) {
        $taskOptions = [$journey->task_id => $journey->task->name] + $taskOptions;
    } elseif (!$journey->exists && request('taskId') && !isset($taskOptions[request('taskId')])) {
        $taskOptions = [request('taskId') => request('taskName')] + $taskOptions;
    }
    $journeyEnd = $journey->exists && $journey->end && $journey->end != '0' ? $journey->end : null;
@endphp

<x-form.section title="JORNADA" icon="fas fa-coffee">
    <div class="row">
        @if ($journey->exists)
            <x-form.select name="user_id" label="EQUIPE:" :options="$users" labelField="contact.name"
                :selected="$journey->user_id" :placeholder="false" col="md-6" />
        @else
            <div class="col-12 col-md-6 mb-3">
                <x-form.label>EQUIPE:</x-form.label>
                <input type="hidden" name="user_id" value="{{ Auth::user()->id }}">
                <div class="form-control-plaintext">{{ Auth::user()->contact->name }}</div>
            </div>
        @endif
        <x-form.select name="task_id" label="TAREFA:" :options="$taskOptions" :selected="$selectedTask"
            placeholder="Selecione a tarefa" col="md-6">
            <x-form.add-link route="task.create" label="Nova tarefa" target="_blank" />
        </x-form.select>
    </div>
    <div class="row">
        <x-form.input type="date" name="date" label="DATA:"
            :value="$journey->exists ? date('Y-m-d', strtotime($journey->start)) : date('Y-m-d')" col="md-4" />
        <x-form.input type="time" name="start" label="INÍCIO:"
            :value="$journey->exists ? date('H:i', strtotime($journey->start)) : date('H:i')" col="md-4" />
        <x-form.input type="time" name="end" label="TÉRMINO:" :value="$journeyEnd" col="md-4" />
    </div>
</x-form.section>

<x-form.section title="OBSERVAÇÕES" icon="fas fa-align-left">
    <x-form.textarea name="description" :value="$journey->description" rows="6" editor />
</x-form.section>
