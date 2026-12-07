@extends('layouts/master')

@section('title', 'AGENDA')

@section('image-top')
    <i class="fas fa-calendar-alt"></i>
@endsection

@section('buttons')
    <x-buttons.list model="task" :principalColor="$principalColor" />
    <x-buttons.create model="task" :principalColor="$principalColor" />
@endsection

@php
    $priorityColors = [
        'baixa' => '#B9A4D0',
        'média' => '#9A8ABF',
        'alta' => '#6357A1',
        'emergência' => '#392F6D',
    ];
    $today = date('Y-m-d');
    $params = array_filter(['user_id' => $userId != auth()->user()->id ? $userId : null, 'concluidas' => $showDone ? 1 : null]);
@endphp

@section('main')
    <style>
        .agenda-toolbar { display: flex; flex-wrap: wrap; align-items: center; gap: 12px; margin: 8px 0 16px; }
        .agenda-nav { display: flex; align-items: center; gap: 8px; }
        .agenda-nav .btn { width: 36px; height: 36px; padding: 0; display: inline-flex; align-items: center; justify-content: center; }
        .agenda-month { font-size: 22px; font-weight: 600; min-width: 200px; text-align: center; }
        .agenda-filters { display: flex; flex-wrap: wrap; align-items: center; gap: 12px; margin-left: auto; }
        .agenda-grid { display: grid; grid-template-columns: repeat(7, minmax(0, 1fr)); border: 1px solid #ddd; border-radius: 8px; overflow: hidden; }
        .agenda-weekday { padding: 6px; color: white; font-weight: 600; font-size: 13px; text-align: center; }
        .agenda-day { min-height: 120px; padding: 4px 6px 6px; border-top: 1px solid #ddd; border-left: 1px solid #ddd; background: white; display: flex; flex-direction: column; gap: 3px; min-width: 0; }
        .agenda-day:nth-child(7n + 1) { border-left: none; }
        .agenda-day.weekend { background: #faf9fc; }
        .agenda-day.outside { background: #f3f3f3; }
        .agenda-day.outside .agenda-day-number { color: #aaa; }
        .agenda-day-head { display: flex; justify-content: space-between; align-items: center; }
        .agenda-day-number { font-weight: 600; font-size: 15px; width: 28px; height: 28px; display: inline-flex; align-items: center; justify-content: center; border-radius: 50%; }
        .agenda-day.today .agenda-day-number { color: white; }
        .agenda-add { color: #bbb; font-size: 13px; text-decoration: none; visibility: hidden; padding: 0 4px; }
        .agenda-day:hover .agenda-add { visibility: visible; }
        .agenda-add:hover { color: #555; }
        .agenda-task { display: flex; gap: 4px; align-items: baseline; padding: 2px 5px; border-left: 4px solid; border-radius: 4px; background: #f6f4fa; color: #222; text-decoration: none; font-size: 12px; line-height: 1.3; overflow: hidden; }
        .agenda-task:hover { background: #ebe6f3; color: #000; }
        .agenda-task-time { font-weight: 600; flex-shrink: 0; }
        .agenda-task-name { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .agenda-task.late { background: #fdecec; }
        .agenda-task.done .agenda-task-name { text-decoration: line-through; color: #888; }
        .agenda-legend { display: flex; flex-wrap: wrap; gap: 14px; margin-top: 10px; font-size: 12px; color: #666; }
        .agenda-legend span::before { content: ''; display: inline-block; width: 10px; height: 10px; border-radius: 2px; margin-right: 4px; background: var(--legend-color); }

        @media (max-width: 767px) {
            .agenda-grid { grid-template-columns: 1fr; }
            .agenda-weekday, .agenda-day.outside, .agenda-day.empty { display: none; }
            .agenda-day { min-height: 0; border-left: none; }
            .agenda-day-number::after { content: attr(data-weekday); font-weight: 400; font-size: 12px; color: #888; margin-left: 6px; }
            .agenda-add { visibility: visible; }
            .agenda-filters { margin-left: 0; }
        }
    </style>

    <div class="agenda-toolbar">
        <div class="agenda-nav">
            <a class="btn btn-outline-secondary rounded-circle" title="Mês anterior"
                href="{{ route('task.calendar', ['mes' => $previousMonth] + $params) }}"><i class="fas fa-chevron-left"></i></a>
            <div class="agenda-month">{{ $monthName }} {{ $month->year }}</div>
            <a class="btn btn-outline-secondary rounded-circle" title="Próximo mês"
                href="{{ route('task.calendar', ['mes' => $nextMonth] + $params) }}"><i class="fas fa-chevron-right"></i></a>
            @if ($month->format('Y-m') != date('Y-m'))
                <a class="btn btn-sm btn-outline-secondary ms-2" style="width: auto; padding: 0 12px"
                    href="{{ route('task.calendar', $params) }}">Hoje</a>
            @endif
        </div>

        <form class="agenda-filters" method="GET" action="{{ route('task.calendar') }}">
            <input type="hidden" name="mes" value="{{ $month->format('Y-m') }}">
            <select name="user_id" class="form-select form-select-sm" style="width: auto" onchange="this.form.submit()">
                @foreach ($users as $user)
                    <option value="{{ $user->id }}" @selected($user->id == $userId)>
                        {{ $user->contact->name ?? $user->name }}{{ $user->id == auth()->user()->id ? ' (eu)' : '' }}
                    </option>
                @endforeach
            </select>
            <div class="form-check mb-0">
                <input class="form-check-input" type="checkbox" name="concluidas" value="1" id="concluidas"
                    @checked($showDone) onchange="this.form.submit()">
                <label class="form-check-label small" for="concluidas">Mostrar concluídas</label>
            </div>
        </form>
    </div>

    <div class="agenda-grid">
        @foreach (['SEG', 'TER', 'QUA', 'QUI', 'SEX', 'SÁB', 'DOM'] as $weekday)
            <div class="agenda-weekday" style="background-color: {{ $principalColor }}">{{ $weekday }}</div>
        @endforeach

        @foreach ($weeks as $week)
            @foreach ($week as $day)
                @php
                    $date = $day->format('Y-m-d');
                    $dayTasks = $tasks->get($date, collect());
                    $classes = collect([
                        $day->month != $month->month ? 'outside' : null,
                        $day->isWeekend() ? 'weekend' : null,
                        $date == $today ? 'today' : null,
                        $dayTasks->isEmpty() ? 'empty' : null,
                    ])->filter()->implode(' ');
                @endphp
                <div class="agenda-day {{ $classes }}">
                    <div class="agenda-day-head">
                        <span class="agenda-day-number" data-weekday="{{ ['DOM', 'SEG', 'TER', 'QUA', 'QUI', 'SEX', 'SÁB'][$day->dayOfWeek] }}"
                            @if ($date == $today) style="background-color: {{ $principalColor }}" @endif>{{ $day->day }}</span>
                        <a class="agenda-add" title="Nova tarefa neste dia"
                            href="{{ route('task.create', ['date_due' => $date]) }}"><i class="fas fa-plus"></i></a>
                    </div>
                    @foreach ($dayTasks as $task)
                        @php
                            $time = date('H:i', strtotime($task->date_due));
                            $state = $task->status == 'feito' ? 'done' : ($date < $today ? 'late' : '');
                        @endphp
                        <a class="agenda-task {{ $state }}" href="{{ route('task.show', ['task' => $task->id]) }}"
                            style="border-left-color: {{ $priorityColors[$task->priority] ?? '#ccc' }}"
                            title="{{ $task->name }} · prioridade {{ $task->priority }}{{ $task->status == 'aguardar' ? ' · aguardando' : '' }}{{ $state == 'late' ? ' · atrasada' : '' }}">
                            @if ($time != '00:00')
                                <span class="agenda-task-time">{{ $time }}</span>
                            @endif
                            @if ($task->status == 'fazer' && $task->journeys->isNotEmpty())
                                <i class="fas fa-play" style="font-size: 9px; color: {{ $principalColor }}" title="fazendo"></i>
                            @elseif ($task->status == 'aguardar')
                                <i class="fas fa-pause" style="font-size: 9px; color: #888"></i>
                            @endif
                            <span class="agenda-task-name">{{ $task->name }}</span>
                        </a>
                    @endforeach
                </div>
            @endforeach
        @endforeach
    </div>

    <div class="agenda-legend">
        @foreach ($priorityColors as $priority => $color)
            <span style="--legend-color: {{ $color }}">{{ $priority }}</span>
        @endforeach
        <span style="--legend-color: #fdecec">atrasada</span>
    </div>
@endsection
