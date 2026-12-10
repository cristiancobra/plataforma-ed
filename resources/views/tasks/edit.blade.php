@extends('layouts/master')

@section('title', 'TAREFAS')

@section('image-top')
    <i class="fa fa-tasks"></i>
@endsection

@section('description')
@endsection

@section('buttons')
    <x-buttons.list model="task" :principalColor="$principalColor" />
@endsection

@section('main')
    @php
        $date = fn ($value) => $value && strtotime($value) > 0 ? date('Y-m-d', strtotime($value)) : null;
        $departmentOptions = collect($departments)->mapWithKeys(fn ($item) => [$item => ucfirst($item)])->all();

        // inclui a oportunidade/projeto atual mesmo que não esteja mais na lista de abertos
        $opportunityOptions = $opportunities->pluck('name', 'id')->all();
        if ($task->opportunity && !isset($opportunityOptions[$task->opportunity_id])) {
            $opportunityOptions = [$task->opportunity_id => $task->opportunity->name] + $opportunityOptions;
        }
        $projectOptions = $projects->pluck('name', 'id')->all();
        if ($task->project && !isset($projectOptions[$task->project_id])) {
            $projectOptions = [$task->project_id => $task->project->name] + $projectOptions;
        }
    @endphp

    <form action="{{ route('task.update', ['task' => $task]) }}" method="post" enctype="multipart/form-data">
        @csrf
        @method('put')

        <x-form.section title="IDENTIFICAÇÃO" icon="fas fa-tasks">
            <div class="row">
                <x-form.input name="name" label="NOME:" :value="$task->name" col="md-6" />
                <x-form.select name="priority" label="PRIORIDADE:" :options="$priorities" :selected="$task->priority"
                    :placeholder="false" col="md-3" />
                <x-form.select name="status" label="SITUAÇÃO:" :options="$status" :selected="$task->status"
                    :placeholder="false" col="md-3" />
            </div>
            <div class="row">
                <x-form.select name="user_id" label="RESPONSÁVEL:" :options="$users" labelField="contact.name"
                    :selected="$task->user_id" :placeholder="false" col="md-6" />
                <x-form.select name="department" label="DEPARTAMENTO:" :options="$departmentOptions"
                    :selected="$task->department" :placeholder="false" col="md-6" />
            </div>
        </x-form.section>

        <x-form.section title="VÍNCULOS" icon="fas fa-link">
            <div class="row">
                <x-form.select name="contact_id" label="CONTATO:" :options="$contacts" :selected="$task->contact_id"
                    placeholder="Não possui" col="md-6" />
                <x-form.select name="company_id" label="ORGANIZAÇÃO:" :options="$companies"
                    :selected="$task->company_id" placeholder="Não possui" col="md-6" />
            </div>
            <div class="row">
                <x-form.select name="opportunity_id" label="OPORTUNIDADE:" :options="$opportunityOptions"
                    :selected="$task->opportunity_id" placeholder="Não possui" col="md-4" />
                @if ($projects->count())
                    <x-form.select name="project_id" label="PROJETO:" :options="$projectOptions"
                        :selected="$task->project_id" placeholder="Não possui" col="md-4" />
                @else
                    <div class="col-12 col-md-4 mb-3">
                        <x-form.label>PROJETO:</x-form.label>
                        <div class="form-control-plaintext">não existe nenhum projeto</div>
                    </div>
                @endif
                <x-form.select name="stage_id" label="ETAPA:" :options="[]" placeholder="Não possui" col="md-4" />
            </div>
        </x-form.section>

        <x-form.section title="PRAZOS" icon="fas fa-calendar-alt">
            <div class="row">
                <x-form.input type="date" name="date_start" label="INÍCIO:" :value="$date($task->date_start)" col="md-3" />
                <x-form.input type="date" name="date_due" label="PRAZO:" :value="$date($task->date_due)" col="md-3" />
                <x-form.input type="time" name="time_due" label="HORA DO PRAZO:"
                    :value="date('H:i', strtotime($task->date_due))" col="md-3" />
                <x-form.input type="date" name="date_conclusion" label="CONCLUSÃO:"
                    :value="$date($task->date_conclusion)" col="md-3" />
            </div>
            <div class="row">
                <x-form.input type="number" name="points" label="PONTOS:" :value="$task->points" col="md-3"
                    class="text-end" />
            </div>
        </x-form.section>

        <x-form.section title="DESCRIÇÃO" icon="fas fa-align-left">
            <x-form.textarea name="description" :value="$task->description" rows="10" editor />
        </x-form.section>

        @if (count($task->images) > 0)
            <x-form.section title="IMAGENS ANEXADAS" icon="fas fa-image">
                <div class="row">
                    @foreach ($task->images as $image)
                        <div class="col-6 col-md-3 col-lg-2 mt-2 mb-2">
                            <img src="{{ asset('storage/' . $image->path) }}" alt="" class="img-fluid w-100 rounded"
                                style="height:120px; object-fit:cover;">
                        </div>
                    @endforeach
                </div>
            </x-form.section>
        @endif

        @if (count($task->attachments) > 0)
            <x-form.section title="ANEXOS (PDF)" icon="fas fa-file-pdf">
                <div class="row">
                    @foreach ($task->attachments as $attachment)
                        <div class="col-6 col-md-3 col-lg-2 mt-2 mb-2">
                            <a href="{{ asset('storage/' . $attachment->path) }}" download="{{ $attachment->name }}"
                                class="text-decoration-none">
                                <div class="card text-center p-3 h-100">
                                    <i class="fa fa-file-pdf text-danger fs-1"></i>
                                    <div class="mt-2">
                                        <strong class="small">{{ Str::limit($attachment->name, 20) }}</strong>
                                    </div>
                                    <small class="text-muted">Clique para baixar</small>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
            </x-form.section>
        @endif

        <x-form.section title="ADICIONAR NOVOS ANEXOS" icon="fas fa-paperclip">
            <div class="row">
                <div class="col-12 col-md-6 mb-3">
                    <x-form.label for="image"><i class="fa fa-image me-1"></i> ANEXAR NOVA IMAGEM:</x-form.label>
                    <input type="file" name="image" id="image" accept="image/*"
                        class="form-control @error('image') is-invalid @enderror">
                    @error('image')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-12 col-md-6 mb-3">
                    <x-form.label for="attachment"><i class="fa fa-file-pdf me-1"></i> ANEXAR NOVO ARQUIVO (PDF):</x-form.label>
                    <input type="file" name="attachment" id="attachment" accept=".pdf"
                        class="form-control @error('attachment') is-invalid @enderror">
                    @error('attachment')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </x-form.section>

        <x-form.actions :cancelHref="route('task.show', ['task' => $task])" />
    </form>
@endsection

@push('scripts')
    <script src="{{ url(mix('js/scripts.js')) }}"></script>
    <script>
        loadProjectStagesJson('project_id', 'stage_id', '/projetos/jsonStages', '{{ $task->stage_id }}');
    </script>
@endpush
