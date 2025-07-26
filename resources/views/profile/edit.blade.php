@extends('layouts.app')
@section('content')
    {{-- <div class="title-group mb-3">
            <h1 class="h2 mb-0">Pengaturan Akun</h1>
        </div> --}}


    <h6 class="mb-4 fw-bold text-dark">Profil Pengguna</h6>

    {{-- Notifikasi Berhasil Update --}}
    @if (session('status') === 'profile-updated')
        <div class="bg-success bg-opacity-10 border border-success text-success p-3 rounded mb-4">
            <strong class="fw-bold">Berhasil!</strong>
            <span class="ms-1">Profil berhasil diperbarui.</span>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong class="fw-bold">Gagal!</strong> Ada kesalahan:
            <ul class="mb-0">

                @foreach ($errors->all() as $error)
                    <li>
                        <div class="text-danger small mt-1">{{ $error }}</div>
                    </li>
                @endforeach
            </ul>
        </div>
    @endif

    <form class="custom-form" method="POST" action="{{ route('profile.update') }}">
        @csrf
        @method('PATCH')

        {{-- Informasi Dasar --}}
        {{-- <h6 class="fw-bold text-dark mb-3 border-bottom pb-2">Informasi Dasar</h6> --}}

        <div class="mb-3">
            <label for="name" class="form-label ">Nama Lengkap</label>
            <input class="form-control" type="text" name="name" id="name" value="{{ old('name', $user->name) }}">
        </div>

        <div class="mb-3">
            <label for="email" class="form-label ">Email</label>
            <input class="form-control" type="email" name="email" id="email"
                value="{{ old('email', $user->email) }}">
        </div>

        {{-- Keamanan Akun --}}
        {{-- <h6 class="fw-bold text-dark mt-4 mb-3 border-bottom pb-2">Keamanan Akun</h6> --}}

        <div class="mb-3">
            <label for="password" class="form-label ">Password Baru (Opsional)</label>
            <input class="form-control" type="password" name="password" id="password">
            {{-- @error('password')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror --}}
        </div>

        <div class="mb-4">
            <label for="password_confirmation" class="form-label">Konfirmasi Password
                Baru</label>
            <input class="form-control" type="password" name="password_confirmation" id="password_confirmation">
        </div>

        {{-- Tombol Aksi --}}
        <div class="d-flex mt-4 gap-2">
            <button type="button" class="btn btn-outline-secondary w-100 fw-bold"
                onclick="window.history.back()">Kembali</button>
            <button type="submit" class="btn btn-primary w-100 fw-bold">Simpan</button>
        </div>
    </form>

@endsection
