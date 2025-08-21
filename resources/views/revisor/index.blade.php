<x-layout>
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 text-center my-5">
                <h1 class="titleHero">Dashboard Moderatore</h1>
                <h3 class="text-danger">Articolo da revisionare</h3>
            </div>
        </div>
        @if (session()->has('message'))
        <div class="row justify-content-center text-center">
            <div class="col-md-5 alert alert-success mb-5">
                {{ session('message') }}
            </div>
        </div>
        @endif
        @if ($article_to_check)
        <div class="row justify-content-center">
            <div class="col-12 col-md-10 shadow rounded p-4 mb-5">
                <div class="text-start mb-4">
                    <h2 class="text-center mb-5 mt-3">{{ $article_to_check->title }}</h2>
                    <p class="mb-1"><strong>Autore:</strong> {{ $article_to_check->user->name }}</p>
                    <p class="mb-1"><strong>Prezzo:</strong> € {{ $article_to_check->prize }}</p>
                    <p class="mb-1"><strong>Categoria:</strong> {{ $article_to_check->category->name }}</p>
                    <p class="mb-3"><strong>Descrizione:</strong> {{ $article_to_check->body }}</p>
                </div>
                <!-- inizio carousel -->
                <div id="carouselRevision" class="carousel slide mb-4" data-bs-ride="carousel">
                    <div class="carousel-inner rounded">
                        @if ($article_to_check->images->count())
                            @foreach ($article_to_check->images as $key => $image)
                            <div class="carousel-item  {{ $key === 0 ? 'active' : '' }}">
                                <div class="row justify-content-between">
                                    <div class="col-12 col-md-5">
                                        <img src="{{ $image->getUrl(500, 500) }}" class="d-block rounded w-100"
                                            alt="Immagine {{ $key + 1 }}">
                                    </div>
                                    <div class="col-12 col-md-5">
                                        <div class="">
                                            <div class="card-body">
                                                <h5>
                                                    Labels
                                                </h5>
                                                @if ($image->labels)
                                                @foreach ($image->labels as $label)
                                                #{{ $label }},
                                                @endforeach
                                                @else
                                                <p>No labels</p>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-md-8">
                                            <div class="card-body">
                                                <h5>
                                                    Ratings
                                                </h5>
                                                <div class="row">
                                                    <div class="col-2">
                                                        <div class="text-center {{ $image->adult }}"></div>
                                                    </div>
                                                    <div class="col-10">
                                                        Adult
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-2">
                                                        <div class="text-center {{ $image->violence }}"></div>
                                                    </div>
                                                    <div class="col-10">
                                                        Violence
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-2">
                                                        <div class="text-center {{ $image->spoof }}"></div>
                                                    </div>
                                                    <div class="col-10">
                                                        Spoof
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-2">
                                                        <div class="text-center {{ $image->racy }}"></div>
                                                    </div>
                                                    <div class="col-10">
                                                        Racy
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-2">
                                                        <div class="text-center {{ $image->medical }}"></div>
                                                    </div>
                                                    <div class="col-10">
                                                        Medical
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                            @else
                            @for ($i = 0; $i < 3; $i++)
                                <div class="carousel-item {{ $i === 0 ? 'active' : '' }}">
                                    <div class="d-flex justify-content-center ">
                                        <img src="/media/img1.png" class="d-block rounded"
                                            alt="Immagine segnaposto">
                                    </div>
                                </div>
                            @endfor
                        @endif
                   </div>
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselRevision"
                data-bs-slide="prev">
                <span><i class="bi bi-arrow-left-circle"></i></span>
                <span class="visually-hidden">Precedente</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselRevision"
                data-bs-slide="next">
                <span><i class="bi bi-arrow-right-circle"></i></span>
                <span class="visually-hidden">Successiva</span>
            </button>
        </div>
        <div class="row">
            <div class="col-12">
                <div class="d-flex justify-content-center gap-4">
                    <form action="{{ route('accept', ['article' => $article_to_check]) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btnSearch">✔️ Accetta</button>
                    </form>
                    <form action="{{ route('reject', ['article' => $article_to_check]) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btnRemove">❌ Rifiuta</button>
                    </form>
                </div>
            </div>
        </div>
        @else
        <div class="row justify-content-center">
            <div class="col-12 text-center">
                <h1 class="my-5">Nessun articolo da revisionare</h1>
                <div class="mt-5">
                    <a id="revisorDark" href="{{ route('homepage') }}" class="btn btn-outline-dark mt-4 fs-4">🏠
                        Torna alla homepage</a>
                    </div>
                </div>
            </div>
            @endif
        </div>
</x-layout>
