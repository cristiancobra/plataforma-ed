@extends('layouts/show')

@section('title', 'IMAGENS')

@section('image-top')
    <i class="fas fa-image"></i>
@endsection

@section('actions')
    <x-buttons.edit model="image" :object="$image" />
@endsection

@section('buttons')
    <x-buttons.list model="image" :object="$image ?? null" :principalColor="$principalColor ?? null" />
@endsection

@section('trash')
    <x-buttons.trash :object="$image" model="image" />
@endsection

@section('name', $image->name)

@section('status', $image->status)


@section('fieldsId')
    @php
        if ($image->contact) {
            $sender = ['value' => $image->contact->name, 'href' => route('contact.show', ['contact' => $image->contact_id])];
        } elseif (isset($image->user->contact->name)) {
            $sender = ['value' => $image->user->contact->name, 'href' => route('user.show', ['user' => $image->user_id])];
        } else {
            $sender = ['value' => 'foi excluído'];
        }
    @endphp
    <x-show.field-grid :items="[['label' => 'ENVIADO POR'] + $sender]" />
    <div class="row mt-5">
        <div class='col-12' style='text-align: center'>
            <div class='image-show'>
                <img src="{{ asset('storage/' . $image->path) }}"
                    style="max-width: 100%; max-height: 100%; object-fit: contain;" alt="{{ $image->name }}">
            </div>
        </div>
    </div>
@endsection


@section('description')
    {!! html_entity_decode($image->alt) !!}
@endsection


@section('main')
@endsection

@section('deleteButton', route('image.destroy', ['image' => $image->id]))

@section('editButton', route('image.edit', ['image' => $image->id]))

@section('backButton', route('image.index'))

@section('createdAt')
    <div class='row' style='margin-top: 30px'>
        <div class='col-12'style='padding-top: -10px'>
            Primeiro registro em: {{ date('d/m/Y H:i', strtotime($image->created_at)) }}
        </div>
    </div>
@endsection
