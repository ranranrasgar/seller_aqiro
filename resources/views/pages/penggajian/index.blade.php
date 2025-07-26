@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="mb-0">Data Slip Gaji</h5>
        {{-- Tombol tambah tidak diperlukan karena slip gaji diupload dari backend --}}
    </div>

    {{-- <div class="custom-block bg-white"> --}}
    {{-- <h5 class="mb-4">Daftar Slip Gaji Karyawan</h5> --}}

    <div class="table-responsive desktop-table">
        <table class="account-table table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Karyawan</th>
                    <th>Kantor</th>
                    <th>Bulan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($karyawans as $karyawan)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $karyawan->user->name ?? '-' }}</td>
                        <td>{{ $karyawan->kantor->nama ?? '-' }}</td>
                        <td>{{ \Carbon\Carbon::parse($karyawan->created_at)->translatedFormat('F Y') }}</td>
                        <td>
                            @if ($karyawan->file_slip_gaji)
                                <span class="badge bg-success">Tersedia</span>
                            @else
                                <span class="badge bg-secondary">Tidak Ada</span>
                            @endif
                        </td>
                        <td>
                            @if ($karyawan->file_slip_gaji)
                                <a href="{{ asset('storage/' . $karyawan->file_slip_gaji) }}" target="_blank"
                                    class="btn btn-sm btn-primary">
                                    <i class="bi bi-download"></i> Download
                                </a>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">Tidak ada data slip gaji.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Mobile Card View --}}
    <div class="mobile-card">
        @forelse ($karyawans as $karyawan)
            <div class="card mb-3">
                <div class="card-body">
                    <h6 class="card-title mb-2">{{ $karyawan->user->name ?? '-' }}</h6>
                    <p class="card-text mb-1">
                        <strong>Kantor:</strong> {{ $karyawan->kantor->nama ?? '-' }}
                    </p>
                    <p class="card-text mb-1">
                        <strong>Bulan:</strong>
                        {{ \Carbon\Carbon::parse($karyawan->created_at)->translatedFormat('F Y') }}
                    </p>
                    <p class="card-text mb-1">
                        <strong>Status:</strong>
                        @if ($karyawan->file_slip_gaji)
                            <span class="badge bg-success">Tersedia</span>
                        @else
                            <span class="badge bg-secondary">Tidak Ada</span>
                        @endif
                    </p>

                    @if ($karyawan->file_slip_gaji)
                        <a href="{{ asset('storage/' . $karyawan->file_slip_gaji) }}" target="_blank"
                            class="btn btn-sm btn-primary">
                            <i class="bi bi-download"></i> Download
                        </a>
                    @else
                        <span class="text-muted">-</span>
                    @endif


                </div>
            </div>
        @empty
            <div class="text-center">Tidak ada data slip gaji.</div>
        @endforelse
    </div>
@endsection
