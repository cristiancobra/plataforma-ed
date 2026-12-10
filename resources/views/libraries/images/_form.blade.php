{{--
    Campos da imagem, compartilhados entre criar e editar.
    Variáveis: $image (nova ou existente), $types, $status e, no editar, $users
--}}
@php
    $placeholder = 'data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHZlcnNpb249IjEuMSIgeG1sbnM6eGxpbms9Imh0dHA6Ly93d3cudzMub3JnLzE5OTkveGxpbmsiIHhtbG5zOnN2Z2pzPSJodHRwOi8vc3ZnanMuY29tL3N2Z2pzIiB3aWR0aD0iNTEyIiBoZWlnaHQ9IjUxMiIgeD0iMCIgeT0iMCIgdmlld0JveD0iMCAwIDI0IDI0IiBzdHlsZT0iZW5hYmxlLWJhY2tncm91bmQ6bmV3IDAgMCA1MTIgNTEyIiB4bWw6c3BhY2U9InByZXNlcnZlIiBjbGFzcz0iIj48Zz48ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciPjxnPjxwYXRoIGQ9Im02LjI1IDE5LjVjLTEuNjAxIDAtMy4wMjUtMS4wMjUtMy41NDItMi41NTFsLS4wMzUtLjExNWMtLjEyMi0uNDA0LS4xNzMtLjc0NC0uMTczLTEuMDg0di02LjgxOGwtMi40MjYgOC4wOThjLS4zMTIgMS4xOTEuMzk5IDIuNDI2IDEuNTkyIDIuNzU1bDE1LjQ2MyA0LjE0MWMuMTkzLjA1LjM4Ni4wNzQuNTc2LjA3NC45OTYgMCAxLjkwNi0uNjYxIDIuMTYxLTEuNjM1bC45MDEtMi44NjV6IiBmaWxsPSIjODc0OTgzIiBkYXRhLW9yaWdpbmFsPSIjMDAwMDAwIiBzdHlsZT0iIiBjbGFzcz0iIj48L3BhdGg+PC9nPjxwYXRoIGQ9Im05IDljMS4xMDMgMCAyLS44OTcgMi0ycy0uODk3LTItMi0yLTIgLjg5Ny0yIDIgLjg5NyAyIDIgMnoiIGZpbGw9IiM4NzQ5ODMiIGRhdGEtb3JpZ2luYWw9IiMwMDAwMDAiIHN0eWxlPSIiIGNsYXNzPSIiPjwvcGF0aD48L2c+PHBhdGggeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIiBkPSJtMjEuNSAyaC0xNWMtMS4zNzggMC0yLjUgMS4xMjItMi41IDIuNXYxMWMwIDEuMzc4IDEuMTIyIDIuNSAyLjUgMi41aDE1YzEuMzc4IDAgMi41LTEuMTIyIDIuNS0yLjV2LTExYzAtMS4zNzgtMS4xMjItMi41LTIuNS0yLjV6bS0xNSAyaDE1Yy4yNzYgMCAuNS4yMjQuNS41djcuMDk5bC0zLjE1OS0zLjY4NmMtLjMzNS0uMzkzLS44Mi0uNjAzLTEuMzQxLS42MTUtLjUxOC4wMDMtMS4wMDQuMjMzLTEuMzM2LjYzMWwtMy43MTQgNC40NTgtMS4yMS0xLjIwN2MtLjY4NC0uNjg0LTEuNzk3LS42ODQtMi40OCAwbC0yLjc2IDIuNzU5di05LjQzOWMwLS4yNzYuMjI0LS41LjUtLjV6IiBmaWxsPSIjODc0OTgzIiBkYXRhLW9yaWdpbmFsPSIjMDAwMDAwIiBzdHlsZT0iIiBjbGFzcz0iIj48L3BhdGg+PC9nPjwvc3ZnPg==';
    $original = $image->exists ? asset($image->path) : $placeholder;
@endphp

<x-form.section title="IMAGEM" icon="fas fa-image">
    <div class="row">
        <div class="col-12 col-md-6 mb-3">
            <x-form.label for="image">IMAGEM:</x-form.label>
            <div class="mb-2">
                <img id="preview" src="{{ $original }}" alt="Pré-visualização da imagem" class="img-thumbnail"
                    style="max-width: 100%;">
            </div>
            <input type="file" name="image" id="image" class="form-control @error('image') is-invalid @enderror"
                accept="image/*" onchange="previewImage(event)">
            @error('image')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>
    </div>
</x-form.section>

<x-form.section title="DADOS" icon="fas fa-info-circle">
    <div class="row">
        <x-form.input name="name" label="NOME:" :value="$image->name" col="md-6" />
        @if ($image->exists)
            <x-form.select name="user_id" label="RESPONSÁVEL:" :options="$users" labelField="contact.name"
                :selected="$image->user_id" :placeholder="false" col="md-6" />
        @endif
    </div>
    <div class="row">
        <x-form.textarea name="alt" label="TEXTO ALTERNATIVO:" :value="$image->alt" rows="4" col="md-12" />
    </div>
    <div class="row">
        <x-form.select name="type" label="TIPO:" :options="$types" :selected="$image->type" :placeholder="false" col="md-6" />
        <x-form.select name="status" label="SITUAÇÃO:" :options="$status" :selected="$image->status" :placeholder="false" col="md-6" />
    </div>
</x-form.section>

@push('scripts')
    <script>
        function previewImage(event) {
            const file = event.target.files[0];
            const output = document.getElementById('preview');
            if (file) {
                const reader = new FileReader();
                reader.onload = function() {
                    output.src = reader.result;
                };
                reader.readAsDataURL(file);
            } else {
                output.src = @json($original);
            }
        }
    </script>
@endpush
