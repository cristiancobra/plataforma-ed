{{--
    Campos do texto/documento, compartilhados entre criar e editar.
    Variáveis: $text (novo ou existente), $departments, $types, $status e, no editar, $users
--}}
@php
    $fixedType = in_array(request('type'), ['proposta de valor', 'apresentação da empresa', 'força']) ? request('type') : null;
@endphp

<x-form.section title="IDENTIFICAÇÃO" icon="fas fa-file">
    <div class="row">
        <x-form.input name="name" label="NOME INTERNO:" :value="$text->name" col="md-6" />
        <x-form.input name="title" label="TÍTULO PÚBLICO:" :value="$text->title" col="md-6" />
    </div>
    <div class="row">
        @if ($text->exists)
            <x-form.select name="user_id" label="RESPONSÁVEL:" :options="$users" labelField="contact.name"
                :selected="$text->user_id" :placeholder="false" col="md-3" />
        @endif
        <x-form.select name="department" label="DEPARTAMENTO:" :options="$departments" :selected="$text->department"
            :placeholder="false" col="md-3" />
        @if (!$text->exists && $fixedType)
            <input type="hidden" name="type" value="{{ $fixedType }}">
        @else
            <x-form.select name="type" label="TIPO:" :options="$types" :selected="$text->type" :placeholder="false" col="md-3" />
        @endif
        <x-form.select name="status" label="SITUAÇÃO:" :options="$status" :selected="$text->status" :placeholder="false" col="md-3" />
    </div>
</x-form.section>

<x-form.section title="TEXTO" icon="fas fa-align-left">
    <x-form.textarea name="text" :value="$text->text" rows="20" editor />
</x-form.section>

<x-form.section title="ANEXOS" icon="fas fa-paperclip">
    <div class="row">
        <div class="col-12 col-md-6 mb-3">
            <x-form.label for="image"><i class="fa fa-image me-1"></i> {{ $text->exists ? 'ANEXAR NOVA IMAGEM:' : 'ANEXAR IMAGEM:' }}</x-form.label>
            <input type="file" name="image" id="image" class="form-control @error('image') is-invalid @enderror" accept="image/*">
            @error('image')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-12 col-md-6 mb-3">
            <x-form.label for="attachment"><i class="fa fa-file-pdf me-1"></i> {{ $text->exists ? 'ANEXAR NOVO ARQUIVO (PDF):' : 'ANEXAR ARQUIVO (PDF):' }}</x-form.label>
            <input type="file" name="attachment" id="attachment" class="form-control @error('attachment') is-invalid @enderror" accept=".pdf">
            @error('attachment')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>
    </div>
</x-form.section>

@if ($text->exists && count($text->images) > 0)
    <x-form.section title="IMAGENS" icon="fas fa-image">
        <div class="row">
            @foreach ($text->images as $image)
                <div class="col-6 col-md-3 mb-3">
                    <img src="{{ asset('storage/' . $image->path) }}" alt="{{ $image->name }}" class="img-thumbnail"
                        style="max-width: 100%; height: auto;">
                </div>
            @endforeach
        </div>
    </x-form.section>
@endif

@if ($text->exists && count($text->attachments) > 0)
    <x-form.section title="ANEXOS ATUAIS" icon="fas fa-file-pdf">
        <div class="row">
            @foreach ($text->attachments as $attachment)
                <div class="col-12 col-md-4 mb-3">
                    <a href="{{ asset('storage/' . $attachment->path) }}" download="{{ $attachment->name }}"
                        class="text-decoration-none">
                        <div class="card text-center p-3 h-100">
                            <i class="fa fa-file-pdf text-danger" style="font-size: 48px;"></i>
                            <div class="mt-2"><strong>{{ $attachment->name }}</strong></div>
                            <small class="text-muted">Clique para baixar</small>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </x-form.section>
@endif
