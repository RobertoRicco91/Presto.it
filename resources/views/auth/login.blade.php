<x-layout>
    <div class="container d-flex align-items-center justify-content-center" style="min-height: 80vh;">
        <div class="row w-100">
            <div class="col-12 col-md-6 mx-auto">

                @if (session('message'))
                    <div class="alert alert-success text-center">
                        {{ session('message') }}
                    </div>
                @endif

                <div class="card p-4 shadow">
                    <h2 class="text-center mb-4">Accedi al tuo account</h2>

                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        {{-- Email --}}
                        <div class="mb-3">
                            <label for="email" class="form-label text-black">Email</label>
                            <input name="email" type="email" class="form-control" id="email" value="{{ old('email') }}" required autofocus>
                            @error('email')
                                <span class="text-danger small">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Password --}}
                        <div class="mb-3">
                            <label for="password" class="form-label text-black">Password</label>
                            <input name="password" type="password" class="form-control" id="password" required>
                            @error('password')
                                <span class="text-danger small">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Ricordami --}}
                        <div class="form-check mb-4">
                            <input type="checkbox" class="form-check-input" name="remember" id="remember">
                            <label class="form-check-label" for="remember">Ricordami</label>
                        </div>

                        {{-- Pulsante login --}}
                        <div class="text-center">
                            <button type="submit" class="btn btn-success px-4">Accedi</button>
                        </div>

                        {{-- Link a registrazione --}}
                        <div class="text-center mt-3">
                            <a href="{{ route('register') }}">Non hai un account? Registrati</a>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
</x-layout>