@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="mb-0">Detail Laporan</h5>
        <a href="{{ route('pelaporan.create') }}" class="btn btn-primary">+</a>
    </div>
    <div class="row">
        {{-- BAGIAN GAMBAR --}}
        @if ($data->relasifoto->count())
            <div class="col-md-6 mb-3 mb-md-0">
                <div id="carouselFoto{{ $data->id }}" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner rounded">
                        @foreach ($data->relasifoto as $key => $foto)
                            <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
                                <img src="{{ asset('storage/' . $foto->foto) }}" class="d-block w-100 img-fluid"
                                    style="object-fit: cover; max-height: 400px" alt="Foto Pengaduan">
                            </div>
                        @endforeach
                    </div>

                    @if ($data->relasifoto->count() > 1)
                        <button class="carousel-control-prev" type="button"
                            data-bs-target="#carouselFoto{{ $data->id }}" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Sebelumnya</span>
                        </button>
                        <button class="carousel-control-next" type="button"
                            data-bs-target="#carouselFoto{{ $data->id }}" data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Berikutnya</span>
                        </button>
                    @endif
                </div>
            </div>
        @endif

        {{-- BAGIAN DETAIL --}}
        <div class="col-md-6">
            <div class="card-body p-0">
                <h5 class="card-title mb-3">{{ $data->judul }}</h5>
                <p class="mb-2"><strong>No Laporan:</strong> {{ $data->no_pengaduan }}</p>
                <p class="mb-2"><strong>Karyawan:</strong> {{ $data->karyawan->nama ?? '-' }}</p>
                <p class="mb-2"><strong>Jenis:</strong> {{ $data->jenis_pengaduan->nama ?? '-' }}</p>
                <p class="mb-2"><strong>Tanggal:</strong>
                    {{ \Carbon\Carbon::parse($data->tgl_pengaduan)->format('d-m-Y') }}</p>
                <p class="mb-0"><strong>Deskripsi:</strong> {{ $data->deskripsi ?? '-' }}</p>
            </div>
        </div>
    </div>

@endsection
