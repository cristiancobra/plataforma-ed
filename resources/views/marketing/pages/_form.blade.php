{{--
    Campos da página (landing page), compartilhados entre criar e editar.
    Variáveis: $page (nova ou existente), $logos, $banners, $marketingImages, $status, $formFields,
    $valueOffer, $about, $strengths e, no editar, $products.
--}}
@php
    $yesNo = [1 => 'sim', 0 => 'não'];
    $account = auth()->user()->account;
    $color = fn ($field) => $page->exists ? $page->$field : optional($account)->$field;
    $preview = fn ($text) => \Illuminate\Support\Str::limit(strip_tags((string) $text), 220);
    $strengthsList = collect($strengths ?? []);
    $productsList = collect($products ?? []);
@endphp

<x-form.section title="IDENTIFICAÇÃO" icon="fas fa-window-maximize">
    <div class="row">
        <x-form.input name="name" label="TÍTULO DA PÁGINA:" :value="$page->name" col="md-6"
            hint="Será exibido na barra superior da janela do navegador." />
        <x-form.input name="url" label="DOMÍNIO (URL):" :value="$page->url" col="md-3" />
        <x-form.input name="slug" label="LINK (slug):" :value="$page->slug" col="md-3"
            hint="Sem espaços e maiúsculas. Aparece na URL da página depois do domínio." />
    </div>
    <div class="row">
        <x-form.select name="status" label="SITUAÇÃO:" :options="$status" :selected="$page->status" :placeholder="false" col="md-3" />
    </div>
</x-form.section>

<x-form.section title="CORES" icon="fas fa-palette">
    <div class="row">
        <x-form.input name="principal_color" label="COR PRINCIPAL:" :value="$color('principal_color')" col="md-4" />
        <x-form.input name="complementary_color" label="COR SECUNDÁRIA:" :value="$color('complementary_color')" col="md-4" />
        <x-form.input name="opposite_color" label="COR OPOSTA:" :value="$color('opposite_color')" col="md-4" />
    </div>
</x-form.section>

<x-form.section title="TOPO DA PÁGINA" icon="fas fa-image">
    <div class="row">
        <x-form.select name="navbar" label="MENU:" :options="$yesNo" :selected="(int) $page->navbar" :placeholder="false" col="md-3" />
        <x-form.select name="logo_id" label="LOGOTIPO:" :options="$logos" :selected="$page->logo_id" placeholder="não" col="md-4" />
        <x-form.select name="banner_image_id" label="IMAGEM PRINCIPAL:" :options="$banners" :selected="$page->banner_image_id"
            placeholder="não" col="md-5" />
    </div>
    <x-form.textarea name="headline" label="SLOGAN:" :value="$page->headline" rows="3" />
</x-form.section>

<x-form.section title="PROPOSTA DE VALOR" icon="fas fa-bullseye" hint="Qual a dor que seu produto resolve.">
    @if (!$valueOffer)
        <input type="hidden" name="text_value_offer" value="0">
        <p class="text-muted mb-1">Não possui texto.</p>
        <x-form.add-link route="text.create" :params="['type' => 'proposta de valor']" label="Criar uma proposta de valor" />
    @else
        <div class="row">
            <x-form.select name="text_value_offer" label="EXIBIR NA PÁGINA:" :options="$yesNo"
                :selected="(int) $page->text_value_offer" :placeholder="false" col="md-3" />
        </div>
        <p class="text-muted">{{ $preview($valueOffer->text) }}</p>
    @endif
</x-form.section>

<x-form.section title="APRESENTAÇÃO DA EMPRESA" icon="fas fa-building">
    @if (!$about)
        <input type="hidden" name="company_about" value="0">
        <p class="text-muted mb-1">Não possui texto.</p>
        <x-form.add-link route="text.create" :params="['type' => 'apresentação da empresa']" label="Criar um texto de apresentação" />
    @elseif ($about->status != 'aprovado' && $about->status != 'indisponível')
        <input type="hidden" name="company_about" value="0">
        <p class="text-muted mb-1">O texto precisa de revisão: {{ $preview($about->text) }}</p>
        <x-form.add-link route="text.edit" :params="['text' => $about]" label="Editar o texto" />
    @else
        <div class="row">
            <x-form.select name="company_about" label="EXIBIR NA PÁGINA:" :options="$yesNo"
                :selected="(int) $page->company_about" :placeholder="false" col="md-3" />
            <x-form.select name="about_image_id" label="IMAGEM:" :options="$marketingImages"
                :selected="$page->about_image_id" placeholder="não" col="md-5" />
        </div>
        <p class="text-muted">{{ $preview($about->text) }}</p>
    @endif
</x-form.section>

<x-form.section title="PONTOS FORTES" icon="fas fa-star">
    @if ($strengthsList->isEmpty())
        <input type="hidden" name="company_strengths" value="0">
        <p class="text-muted mb-1">Não possui texto.</p>
    @else
        <div class="row">
            <x-form.select name="company_strengths" label="EXIBIR NA PÁGINA:" :options="$yesNo"
                :selected="(int) $page->company_strengths" :placeholder="false" col="md-3" />
        </div>
        <ul class="text-muted">
            @foreach ($strengthsList as $strength)
                <li>{{ $preview($strength->text) }}</li>
            @endforeach
        </ul>
    @endif
    <x-form.add-link route="text.create" :params="['type' => 'força']" label="Criar um ponto forte da empresa" />
</x-form.section>

@if ($page->exists)
    <x-form.section title="LOJA" icon="fas fa-store" hint="Exibir produtos.">
        @if ($productsList->isEmpty())
            <input type="hidden" name="shop" value="0">
            <p class="text-muted mb-1">Não possui produtos.</p>
            <x-form.add-link route="product.create" label="Criar produto" />
        @else
            <div class="row">
                <x-form.select name="shop" label="EXIBIR NA PÁGINA:" :options="$yesNo" :selected="(int) $page->shop"
                    :placeholder="false" col="md-3" />
            </div>
            <p class="text-muted">{{ $productsList->pluck('name')->implode(', ') }}</p>
        @endif
    </x-form.section>
@endif

<x-form.section title="FORMULÁRIO DE CAPTAÇÃO" icon="fas fa-address-card">
    <div class="row">
        <x-form.select name="form" label="EXIBIR FORMULÁRIO:" :options="$yesNo" :selected="(int) $page->form"
            :placeholder="false" col="md-3" />
    </div>
    <div class="row">
        @foreach ($formFields as $formField)
            <div class="col-6 col-md-3">
                <x-form.checkbox :name="$formField['name']" :label="$formField['label']"
                    :checked="$page->exists && ($formField['value'] ?? 0) == 1" />
            </div>
        @endforeach
    </div>
</x-form.section>

<x-form.section title="AUTORIZAÇÕES" icon="fas fa-user-shield">
    <input type="hidden" name="authorization_data" value="1">
    <div class="form-check mb-2">
        <input class="form-check-input" type="checkbox" id="authorization_data_view" checked disabled>
        <label class="form-check-label" for="authorization_data_view">
            Armazenar <span class="text-muted small">(obrigatório pela Lei Geral de Proteção de Dados)</span>
        </label>
    </div>
    <x-form.checkbox name="authorization_contact" label="Contato" :checked="(bool) $page->authorization_contact" />
    <x-form.checkbox name="authorization_newsletter" label="Newsletter" :checked="(bool) $page->authorization_newsletter" />
</x-form.section>
