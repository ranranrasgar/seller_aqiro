@extends('layouts.auth')

@section('content')
    <div class="container mt-5" style="max-width: 500px;">
        <div class="card">
            {{-- // tambahkan logo dari bawaan laravel setting dari .env --}}

            <div class="custom-block bg-white p-4">
                <div class="d-flex justify-content-center mb-3">
                    <x-application-logo class="w-20 h-20 fill-current text-gray-500" />
                </div>
                <h3 class="card-title mb-4 text-center">Login</h3>

                @if (session('status'))
                    <div class="alert alert-success">
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                {{-- <h6 class="mb-4">User Login</h6> --}}
                {{-- <form method="POST" action="{{ route('password.email') }}"> --}}
                <form action="{{ route('login') }}" method="POST" role="form">
                    {{-- <form method="POST" action="{{ route('login') }}"> --}}
                    @csrf

                    <div class="mb-3">
                        {{-- <label for="email" class="form-label">Email address</label> --}}

                        <input class="form-control" type="email" name="email" id="email" value="{{ old('email') }}"
                            placeholder="Masukan email" required autofocus
                            class="form-control @error('email') is-invalid @enderror">

                        {{-- <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus
                            class="form-control @error('email') is-invalid @enderror"> --}}
                    </div>

                    <div class="mb-3">

                        {{-- <label for="password" class="form-label">Password</label> --}}

                        <input class="form-control" type="password" name="password" id="password"
                            value="{{ old('email') }}" placeholder="Masukan password" required autofocus
                            class="form-control @error('password') is-invalid @enderror">


                        {{-- <input type="password" name="password" id="password" required
                            class="form-control @error('password') is-invalid @enderror"> --}}
                    </div>

                    <div class="mb-3 form-check">
                        <input type="checkbox" name="remember" id="remember" class="form-check-input"
                            {{ old('remember') ? 'checked' : '' }}>
                        <label class="form-check-label" for="remember">Remember Me</label>
                    </div>


                    {{-- <div class="mb-3">
                        <input class="form-control" type="email" name="email" id="email"
                            placeholder="example@example.com" value="{{ old('email') }}" required autofocus>
                    </div>

                    <div class="d-flex">
                        <button type="submit" class="form-control">Kirim Link Reset Password</button>
                    </div>

                     --}}
                    <div class="d-flex">
                        <button type="submit" class="form-control">Login</button>


                        {{-- <button type="button" class="form-control me-3">
                            Reset
                        </button>

                        <button type="submit" class="form-control ms-2">
                            Update
                        </button> --}}
                    </div>


                    <div class="d-flex justify-content-between align-items-center mt-3 mb-3">
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-decoration-none">
                                ← Lupa Password?
                            </a>
                        @endif
                    </div>

                    {{-- <div class="d-flex justify-content-between align-items-center mt-3 mb-3">
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-decoration-none">
                                Forgot your password?
                            </a>
                        @endif
                    </div> --}}

                </form>
            </div>
        </div>
    </div>
@endsection
