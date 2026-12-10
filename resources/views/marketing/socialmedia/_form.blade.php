{{--
    Campos da rede social, compartilhados entre criar e editar.
    Variáveis: $socialmedia (novo ou existente), $types, $status
--}}
@php
    $analysisOptions = ['sim' => 'Sim', 'não' => 'Não', 'parcialmente' => 'Parcialmente'];
    $analysis = [
        'business' => 'Possui conta Business',
        'linked_instagram' => 'Conta Business vinculada com Instagram',
        'linked_facebook' => 'Conta Business vinculada com Facebook',
        'same_site_name' => 'Conta possui mesmo nome do site',
        'about' => 'Apresentação da página (Biografia)',
        'feed_content' => 'Publica conteúdos feed',
        'harmonic_feed' => 'Feed organizado',
        'SEO_descriptions' => 'Publicações usam SEO',
        'feed_images' => 'Imagens têm tamanho correto',
        'stories' => 'Publica Stories',
        'interaction' => 'Ferramentas de interação',
        'igtv' => 'Publica IGTV',
        'reels' => 'Publica Reels',
        'employee_profiles' => 'Possui funcionários linkados ao perfil da empresa',
        'employee_profiles_cv' => 'Perfil dos funcionários está adequado ao cargo da empresa',
        'offers_job' => 'Anuncia vagas de emprego',
        'pin_content' => 'Possui pasta com ideias',
        'linktree' => 'Possui linktree',
        'image_banner' => 'Capa personalizada',
        'organized_playlists' => 'Playlists organizadas por SEO',
        'liked_virtualstore' => 'Possui link para loja virtual externa',
        'video_banner' => 'Vídeos possuem capa personalizada',
        'legend' => 'Vídeos possuem legendas em português',
        'feed_member' => 'Produz conteúdo exclusivo para membros',
        'follow_channel' => 'Segue outros canais que tenham a ver com o seu nicho',
    ];
    $ages = ['13_17' => '13-17 anos', '18_24' => '18-24 anos', '25_34' => '25-34 anos', '35_44' => '35-44 anos',
        '45_54' => '45-54 anos', '55_65' => '55-64 anos', '65' => 'mais de 65 anos'];
@endphp

<input type="hidden" name="company_id" value="{{ old('company_id', $socialmedia->company_id ?? app('request')->input('company_id')) }}">

<x-form.section title="IDENTIFICAÇÃO" icon="fas fa-share-alt">
    <div class="row">
        <x-form.select name="type" label="TIPO:" :options="$types" :selected="$socialmedia->type" placeholder="Selecione..." col="md-4" />
        <x-form.select name="socialmedia_name" label="NOME DA REDE SOCIAL:" :options="returnSocialmediaType()"
            :selected="$socialmedia->socialmedia_name" placeholder="Selecione..." col="md-4" />
        <x-form.select name="status" label="STATUS:" :options="$status" :selected="$socialmedia->status"
            placeholder="Selecione..." col="md-4" />
    </div>
    <div class="row">
        <x-form.input name="name" label="NOME DA PÁGINA:" :value="$socialmedia->name" col="md-6" />
        <x-form.input name="URL_name" label="ENDEREÇO DA PÁGINA:" :value="$socialmedia->URL_name" col="md-6" />
    </div>
    <div class="row">
        <x-form.input name="URL_studio" label="ENDEREÇO DO STUDIO DE CRIAÇÃO:" :value="$socialmedia->URL_studio" col="md-6" />
        <x-form.input name="socialmedia_phone" label="CELULAR DA REDE SOCIAL:" :value="$socialmedia->socialmedia_phone" col="md-3" />
        <x-form.input type="email" name="socialmedia_email" label="EMAIL DA REDE SOCIAL:" :value="$socialmedia->socialmedia_email" col="md-3" />
    </div>
</x-form.section>

<x-form.section title="ANÁLISE DA PÁGINA" icon="fas fa-clipboard-check">
    <div class="row">
        @foreach ($analysis as $field => $question)
            <x-form.select :name="$field" :label="mb_strtoupper($question) . ':'" :options="$analysisOptions"
                :selected="$socialmedia->$field" placeholder="Selecione" col="md-4" />
        @endforeach
    </div>
</x-form.section>

<x-form.section title="AUDIÊNCIA" icon="fas fa-users">
    <div class="row">
        <x-form.input type="number" name="followers" label="POSSUI QUANTOS SEGUIDORES:" :value="$socialmedia->followers" col="md-4" />
        <x-form.input type="number" name="value_ads" label="INVESTIMENTO EM ADS (R$):" :value="$socialmedia->value_ads ?? '0.00'"
            step="0.01" min="0" max="999999.99" placeholder="0,00" col="md-4" />
    </div>
    <div class="row">
        @foreach ($ages as $key => $age)
            <x-form.input type="number" :name="'male_' . $key" :label="'HOMENS ' . mb_strtoupper($age) . ':'"
                :value="$socialmedia->{'male_' . $key}" col="md-3" />
        @endforeach
    </div>
    <div class="row">
        @foreach ($ages as $key => $age)
            <x-form.input type="number" :name="'female_' . $key" :label="'MULHERES ' . mb_strtoupper($age) . ':'"
                :value="$socialmedia->{'female_' . $key}" col="md-3" />
        @endforeach
    </div>
    @foreach ([1, 2, 3] as $n)
        <div class="row">
            <x-form.input :name="'city_followers_' . $n" label="QUAL CIDADE VOCÊ POSSUI MAIS SEGUIDORES:"
                :value="$socialmedia->{'city_followers_' . $n}" col="md-8" />
            <x-form.input type="number" :name="'number_city_followers_' . $n" label="SEGUIDORES:"
                :value="$socialmedia->{'number_city_followers_' . $n}" col="md-4" />
        </div>
    @endforeach
</x-form.section>

<x-form.section title="PALAVRAS-CHAVE E OBSERVAÇÕES" icon="fas fa-tags">
    <div class="row">
        @foreach ([1, 2, 3, 4, 5] as $n)
            <x-form.input :name="'keyword_' . $n" label="PALAVRA-CHAVE:" :value="$socialmedia->{'keyword_' . $n}" col="md-4" />
        @endforeach
    </div>
    <x-form.textarea name="observation" label="OBSERVAÇÕES:" :value="$socialmedia->observation" rows="8" editor />
</x-form.section>
