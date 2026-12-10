{{--
    Campos do e-mail, compartilhados entre criar e editar.
    Variáveis: $email (novo ou existente) e, no editar, $users
--}}
<input type="hidden" name="account_id" value="{{ $email->account_id ?? auth()->user()->account_id }}">

<x-form.section title="E-MAIL" icon="fas fa-envelope">
    <div class="row">
        @if ($email->exists)
            <x-form.select name="user_id" label="QUEM ESCREVEU:" :options="$users" labelField="contact.name"
                :selected="$email->user_id" :placeholder="false" col="md-4" />
        @else
            <input type="hidden" name="user_id" value="{{ Auth::user()->id }}">
            <div class="col-12 col-md-4 mb-3">
                <x-form.label>EQUIPE:</x-form.label>
                <div class="form-control-plaintext">{{ Auth::user()->contact->name }}</div>
            </div>
        @endif
        <x-form.input name="title" label="TÍTULO:" :value="$email->title" col="md-5" />
        @if ($email->exists)
            <x-form.select name="status" label="SITUAÇÃO:" :options="['ativo', 'desativado', 'pendente']"
                :selected="$email->status" :placeholder="false" col="md-3" />
        @endif
    </div>
    <x-form.textarea name="message" label="MENSAGEM:" :value="$email->message" rows="10" editor />
</x-form.section>
