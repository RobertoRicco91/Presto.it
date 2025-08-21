<x-layout>
    <div class="container-fluid text-center mt-5">
        <div class="row">
            <div class="col-12">
                <h1 class="display-1 titleHero">Crea un nuovo articolo</h1>
            </div>
        </div>
    </div>
    <livewire:create-article-form :categories="$categories"/>
</x-layout>
