<x-layout>
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 text-center my-5">
                <h1 class="titleHero">Dashboard Moderatore</h1>
                <h3 class="text-danger">Articoli Rifiutati</h3>
            </div>
        </div>
        @if (session()->has('message'))
        <div class="row justify-content-center text-center">
            <div class="col-md-5 alert alert-success">
                {{ session('message') }}
            </div>
        </div>
        @endif
        @foreach ($article_to_check as $article_to_check)
        <div class="row justify-content-center mb-5">
            <div class="col-12 col-md-10 shadow rounded p-4">
                <div class="text-start mb-4">
                    <h2 class="text-center mb-5 mt-3">{{ $article_to_check->title }}</h2>
                    <p><strong>Autore:</strong> {{ $article_to_check->user->name }}</p>
                    <p><strong>Prezzo:</strong> € {{ $article_to_check->prize }}</p>
                    <p><strong>Categoria:</strong> {{ $article_to_check->category->name }}</p>
                    <p><strong>Descrizione:</strong> {{ $article_to_check->body }}</p>
                </div>
                <div id="carouselRefused-{{ $article_to_check->id }}" class="carousel slide mb-4"
                    data-bs-ride="carousel">
                    <div class="carousel-inner rounded">
                        @if ($article_to_check->images->count())
                        @foreach ($article_to_check->images as $key => $image)
                        <div class="carousel-item  {{ $key === 0 ? 'active' : '' }}">
                            <div class="d-flex justify-content-center">
                                <img src="{{ $image->getUrl(500, 500) }}" class="d-block rounded"
                                    alt="Immagine {{ $key + 1 }}">
                            </div>
                        </div>
                        @endforeach
                        @else
                        @for ($i = 0; $i < 3; $i++)
                            <div class="carousel-item {{ $i === 0 ? 'active' : '' }}">
                            <div class="d-flex justify-content-center ">
                                <img src="/media/img1.png" class="d-block rounded" alt="Immagine segnaposto">
                            </div>
                    </div>
                    @endfor
                    @endif
                </div>
                <button class="carousel-control-prev" type="button"
                    data-bs-target="#carouselRefused-{{ $article_to_check->id }}" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon"></span>
                    <span class="visually-hidden">Precedente</span>
                </button>
                <button class="carousel-control-next" type="button"
                    data-bs-target="#carouselRefused-{{ $article_to_check->id }}" data-bs-slide="next">
                    <span class="carousel-control-next-icon"></span>
                    <span class="visually-hidden">Successiva</span>
                </button>
            </div>
            <div class="d-flex justify-content-center">
                <form action="{{ route('accept', ['article' => $article_to_check]) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btnSearch">✔️ Accetta</button>
                </form>
            </div>
        </div>
    </div>
    @endforeach
    @if (!$article_to_check)
    <div class="row justify-content-center">
        <div class="col-12 text-center">
            <h2 class="my-5">Nessun articolo da revisionare</h2>
            <div class="d-flex justify-content-center mt-5">
                <a href="{{ route('homepage') }}" class="btn btn-outline-dark mt-4 fs-4">🏠 Torna alla
                    homepage</a>
            </div>
        </div>
    </div>
    @endif
    </div>
</x-layout>