{{--
    Campos da loja, compartilhados entre criar e editar.
    Variáveis: $shop (nova ou existente), $logos, $banners, $status.
--}}
<x-form.section title="IDENTIFICAÇÃO" icon="fas fa-window-maximize">
    <div class="row">
        <x-form.input name="name" label="NOME DA LOJA:" :value="$shop->name" col="md-8"
            hint="Será exibido na barra superior da janela do navegador." />
        <x-form.select name="status" label="SITUAÇÃO:" :options="$status" :selected="$shop->status" :placeholder="false"
            col="md-4" />
    </div>
</x-form.section>

<x-form.section title="APARÊNCIA" icon="fas fa-image">
    <div class="row">
        <x-form.select name="logo_id" label="LOGOTIPO:" :options="$logos" :selected="$shop->logo_id" placeholder="não"
            col="md-6" />
        <x-form.select name="banner_id" label="BANNER (imagem de topo):" :options="$banners"
            :selected="$shop->banner_id" placeholder="não" col="md-6" />
    </div>
    @if ($shop->exists)
        <div class="row">
            <x-form.select name="navbar" label="MENU:" :options="['1' => 'sim', '0' => 'não']"
                :selected="$shop->navbar ? '1' : '0'" :placeholder="false" col="md-6" />
        </div>
    @endif
    <div class="row">
        <x-form.input name="headline" label="SLOGAN:" :value="$shop->exists ? $shop->headline : 'Slogan da minha empresa'"
            col="md-12" />
    </div>
</x-form.section>
