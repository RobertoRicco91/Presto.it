<x-layout>
    <div class="container-fluid">
        <div class="row text-center my-5">
            <h1 class="titleHero mt-5 justify-content-center d-flex">Categoria: {{ $category->name }}</h1>
        </div>

        <div class="row justify-content-center">
            @forelse ($articles as $article)
                <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-4 d-flex justify-content-center">
                    <x-card :article="$article" />
                </div>
            @empty
                <div class="col-12 text-center">
                    <p>Non sono ancora stati inseriti articoli in questa categoria</p>
                </div>
            @endforelse
        </div>
    </div>
</x-layout>