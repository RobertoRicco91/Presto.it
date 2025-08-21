<div class="container-fluid my-5">
    <div class="row justify-content-center">
        <div class="col-12 col-md-8 col-lg-6">
            @if ((session()->has('success')))
                <div class="alert alert-success text-center">
                    {{ session('success') }}
                </div>
            @endif

            <div class="card p-4 shadow-lg border-0 rounded-4">
                <form wire:submit.prevent="store" class="create-article">

                    {{-- Titolo --}}
                    <div class="mb-3">
                        <label for="title" class="form-label fw-semibold">Titolo</label>
                        <input type="text" id="title" wire:model="title" class="form-control rounded-3">
                        @error('title') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>

                    {{-- Descrizione --}}
                    <div class="mb-3">
                        <label for="body" class="form-label fw-semibold">Descrizione</label>
                        <textarea wire:model="body" id="body" class="form-control rounded-3" rows="10"></textarea>
                        @error('body') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>

                    {{-- Immagini --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Inserisci Immagine</label>
                        <input type="file" wire:model="temporary_images" multiple
                            class="form-control @error('temporary_images.*') is-invalid @enderror rounded-3">
                        @error('temporary_images.*') <span class="text-danger">{{ $message }}</span> @enderror
                        @error('temporary_images') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>

                    {{-- Preview immagini --}}
                    @if (!empty($images))
                        <div class="mb-4">
                            <p class="fw-semibold">Foto caricate:</p>
                            <div class="d-flex flex-wrap gap-3  border-accentC border-4 rounded shadow p-3 justify-content-center">
                                @foreach ($images as $key => $image)
                                    <div class="position-relative">
                                        <div class="img-preview rounded shadow"
                                            style="width: 100px; height: 100px; background-size: cover; background-position: center; background-image: url('{{ $image->temporaryUrl() }}');">
                                        </div>
                                        <button type="button" class="btn-close position-absolute top-0 end-0 bg-danger p-1 rounded-circle text-white"
                                            wire:click="removeImage({{ $key }})"
                                            style="transform: translate(30%, -30%);">
                                        </button>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- Prezzo --}}
                    <div class="mb-3">
                        <label for="prize" class="form-label fw-semibold">Prezzo</label>
                        <input type="number" wire:model="prize" id="prize" step="1.00" class="form-control rounded-3">
                        @error('prize') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>

                    {{-- Categoria --}}
                    <div class="mb-4">
                        <label for="category" class="form-label fw-semibold">Categoria</label>
                        <select wire:model="category" id="category" class="form-select rounded-3">
                            <option value="">Seleziona una categoria</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                        @error('category') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>

                    {{-- Submit --}}
                    <div class="text-center">
                        <button type="submit" class="btnCreate">
                            Crea
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>
