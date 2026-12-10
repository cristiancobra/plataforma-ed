    {{-- título e botões na mesma linha; no celular a fonte diminui (clamp) em vez de quebrar em linhas enormes --}}
    <div class="col" style="font-size: clamp(22px, 6vw, 32px); overflow-wrap: anywhere;">
        <span style="font-size: clamp(20px, 5.5vw, 30px); margin-top: -7px; display: inline-block;">
            @yield('image-top')
        </span>
        @yield('title')
    </div>
    <div class="col-auto gap-1 d-flex justify-content-end align-items-start" style="text-align: right">
        @yield('buttons')
    </div>
