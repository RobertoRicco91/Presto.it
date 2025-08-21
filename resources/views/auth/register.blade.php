<x-layout>
    <div class="container d-flex align-items-center justify-content-center py-5" style="min-height: 80vh; padding-top: 100px;">
        <div class="row w-100">
            <div class="col-12 col-md-6 mx-auto">

                @if (session('message'))
                    <div class="alert alert-success text-center">
                        {{ session('message') }}
                    </div>
                @endif

                <div class="card p-4 shadow">
                    <h2 class="text-center mb-4">Crea un account</h2>

                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        {{-- Nome --}}
                        <div class="mb-3">
                            <label for="name" class="form-label text-black">Nome</label>
                            <input name="name" type="text" class="form-control" id="name" value="{{ old('name') }}" required autofocus>
                            @error('name')
                                <span class="text-danger small">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Email --}}
                        <div class="mb-3">
                            <label for="email" class="form-label text-black">Email</label>
                            <input name="email" type="email" class="form-control" id="email" value="{{ old('email') }}" required>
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

                        {{-- Conferma Password --}}
                        <div class="mb-4">
                            <label for="password_confirmation" class="form-label text-black">Conferma Password</label>
                            <input name="password_confirmation" type="password" class="form-control" id="password_confirmation" required>
                        </div>

                        {{-- Submit --}}
                        <div class="text-center">
                            <button type="submit" class="btn btn-success px-4">Registrati</button>
                        </div>

                        {{-- Link login --}}
                        <div class="text-center mt-3">
                            <a href="{{ route('login') }}">Hai già un account? Accedi</a>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
</x-layout>