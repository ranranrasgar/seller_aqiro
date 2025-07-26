@extends('layouts.app')

@section('content')
    <div class="container">
        <h3>Tambah Pengaduan</h3>
        <form action="{{ route('pelaporan.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @include('pages.pelaporan.form')
            <button class="btn btn-success">Simpan</button>
        </form>
    </div>
@endsection
