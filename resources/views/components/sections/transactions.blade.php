<section class='container frame mt-5' id='transactions' style="border-color:{{ $transactionFrameColor }}">
    <div class="row">
        <div class='col-10 pt-4 pb-3'
            style='font-size: 24px;padding-left: 5px;font-weight:600;color:{{ $transactionFrameColor }}'>
            <i class="fa fa-receipt"></i>
            PAGAMENTOS
        </div>
        <div class='col-2 d-flex justify-content-end pt-4 pb-3 text-end'
            style='font-size: 16px;padding-left: 5px;font-weight:600;color:{{ $transactionFrameColor }}'>
            <button id='paymentButtonOnOff' class='form-button'
                style="
                    color: {{ $principalColor }};
                    background-color: {{ $oppositeColor }};
                    border-color: {{ $principalColor }};
                    "
                type='button' title='ADICIONAR PAGAMENTO'>
                <i class="fa fa-money-bill"></i>
            </button>
        </div>
    </div>

    @if ($transactions->isNotEmpty())

        <!--cabeçalho de faturas-->

        <div class="container" id="transactions-header">
            <div class="row">
                <div class="col-12 col-md-10">
                    <x-table.header :background-color="$principalColor" class="mt-3 mb-3" :columns="[
                        ['label' => '#', 'class' => 'col-1'],
                        ['label' => 'ORIGEM', 'class' => 'col-5', 'mobile' => 'title'],
                        ['label' => 'VENCIMENTO', 'class' => 'col-2'],
                        ['label' => 'VALOR', 'class' => 'col-2'],
                    ]" />
                </div>
            </div>
        </div>

        <!--linhas de  faturas-->
        <div class="container" id="transactions-lines">

            @foreach ($transactions as $transaction)
                <div class="row">
                    <div class='col-12 col-md-10'>
                        <div class='row row-link table2 position-relative'
                            data-href="{{ route('transaction.show', ['transaction' => $transaction]) }}"
                            style='color: {{ $principalColor }}; border-left-color: {{ $complementaryColor }};'>
                            <div class='cel col-1 justify-content-start' style="font-size: 26px;font-weight: 600">
                                {{ $counterInvoices }}
                                <i class="fas fa-coins"
                                    style='
                           display:block;
                           padding-left:10px;
                           width:25%;
                           font-size: 30px;
                           '>
                                </i>
                            </div>
                            <div class='cel col-5 justify-content-start'>
                                {{ $transaction->BankAccount->name }}
                            </div>
                            <div class='cel col-2 justify-content-center'>
                                {{ date('d/m/Y', strtotime($transaction->pay_day)) }}
                            </div>

                            <div class='cel col-2 justify-content-end'>
                                {{ formatCurrencyReal($transaction->value) }}
                            </div>

                        </div>
                    </div>
                    <div class='col-12 col-md-2 pt-2 pt-md-4 d-flex justify-content-center'>
                        @if ($transaction->balance == $transaction->totalPrice)
                            <a href='{{ route('task.create') }}'>
                                <button class='form-button'
                                    style="
                            color: {{ $principalColor }};
                            background-color: {{ $oppositeColor }};
                            border-color: {{ $principalColor }};
                            "
                                    type='' title='COBRAR'>
                                    <i class="fa fa-bell"></i>
                                </button>
                            </a>
                        @else
                            <a id='listPaymentsButtonOnOff_{{ $counterInvoices }}'>
                                <button class='form-button'
                                    style="
                            color: {{ $principalColor }};
                            background-color: {{ $oppositeColor }};
                            border-color: {{ $principalColor }};
                            "
                                    type='submit' title='VER PAGAMENTOS'>
                                    <i class="fa fa-list"></i>
                                </button>
                            </a>
                        @endif

                        @if ($transaction->balance == 0)
                            <p class="pt-2" id='{{ $counterInvoices }}'>
                                {{ faiconInvoiceStatus($transaction->status) }}
                            </p>
                        @else
                            <a id='transactionPaymentButtonOnOff_{{ $counterInvoices }}'>
                                <button class='form-button'
                                    style="
                            color: {{ $principalColor }};
                            background-color: {{ $oppositeColor }};
                            border-color: {{ $principalColor }};
                            "
                                    type='submit' title='ADICIONAR PAGAMENTO'>
                                    <i class="fa fa-money-bill"></i>
                                </button>
                            </a>
                        @endif
                    </div>
                </div>

                <!--fim de transações-->
            @endforeach

            <!--    SALDO  e TOTAL-->
            <div class='row mt-4 mb-4'>
                <div class='offset-8 col-2 d-flex justify-content-end'>
                    <div class='ellipse' style='color:{{ $oppositeColor }}'>
                        {{ formatCurrencyReal($transactionsTotal) }}
                    </div>
                </div>
                <div class='col-2 d-flex justify-content-end'>
                    <div class='ellipse' style='color:{{ $principalColor }}'>
                        {{ formatCurrencyReal($invoiceBalance) }}
                    </div>
                </div>
            </div>


            <!--mensagem sem transaçoes-->
        @else
            <div class='row mt-4 mb-4'>
                <div class='col d-flex justify-content-center'>
                    Nenhuma movimentação registrada para esta fatura
                </div>
            </div>

    @endif


    <!--  div oculta ADICIONAR TRANSACAO  -->

    <div class='container pt-5 pb-5' id='newPaymentRow' style='display: none;background-color: #f1f1f1'>
        <form id='addPayment' action='{{ route('transaction.store', ['typeTransactions' => $type]) }}' method='post'
            style='text-align: left'>
            @csrf
            <input type='hidden' name='invoice_id' value='{{ $invoice->id }}'>
            <div class="row mt-2">
                <div class='col-3' style='text-align:left'>
                    <label class='labels' for='user_id' style='text-align:left;color:{{ $principalColor }}'>
                        REGISTRADO POR
                    </label>
                    <br>
                    {{ createSelectUsers('select', $users) }}
                </div>
                <div class='col-3' style='text-align:left'>
                    <label class="labels" for="">
                        CONTA:
                    </label>
                    <br>
                    <select name="bank_account_id">
                        @foreach ($bankAccounts as $bankAccount)
                            <option class="fields" value="{{ $bankAccount->id }}">
                                {{ $bankAccount->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class='col-2' style='text-align:left'>
                    <label class="labels" for="">
                        DATA:
                    </label>
                    <br>
                    @if (!empty(app('request')->input('pay_day')))
                        <input type="date" name="pay_day" value="{{ app('request')->input('pay_day') }}">
                    @else
                        <input type="date" name="pay_day" value="{{ date('d-m-y') }}">
                    @endif
                    @if ($errors->has('pay_day'))
                        <span class="text-danger">{{ $errors->first('pay_day') }}</span>
                    @endif
                </div>
                <div class='col-2' style='text-align:left'>
                    <label class='labels' for='priority' style='text-align:left;color:{{ $principalColor }}'>
                        MEIO
                    </label>
                    <br>
                    {{ createSimpleSelect('payment_method', 'fields', returnPaymentMethods()) }}
                </div>
                <div class='col-1' style='text-align:left'>
                    <label class='labels' for='status' style='text-align:left;color:{{ $principalColor }}'>
                        VALOR
                    </label>
                    <br>
                    @if ($errors->has('value'))
                        <span class="text-danger">{{ $errors->first('value') }}</span>
                    @endif

                    @if ($invoice->type == 'receita')
                        <input type="text" name="value" style="text-align: right" size='12'
                            class='prices' onkeyup="formatCurrencyRealAll('input.prices')"
                            value="{{ formatCurrencyReal($invoice->totalPrice) }}">
                    @elseif($invoice->type == 'despesa')
                        <input type="text" name="value" style="text-align: right" size='12'
                            class='prices' onkeyup="formatCurrencyRealAll('input.prices')"
                            value="{{ formatCurrencyReal($invoice->totalPrice * -1) }}">
                    @endif

                </div>
            </div>
            <div class="row pt-4">
                <div class='col-5' style='text-align:left'>
                    <label class='labels' for='description' style='text-align:left;color:{{ $principalColor }}'>
                        OBSERVAÇÕES
                    </label>
                    @if ($errors->has('observations'))
                        <span class="text-danger">{{ $errors->first('observations') }}</span>
                    @endif
                </div>
            </div>
            <div class="row pt-1">
                <div class='col' style='text-align:left'>
                    <textarea id="" name="observations" rows="6" cols="90">
{{ old('observations') }}
                </textarea>
                    <!------------------------------------------- SCRIPT CKEDITOR---------------------- -->
                    <script>
                        Jodit.make('textarea[name=\"observations\"]', { language: 'pt_BR' });
                    </script>
                </div>
            </div>
            <div class="row pt-4">
                <div class='col d-flex justify-content-end'>
                    {{ createButtonSave() }}
                </div>
            </div>
        </form>
    </div>
    <!--  FIM div oculta ADICIONAR transação  -->

    <!--pagamentos desta fatura que estão na lixeira-->
    @if ($deletedTransactions->isNotEmpty())
        <div class="container" id="deleted-transactions">
            <div class="row">
                <div class="col-12 col-md-10">
                    <x-table.header :background-color="$oppositeColor" class="mt-5 mb-3" :columns="[
                        ['label' => 'DATA', 'class' => 'col-2'],
                        ['label' => 'CONTA BANCÁRIA', 'class' => 'col-4', 'mobile' => 'title'],
                        ['label' => 'REGISTRADO POR', 'class' => 'col-4'],
                        ['label' => 'VALOR', 'class' => 'col-2'],
                    ]" />
                </div>
                <div class="col-md-2 d-none d-md-flex align-items-end justify-content-center mb-3 small fw-bold"
                    style="color: {{ $oppositeColor }}">
                    NA LIXEIRA
                </div>
            </div>

            @foreach ($deletedTransactions as $deletedTransaction)
                <div class="row">
                    <div class="col-12 col-md-10">
                        <div class="row row-link table2 position-relative"
                            data-href="{{ route('transaction.show', ['transaction' => $deletedTransaction]) }}"
                            style="color: {{ $principalColor }}; border-left-color: {{ $oppositeColor }};">
                            <div class="cel col-2">
                                {{ dateBr($deletedTransaction->pay_day) }}
                            </div>
                            <div class="cel col-4 justify-content-start">
                                {{ $deletedTransaction->bankAccount->name ?? 'conta excluída' }}
                            </div>
                            <div class="cel col-4 justify-content-start">
                                {{ $deletedTransaction->user->contact->name ?? '-' }}
                            </div>
                            <div class="cel col-2 justify-content-end">
                                {{ formatCurrencyReal($deletedTransaction->value) }}
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-2 pt-2 d-flex justify-content-center">
                        <x-buttons.trash :object="$deletedTransaction" model="transaction" />
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</section>


<script>
    document.getElementById('paymentButtonOnOff').addEventListener('click', function() {
        const newPaymentRow = document.getElementById('newPaymentRow');
        console.log(newPaymentRow);
        if (newPaymentRow.style.display === 'none' || newPaymentRow.style.display === '') {
            newPaymentRow.style.display = 'block';
        } else {
            newPaymentRow.style.display = 'none';
        }
    });
</script>
