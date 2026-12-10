@extends('layouts/master')

@section('title', 'USUÁRIOS')

@section('image-top')
    <i class="fas fa-users"></i>
@endsection

@section('description')
@endsection

@section('buttons')
    <x-buttons.list model='user' :principalColor=$principalColor ?? null />
@endsection

@section('main')
    <form action="{{ route('user.store') }}" method="post">
        @csrf
        <x-form.section title="ACESSO" icon="fas fa-user-lock">
            <div class="row">
                <x-form.select name="contact_id" label="CONTATO:" :options="$contacts" placeholder="Selecione..." col="md-6">
                    <x-form.add-link route="contact.create" :params="['type' => 'equipe']" label="Novo contato" />
                </x-form.select>
                <x-form.select name="perfil" label="PERFIL:" :options="['administrador' => 'administrador', 'equipe' => 'equipe', 'funcionario' => 'funcionário']"
                    :placeholder="false" col="md-6" />
            </div>
            <div class="row">
                <x-form.input name="email" label="EMAIL (LOGIN):" col="md-6" />
                <x-form.input type="password" name="password" label="SENHA DO USUÁRIO:" col="md-6" autocomplete="new-password" />
            </div>
        </x-form.section>
        <x-form.actions saveTitle="Criar usuário" />
    </form>
@endsection
