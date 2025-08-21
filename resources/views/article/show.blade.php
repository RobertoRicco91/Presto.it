<x-layout>
    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-12 text-center">
                <h1 class="mb-5 titleHero">Dettaglio dell'articolo: {{ $article->title }}</h1>
            </div>

            <div class="col-12 col-md-6 mx-auto">
                @if ($article->images->count() > 0)
                    <div id="carouselExampleIndicators" class="carousel slide" data-bs-ride="carousel"
                        data-bs-interval="3000">
                        <div class="carousel-indicators">
                            @foreach ($article->images as $index => $image)
                                <button type="button" data-bs-target="#carouselExampleIndicators"
                                    data-bs-slide-to="{{ $index }}" class="{{ $index == 0 ? 'active' : '' }}"
                                    aria-current="{{ $index == 0 ? 'true' : 'false' }}"
                                    aria-label="Slide {{ $index + 1 }}"></button>
                            @endforeach
                        </div>
                        <div class="carousel-inner">
                            @foreach ($article->images as $key => $image)
                                <div class="carousel-item {{ $loop->first ? 'active' : '' }}">
                                    <img src="{{ $image->getUrl(500, 500) }}" class="d-block mx-auto img-fluid rounded"
                                        alt="Immagine {{ $key + 1 }} dell'articolo {{ $article->title }}">
                                </div>
                            @endforeach
                        </div>
                        @if ($article->images->count() > 1)
                            <button class="carousel-control-prev" type="button"
                                data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
                                <span><i class="bi bi-arrow-left-circle"></i></span>
                                <span class="visually-hidden">Precedente</span>
                            </button>
                            <button class="carousel-control-next" type="button"
                                data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
                                <span><i class="bi bi-arrow-right-circle"></i></span>
                                <span class="visually-hidden">Successivo</span>
                            </button>
                        @endif
                    </div>
                @else
                    <img src="/media/img1.png" alt="Nessuna foto inserita dall'utente" class="img-fluid rounded">
                @endif
            </div>

            <div class="col-12 mt-5 text-center">
                <h4 class=" mt-3 text-secondaryC text-center mb-5">{{ $article->title }}</h4>
                <p><strong>Descrizione:</strong> {{ $article->body }}</p>
                <p><strong>Categoria :</strong>
                    <a class="text-decoration-none text-accentC"
                        href="{{ route('byCategory', ['category' => $article->category]) }}">
                        {{ $article->category->name }}
                    </a>
                </p>
                <p><strong> Prezzo: </strong> € {{ $article->prize }}</p>
            </div>
        </div>
    </div>
</x-layout>
