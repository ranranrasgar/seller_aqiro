@extends('layouts.app')

@section('content')


    {{-- Profile --}}
    <div class="custom-block custom-block-profile-front custom-block-profile text-center bg-white w-100">
        <div class="custom-block-profile-image-wrap mb-4">
            <img src="{{ $foto }}" class="custom-block-profile-image img-fluid" alt="Foto Profil">
            {{-- <a href="#" class="bi-pencil-square custom-block-edit-icon"></a> --}}
            <a href="{{ route('karyawan.edit') }}" class="bi-pencil-square custom-block-edit-icon"
                title="Edit Data Karyawan"></a>

        </div>

        <h5 class="mb-1">{{ $nama }}</h5>
        <p class="text-muted mb-1">NRP: {{ $karyawan->nrp }}</p>
        <p class="text-muted mb-1">{{ $email }}</p>
        <p class="text-muted mb-1">{{ $karyawan->kantor->nama }}</p>
        {{-- <p class="text-muted mb-1">{{ $karyawan->kantor->kota }}</p> --}}



        {{-- @if ($karyawan->no_hp)
                    <a href="https://wa.me/62{{ $karyawan->no_hp }}?text=Assalamualaikum.." target="_blank"
                        class="text-muted mb-1">
                        0{{ $karyawan->no_hp }}
                    </a>
                @endif --}}
    </div>

    <livewire:absen-button />


    {{-- History Absensi --}}
    <div class="custom-block bg-white w-100 mt-4" id="history-box" style="display: none;">
        <h5 class="mb-4">History Absensi</h5>

        @if ($absensi->isEmpty())
            <p class="text-muted">Belum ada data absensi.</p>
        @else
            <ul class="list-group">
                @foreach ($absensi as $absen)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <strong>
                                @switch($absen->status)
                                    @case('h')
                                        Hadir
                                    @break

                                    @case('i')
                                        Izin
                                    @break

                                    @case('s')
                                        Sakit
                                    @break

                                    @case('a')
                                        Alfa
                                    @break

                                    @default
                                        {{ ucfirst($absen->status) }}
                                @endswitch
                            </strong><br>
                            <small>{{ \Carbon\Carbon::parse($absen->tgl_masuk)->format('d/m/Y H:i') }}</small>
                        </div>
                        @if ($absen->tgl_keluar)
                            <small>Keluar: {{ \Carbon\Carbon::parse($absen->tgl_keluar)->format('H:i') }}</small>
                        @else
                            <small>Belum Keluar</small>
                        @endif
                    </li>
                @endforeach
            </ul>
        @endif
    </div>

    {{-- Bottom Menu --}}
    <div class="custom-block custom-block-bottom d-flex flex-wrap w-100 justify-content-around mt-4">
        <div class="custom-block-bottom-item text-center">
            <a href="#" class="d-flex flex-column align-items-center" id="btn-absen">
                <i class="custom-block-icon bi-wallet fs-4"></i>
                <small>Absensi</small>
            </a>
        </div>
        <div class="custom-block-bottom-item text-center">
            <a href="{{ route('pelaporan.create') }}" class="d-flex flex-column align-items-center">
                <i class="custom-block-icon bi-upc-scan fs-4"></i>
                <small>Pelaporan</small>
            </a>
        </div>
        <div class="custom-block-bottom-item text-center">
            <a href="{{ route('karyawan.penggajian.index') }}" class="d-flex flex-column align-items-center">
                <i class="custom-block-icon bi-send fs-4"></i>
                <small>Slip Gaji</small>
            </a>
        </div>
        <div class="custom-block-bottom-item text-center">
            <a href="#" class="d-flex flex-column align-items-center" id="btn-history">
                <i class="custom-block-icon bi-arrow-down fs-4"></i>
                <small>History</small>
            </a>
        </div>
    </div>


    {{-- Script toggle --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const btnAbsen = document.getElementById('btn-absen');
            const absenBox = document.getElementById('absen-box');
            const btnHistory = document.getElementById('btn-history');
            const historyBox = document.getElementById('history-box');

            btnAbsen.addEventListener('click', function(e) {
                e.preventDefault();
                historyBox.style.display = 'none';
                absenBox.style.display = absenBox.style.display === 'none' ? 'block' : 'none';
            });

            btnHistory.addEventListener('click', function(e) {
                e.preventDefault();
                absenBox.style.display = 'none';
                historyBox.style.display = historyBox.style.display === 'none' ? 'block' : 'none';
            });
        });
    </script>
@endsection
