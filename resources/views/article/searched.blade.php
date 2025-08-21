<x-layout>
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12 text-center">
                <h1 class="titleHero mb-5">
                    Risultati della ricerca per: <span>{{ $query }}</span>
                </h1>
            </div>
            <div class="row justify-content-center">
                @forelse ($articles as $article)
                <div class=" col-12 col-sm-6 col-md-4 col-lg-3 mb-4 d-flex justify-content-center">
                    <x-card :article="$article" />
                </div>
                @empty
                    <div class="col-12 text-center">
                        <h3>Non sono presenti articoli</h3>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
    <div class="d-flex justify-content-center mt-4">
        <div>
            {{ $articles->links() }}
        </div>
    </div>
</x-layout>
