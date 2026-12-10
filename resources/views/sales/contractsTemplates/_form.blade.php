{{--
    Campos do modelo de contrato, compartilhados entre criar e editar.
    Variáveis: $contractTemplate (novo ou existente).
--}}
<x-form.section title="IDENTIFICAÇÃO" icon="fas fa-file-signature">
    <div class="row">
        <x-form.input name="name" label="NOME DO MODELO:" :value="$contractTemplate->name" col="md-12" />
    </div>
</x-form.section>

<x-form.section title="TEXTO DO CONTRATO" icon="fas fa-align-left">
    @unless ($contractTemplate->exists)
        <p>O início de todos os contratos (itens de 1 a 3) é igual, conforme modelo abaixo.</p>
        <div class="border rounded p-3 mb-3" style="border-color: var(--principal-color, #874983) !important;">
            <h2 class="text-black fw-semibold text-center fs-4">NOME DO CONTRATO</h2>
            <h3 class="text-black fw-semibold fs-5 mt-4">Objeto do contrato</h3>
            <p class="text-black">1. É objeto deste contrato o/a &lt;&lt; NOME DO CONTRATO&gt;&gt; nos termos aqui descritos.</p>
            <h3 class="text-black fw-semibold fs-5 mt-4">Identificação das partes</h3>
            <p class="text-black">
                2. São partes deste contrato a empresa contratada
                <span class="labels">[NOME DA ORGANIZAÇÃO]</span>
                inscrita no CNPJ sob o nº <span class="labels">[CNPJ]</span>.
                Localizada na <span class="labels">[RUA]</span>, em <span class="labels">[CIDADE]</span>,
                – <span class="labels">[ESTADO]</span>, CEP <span class="labels">[CEP]</span>,
                representada por <span class="labels">[NOME DO RESPONSÁVEL]</span>,
                inscrito no CPF sob o nº <span class="labels">[CPF]</span>,
                residente em <span class="labels">[RUA]</span>, em <span class="labels">[CIDADE]</span>,
                / <span class="labels">[ESTADO]</span>, CEP: <span class="labels">[CEP]</span> e;
            </p>
            <p class="text-black">
                a empresa contratante
                <span class="labels">[NOME DA ORGANIZAÇÃO]</span>
                inscrita no CNPJ sob o nº <span class="labels">[CNPJ]</span>.
                Localizada na <span class="labels">[RUA]</span>, em <span class="labels">[CIDADE]</span>,
                – <span class="labels">[ESTADO]</span>, CEP <span class="labels">[CEP]</span>,
                representada por <span class="labels">[NOME DO RESPONSÁVEL]</span>,
                inscrito no CPF sob o nº <span class="labels">[CPF]</span>,
                residente em <span class="labels">[RUA]</span>, em <span class="labels">[CIDADE]</span>,
                / <span class="labels">[ESTADO]</span>, CEP: <span class="labels">[CEP]</span> e;
            </p>
            <h3 class="text-black fw-semibold fs-5 mt-4">Serviços/produtos contratados</h3>
            <p class="text-black">3. Os produtos/serviços contratados e suas especificidades são:</p>
            <p class="text-black mb-0"><span class="labels">[LISTA DE ITENS DA FATURA]</span>.</p>
        </div>
        <p>Inicie a numeração do contrato pelo número 4.</p>
    @endunless
    <x-form.textarea name="text" :value="$contractTemplate->text" rows="20" editor />
</x-form.section>
