@extends('layouts.auth')

@section('content')
    <div class="container mt-5" style="max-width: 500px;">
        <div class="card">
            <div class="custom-block bg-white p-4">
                <div class="d-flex justify-content-center mb-3">
                    <x-application-logo class="w-20 h-20 fill-current text-gray-500" />
                </div>

                <h3 class="card-title mb-4 text-center">Lupa Password</h3>

                <div class="mb-3 text-muted small text-center">
                    Masukkan email Anda. Kami akan mengirimkan tautan untuk mengatur ulang password.
                </div>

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

                <form method="POST" action="{{ route('password.email') }}">
                    @csrf

                    <div class="mb-3">
                        <input class="form-control" type="email" name="email" id="email" placeholder="Masukan email"
                            value="{{ old('email') }}" required autofocus>
                    </div>

                    <div class="d-flex">
                        <button type="submit" class="form-control">Kirim Link Reset Password</button>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mt-3 mb-3">
                        <a href="{{ route('login') }}" class="text-decoration-none">
                            ← Kembali ke Login
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
