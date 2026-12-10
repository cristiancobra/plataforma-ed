@extends('layouts/show')

@section('title', 'DOCUMENTOS')

@section('image-top')
    <i class="fa fa-file"></i>
@endsection

@section('actions')
    <x-buttons.edit model="text" :object="$text" />
@endsection

@section('buttons')
    <x-buttons.list model="text" :object="$text ?? null" :principalColor="$principalColor ?? null" />
@endsection

@section('trash')
    <x-buttons.trash :object="$text" model="text" />
@endsection

@section('name', $text->name)


@section('priority', $priority)


@section('status', $status)


@section('fieldsId')
    @php
        // várias páginas: lista de links (HtmlString) dentro do valor
        $pagesValue = empty($pages) || count($pages) == 0
            ? 'não vinculado'
            : new \Illuminate\Support\HtmlString(collect($pages)->map(fn ($page) =>
                '<a href="' . e(route('page.edit', ['page' => $page])) . '">' . e($page->name) . '</a>')->implode('<br>'));
    @endphp
    <x-show.field-grid :items="[
        ['label' => 'RESPONSÁVEL', 'value' => $text->user->contact->name ?? 'foi excluído',
            'href' => isset($text->user->contact->name) ? route('user.show', ['user' => $text->user_id]) : null],
        ['label' => 'DEPARTAMENTO', 'value' => $text->department],
        ['label' => 'PÁGINAS', 'value' => $pagesValue],
    ]" />
@endsection


@section('description')
    <br>
    {!! html_entity_decode($text->title) !!}
    <br>
    <br>
    {!! html_entity_decode($text->text) !!}
    <br>
@endsection

@section('images')
    @if (count($text->images) > 0)
        <div class='show-label-large mt-5'>
            IMAGENS
        </div>
        <div class='description-field'>
            <div class="row">
                @foreach ($text->images as $image)
                    <div class='col'>
                        <img src="{{ asset('storage/' . $image->path) }}" alt="{{ $image->name }}"
                            style="max-width: 100%; height: auto; border: 1px solid #ddd; border-radius: 4px; padding: 5px;">
                    </div>
                @endforeach
            </div>
        </div>
    @endif
@endsection


@section('attachments')
    @if (count($text->attachments) > 0)
        <div class='show-label-large mt-5'>
            ANEXOS
        </div>
        <div class='description-field'>
            <div class="row">
                @foreach ($text->attachments as $attachment)
                    <div class='col-md-4 mb-3'>
                        <a href="{{ asset('storage/' . $attachment->path) }}" download="{{ $attachment->name }}"
                            class="text-decoration-none">
                            <div class="card text-center p-3 h-100">
                                <i class="fa fa-file-pdf text-danger" style="font-size: 48px;"></i>
                                <div class="mt-2">
                                    <strong>{{ $attachment->name }}</strong>
                                </div>
                                <small class="text-muted">Clique para baixar</small>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
@endsection


@section('editButton', route('text.edit', ['text' => $text]))

@section('backButton', route('text.index'))

@section('createdAt')
    <div class='row' style='margin-top: 30px'>
        <div class='col-12'style='padding-top: -10px'>
            Primeiro registro em: {{ date('d/m/Y H:i', strtotime($text->created_at)) }}
        </div>
    </div>
@endsection
