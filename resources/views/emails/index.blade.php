@extends('layouts/index')

@section('title', 'EMAILS')

@section('image-top')
    <i class="fas fa-envelope"></i>
@endsection

@section('description')
@endsection

@section('buttons')
    <x-buttons.create model="email" :principalColor="$principalColor ?? null" />
@endsection

@section('table')
    <div>
        <p style="text-align: center;width: 100%">
            Configure seu email no celular ou gerenciador de email:
            <br>
            Servidor de entrada: acadia.mxroute.com -- IMAP Port: 993
            <br>
            Servidor de saída: acadia.mxroute.com -- SMTP Port: 465
        </p>
    </div>

    <div>
        <p class="subtitulo-roxo" style="text-align: right;padding-top: 2%;padding-right: 6%">
            Você possui <span class="labels">{{ $total }} contas </span> com <span
                class="labels">{{ $totalGBs }}GBs </span>
        </p>
        <br>
        <x-table.header :background-color="$principalColor" class="mt-2" :columns="[
            ['label' => 'TÍTULO', 'class' => 'col-4'],
            ['label' => 'ESCRITO POR', 'class' => 'col-3'],
            ['label' => 'ESPAÇO', 'class' => 'col-1'],
            ['label' => 'SENHA', 'class' => 'col-2'],
            ['label' => 'SITUAÇÃO', 'class' => 'col-2'],
        ]" />

        @foreach ($emails as $email)
            <div class="row row-link border-bottom py-2 align-items-center"
                data-href="{{ route('email.show', ['email' => $email]) }}">
                <div class="col-4 fw-bold">
                    <a class="button-round" href="https://empresadigital.net.br/webmail" target="_blank" title="Webmail">
                        <i class='fa fa-envelope'></i>
                    </a>
                    {{ $email->title }}
                </div>
                <div class="col-3 text-center">
                    {{ $email->user->contact->name ?? '-' }}
                </div>
                <div class="col-1 text-center">
                    {{ $email->storage }}
                </div>
                <div class="col-2 text-center">
                    {{ $email->email_password }}
                </div>
                <div class="col-2 text-center">
                    <x-table.badge :label="$email->status" :colors="match ($email->status) {
                        'ativo' => ['#E3F5E8', '#28A745'],
                        'desativado' => null,
                        default => ['#FFF6D6', '#B88700'],
                    }" />
                </div>
            </div>
        @endforeach
    </div>
    <br>
@endsection
