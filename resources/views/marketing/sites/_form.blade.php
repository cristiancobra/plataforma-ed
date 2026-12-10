{{--
    Campos do site, compartilhados entre criar e editar.
    Variáveis: $site (novo ou existente)
--}}
<input type="hidden" name="account_id" value="{{ $site->account_id ?? auth()->user()->account_id }}">

<x-form.section title="SITE" icon="fas fa-window-maximize">
    <div class="row">
        <x-form.input name="name" label="NOME:" :value="$site->name" col="md-6" />
        <x-form.input type="date" name="creation_date" label="DATA DE CRIAÇÃO:"
            :value="$site->creation_date ? date('Y-m-d', strtotime($site->creation_date)) : null" col="md-3" />
        <x-form.select name="status" label="SITUAÇÃO:" :options="returnStatusActive()" :selected="$site->status"
            :placeholder="false" col="md-3" />
    </div>
    <div class="row">
        <x-form.input name="link_edit" label="ENDEREÇO PARA EDITAR:" :value="$site->link_edit" col="md-4" />
        <x-form.input name="site_login" label="LOGIN DO SITE:" :value="$site->site_login" col="md-4" />
        <x-form.input name="site_password" label="SENHA DO SITE:" :value="$site->site_password" col="md-4" />
    </div>
    @unless ($site->exists)
        <x-form.add-link route="domain.create" :params="['siteName' => 'não possui']" label="Adicionar um domínio" />
    @endunless
</x-form.section>

<x-form.section title="HOSPEDAGEM" icon="fas fa-server">
    <div class="row">
        <x-form.input name="hosting" label="HOSPEDAGEM:" :value="$site->hosting" col="md-6" />
        <x-form.input name="link_hosting" label="LINK DA HOSPEDAGEM:" :value="$site->link_hosting" col="md-6" />
    </div>
    <div class="row">
        <x-form.input name="hosting_login" label="LOGIN DA HOSPEDAGEM:" :value="$site->hosting_login" col="md-6" />
        <x-form.input name="hosting_password" label="SENHA DA HOSPEDAGEM:" :value="$site->hosting_password" col="md-6" />
    </div>
</x-form.section>
