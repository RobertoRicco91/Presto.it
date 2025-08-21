<nav class="navbar navbar-expand-lg bg-darkC text-light sticky-top">
    <div class="container-fluid">
        <button id="button_event" class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarTogglerDemo03"
            aria-controls="navbarTogglerDemo03" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon" id="setting"></span>
            <i class="bi bi-x-lg fs-3 d-none" id="close"></i>
        </button>
        <img src="/media/img2-removebg.png" class="img-fluid logoSize" alt="logo_img">
        <div class="collapse navbar-collapse " id="navbarTogglerDemo03">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link text-whiteC " aria-current="page" href="{{ route('homepage') }}">Home</a>
                </li>
                @guest
                    <li class="nav-item">
                        <a class="nav-link" aria-current="page" href="{{ route('article.index') }}">{{__('ui.Articles')}}</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('register') }}">Registrati</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                            aria-expanded="false">
                            Categorie
                        </a>
                        <ul class="dropdown-menu overflow-scroll" style="max-height:80vh;">

                            @foreach ($categories as $category)
                                <li class="">
                                    <a class="dropdown-item" href="{{ route('byCategory', ['category' => $category]) }}">
                                        {{ $category->name }}
                                    </a>
                                </li>
                                @if (!$loop->last)
                                    <hr class="dropdown-divider">
                                @endif
                            @endforeach
                        </ul>
                    </li>
                @endguest
                @auth
                    <li class="nav-item">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                            aria-expanded="false">
                            {{__('ui.Hello')}}, {{ Auth::user()->name }} !
                        </a>
                        <ul class="dropdown-menu">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item logout-hover-anim w-100 text-start fw-semibold">
                                    🔒 Logout
                                </button>
                            </form>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            @if (Auth::user()->is_revisor)
                                <li><a href="{{ route('revisor.index') }}" class="position-relative btn-inserisci-anim text-decoration-none mb-1 ">
                                        Mod Dashboard
                                        <span class="notificaRev fw-semibold">{{ \App\Models\Article::toBeRevisedCount() }}</span>
                                    </a>
                                </li>
                                <li><a href="{{ route('revisor.rejectIndex') }}" class="position-relative btn-inserisci-anim text-decoration-none">
                                        Cestino
                                        <span class="notificaRev fw-semibold">{{ \App\Models\Article::toBeRevisedCountTwo() }}</span>
                                    </a>
                                </li>
                            @endif
                        </ul>
                    <li class="nav-item dropdown">
                        <a class="nav-link" aria-current="page" href="{{ route('article.index') }}">{{__('ui.Articles')}}</a>
                    </li>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                            aria-expanded="false">
                            Categorie
                        </a>
                        <ul class="dropdown-menu overflow-scroll" style="max-height:80vh;">

                            @foreach ($categories as $category)
                                <li>
                                    <a class="dropdown-item categoryList" href="{{ route('byCategory', ['category' => $category]) }}">
                                        {{ $category->name }}
                                    </a>
                                </li>
                                @if (!$loop->last)
                                    <hr class="dropdown-divider">
                                @endif
                            @endforeach
                        </ul>
                    </li>
                    <li><a href="{{ route('article.create') }}" class="btn-inserisci-anim text-decoration-none">
                            ➕ Inserisci Articolo
                        </a></li>
                @endauth
            </ul>
            {{-- selezione lingua per schermi grandi --}}
            <div class="dropstart containerLang">
                 <i class="bi btnLangLg bi-globe dropdown mx-5 fs-6" data-bs-toggle="dropdown" aria-expanded="false"></i>
               <ul class="dropdown-menu text-center">
                   <li>Seleziona lingua:</li>
                   <li><x-_locale lang="it" /></li>
                   <li> <x-_locale lang="en" /></li>
                   <li><x-_locale lang="de" /></li>
               </ul>
            </div>
            {{-- ricerca articoli --}}
                 <form class="d-flex inputNavbar" role="search" method="GET" action="{{ route('article.search') }}">
                   <input class="form-control me-2" name="query" type="search" placeholder="Articoli con.."
                    aria-label="Search" />
                   <button class=" btnSearch" type="submit">Cerca</button>

                 </form>
        </div>
    </div>
</nav>
