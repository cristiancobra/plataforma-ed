{{-- Lista de tarefas de uma etapa do projeto (ou sem etapa). Uso: @include('projects._tasks-list', ['tasks' => ...]) --}}
<x-table.header :background-color="$principalColor" class="mt-2 mx-0" :columns="[
    ['label' => 'RESPONSÁVEL', 'class' => 'col-1'],
    ['label' => 'INÍCIO', 'class' => 'col-1'],
    ['label' => 'TAREFA', 'class' => 'col-7', 'mobile' => 'title'],
    ['label' => 'CONCLUSÃO', 'class' => 'col-1'],
    ['label' => 'PRIORIDADE', 'class' => 'col-1'],
    ['label' => 'SITUAÇÃO', 'class' => 'col-1'],
]" />

@foreach ($tasks as $task)
    @if ($task->trash != 1)
        <div class='row row-link table2 position-relative mx-md-4' data-href='{{ route('task.show', ['task' => $task->id]) }}'
            style="color: {{ $principalColor }}; border-left-color: {{ $complementaryColor }};">
            <div class='cel col-1'>
                @if (isset($task->user->image))
                    <div class='profile-picture-small'>
                        <a class='white' href='{{ route('user.show', ['user' => $task->user->id]) }}'>
                            <img src='{{ asset($task->user->image->path) }}' width='100%' height='100%'>
                        </a>
                    </div>
                @elseif(isset($task->user->contact->name))
                    <a class='white' href='{{ route('user.show', ['user' => $task->user->id]) }}'>
                        {{ $task->user->contact->name }}
                    </a>
                @else
                    membro da equipe excluído
                @endif
            </div>
            <div class='cel col-1' style="font-weight: 600">
                {{ date('d/m/Y', strtotime($task->date_start)) }}
            </div>
            <div class='cel col-7 justify-content-start'>
                {{ $task->name }}
            </div>

            {{ formatDateDue($task) }}

            {{ formatPriority($task) }}

            {{ formatStatus($task) }}
        </div>
    @endif
@endforeach
