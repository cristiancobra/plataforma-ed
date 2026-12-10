{{--
    Campos do domínio, compartilhados entre criar e editar.
    Variáveis: $domain (novo ou existente), $sites, $contacts
--}}
<input type="hidden" name="account_id" value="{{ $domain->account_id ?? auth()->user()->account_id }}">

<x-form.section title="DOMÍNIO" icon="fas fa-globe">
    <div class="row">
        <x-form.input name="name" label="DOMÍNIO:" :value="$domain->name" col="md-6" />
        @if (!$domain->exists && app('request')->input('siteName') == 'não possui')
            <div class="col-12 col-md-6 mb-3">
                <x-form.label>SITE:</x-form.label>
                <div class="form-control-plaintext">Criar site depois</div>
            </div>
        @else
            <x-form.select name="site_id" label="SITE:" :options="$sites" :selected="$domain->site_id"
                placeholder="Não foi criado" col="md-6" />
        @endif
    </div>
    <div class="row">
        <x-form.select name="contact_id" label="NOME DO TITULAR:" :options="$contacts" :selected="$domain->contact_id"
            :placeholder="false" col="md-6" />
        <x-form.input type="date" name="due_date" label="DATA DE VENCIMENTO:"
            :value="$domain->due_date ? date('Y-m-d', strtotime($domain->due_date)) : null" col="md-3" />
        <x-form.select name="status" label="SITUAÇÃO:" :options="returnStatusActive()" :selected="$domain->status"
            :placeholder="false" col="md-3" />
    </div>
</x-form.section>

<x-form.section title="PROVEDOR" icon="fas fa-server">
    <div class="row">
        <x-form.input name="provider" label="PROVEDOR DO DOMÍNIO:" :value="$domain->provider" col="md-4" />
        <x-form.input name="link_provider" label="LINK DO PROVEDOR:" :value="$domain->link_provider" col="md-4" />
        <x-form.input name="provider_password" label="SENHA DO PROVEDOR:" :value="$domain->provider_password" col="md-4" />
    </div>
</x-form.section>
