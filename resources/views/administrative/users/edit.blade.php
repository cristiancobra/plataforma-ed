@extends('layouts/master')

@section('title', 'USUÁRIOS')

@section('image-top')
    <i class="fas fa-users"></i>
@endsection

@section('description')
@endsection

@section('buttons')
    <x-buttons.list model="user" :principalColor="$principalColor" />
@endsection

@section('main')
    @php
        $contactName = $user->contact?->name;
        $photo = $user->image ? asset($user->image->path) : asset('images/user.png');
        $roleOptions = array_values(array_unique(array_merge([$user->perfil], $roles)));
    @endphp
    <form action="{{ route('user.update', ['user' => $user->id]) }}" method="post" enctype="multipart/form-data">
        @csrf
        @method('put')

        <x-form.section title="ACESSO" icon="fas fa-user-lock">
            <div class="row">
                <div class="col-12 col-md-4 mb-3">
                    <x-form.label>CONTATO:</x-form.label>
                    <div class="form-control-plaintext">
                        @if ($contactName)
                            <a href="{{ route('contact.edit', ['contact' => $user->contact_id]) }}">{{ $contactName }}</a>
                        @else
                            contato excluído
                        @endif
                    </div>
                </div>
                <x-form.input name="email" label="EMAIL DE ACESSO:" :value="$user->email" col="md-5" />
                <x-form.select name="perfil" label="PERFIL:" :options="$roleOptions" :selected="$user->perfil"
                    :placeholder="false" col="md-3" />
            </div>
            <p class="text-muted small mb-0">
                Criado em {{ dateBr($user->created_at) }} · última atualização em {{ dateBr($user->updated_at) }}
                às {{ timeBr($user->updated_at) }}
            </p>
        </x-form.section>

        <x-form.section title="FOTO" icon="fas fa-camera">
            <div class="row align-items-center">
                <div class="col-12 col-md-3 d-flex justify-content-center mb-3">
                    <div class="profile-picture">
                        <img id="preview" src="{{ $photo }}" alt="Pré-visualização da imagem">
                    </div>
                </div>
                <div class="col-12 col-md-9">
                    <div class="row">
                        <x-form.select name="image_id" label="ESCOLHER UMA FOTO JÁ ENVIADA:" :options="$images"
                            :selected="$user->image_id" placeholder="nenhuma" col="md-12" />
                        <x-form.input type="file" name="image" label="NOVA FOTO:" accept="image/*"
                            onchange="previewImage(event)" col="md-12" />
                    </div>
                </div>
            </div>
            <input type="hidden" name="alt" id="alt" value="foto do usuário {{ $contactName }}">
            <input type="hidden" name="image_type" value="imagem perfil">
            <input type="hidden" name="name" id="name" value="foto do usuário {{ $contactName }}">
        </x-form.section>

        <x-form.actions />
    </form>

    <script>
        function previewImage(event) {
            const file = event.target.files[0];
            const output = document.getElementById('preview');
            if (file) {
                const reader = new FileReader();
                reader.onload = function() {
                    output.src = reader.result;
                };
                reader.readAsDataURL(file);
            } else {
                output.src = "{{ $photo }}";
            }
        }
    </script>
@endsection
