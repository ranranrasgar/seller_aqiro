@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="mb-0">Daftar Laporan</h5>
        <a href="{{ route('pelaporan.create') }}" class="btn btn-primary">+</a>
    </div>

    <div class="table-responsive desktop-table">
        <table class="account-table table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Foto</th>
                    <th>No.Laporan</th>
                    {{-- <th>Karyawan</th> --}}
                    <th>Isi Laporan</th>
                    <th>Lokasi</th>
                    <th>Jenis</th>

                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($data as $row)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            @if ($row->relasifoto->count())
                                <div class="d-flex flex-wrap gap-1">
                                    {{-- @foreach ($row->relasifoto as $foto)
                                                        <img src="{{ asset('storage/' . $foto->foto) }}" alt="Foto"
                                                            style="width: 100px; height: 100px; object-fit: cover; border-radius: 10%; cursor: pointer;"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#fotoModal{{ $row->id }}{{ $loop->index }}">
                                                    @endforeach --}}
                                    @foreach ($row->relasifoto as $foto)
                                        <img src="{{ asset('storage/' . $foto->foto) }}"
                                            style="width: 100px; height: 100px; object-fit: cover; border-radius: 10%; cursor: pointer;"
                                            data-bs-toggle="modal" data-bs-target="#fotoModal{{ $row->id }}">
                                    @endforeach

                                </div>
                            @else
                                <span class="text-muted">Tidak ada foto</span>
                            @endif
                        </td>

                        <td>{{ $row->no_pengaduan }}
                            <br>
                            <span class="text-muted small">
                                {{ \Carbon\Carbon::parse($row->tgl_pengaduan)->format('d-m-Y H:i:s') }}
                            </span>
                            <br>
                            @if ($row->status === 'Baru')
                                <span class="badge bg-primary">{{ $row->status }}</span>
                            @elseif ($row->status === 'Proses')
                                <span class="badge bg-warning text-dark">{{ $row->status }}</span>
                            @elseif ($row->status === 'Selesai')
                                <span class="badge bg-success">{{ $row->status }}</span>
                            @else
                                <span class="badge bg-secondary">{{ $row->status }}</span>
                            @endif
                        </td>
                        {{-- <td>{{ $row->karyawan->nama ?? '-' }}</td> --}}
                        <td>{{ $row->judul }}
                            <br>
                            <span class="text-muted small">{{ $row->deskripsi }}</span>
                        </td>

                        <td>{{ $row->lokasi ?? '-' }}</td>
                        <td>{{ $row->jenis_pengaduan->nama ?? '-' }}</td>
                        {{-- <td>{{ \Carbon\Carbon::parse($row->tgl_pengaduan)->format('d-m-Y') }}</td> --}}

                        <td class="text-center">
                            <div class="d-flex justify-content-center align-items-center gap-2">
                                {{-- Tombol Edit --}}
                                @if ($row->status == 'Baru' || $row->status == 'Proses')
                                    <a href="{{ route('pelaporan.edit', $row->id) }}" class="text-warning"
                                        data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
                                        <i class="bi bi-pencil-square fs-5"></i>
                                    </a>
                                @else
                                    <span class="text-secondary" data-bs-toggle="tooltip" title="Tidak bisa dihapus">
                                        <i class="bi bi-pencil-square fs-5 opacity-25"></i>
                                    </span>
                                @endif

                                {{-- Tombol Delete (pakai JS confirm agar tetap sejajar) --}}
                                @if ($row->status == 'Baru')
                                    <a href="#"
                                        onclick="if(confirm('Yakin hapus data ini?')) { document.getElementById('delete-form-{{ $row->id }}').submit(); }"
                                        class="text-danger" data-bs-toggle="tooltip" data-bs-placement="top" title="Hapus">
                                        <i class="bi bi-trash fs-5"></i>
                                    </a>
                                    <form id="delete-form-{{ $row->id }}"
                                        action="{{ route('pelaporan.destroy', $row->id) }}" method="POST"
                                        style="display: none;">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                @else
                                    <span class="text-secondary" data-bs-toggle="tooltip" title="Tidak bisa dihapus">
                                        <i class="bi bi-trash fs-5 opacity-25"></i>
                                    </span>
                                @endif
                            </div>
                        </td>


                        {{-- <td>
                                            <a href="{{ route('pelaporan.edit', $row->id) }}"
                                                class="btn btn-sm btn-warning">Edit</a>
                                            @if ($row->status == 'Baru')
                                                <form action="{{ route('pelaporan.destroy', $row->id) }}" method="POST"
                                                    onsubmit="return confirm('Yakin hapus data ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                                </form>
                                            @else
                                                <button class="btn btn-sm btn-secondary" disabled>Delete</button>
                                            @endif
                                        </td> --}}
                    </tr>
                    @if ($row->relasifoto->count())
                        <div class="modal fade" id="fotoModal{{ $row->id }}" tabindex="-1"
                            aria-labelledby="fotoLabel{{ $row->id }}" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Foto Laporan</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Tutup"></button>
                                    </div>
                                    <div class="modal-body p-0">
                                        <div id="carouselModal{{ $row->id }}" class="carousel slide"
                                            data-bs-ride="carousel">
                                            <div class="carousel-inner">
                                                @foreach ($row->relasifoto as $index => $foto)
                                                    <div class="carousel-item {{ $index == 0 ? 'active' : '' }}">
                                                        <img src="{{ asset('storage/' . $foto->foto) }}" alt="Foto Zoom"
                                                            class="d-block w-100 img-fluid rounded"
                                                            style="max-height: 600px; object-fit: contain;">
                                                    </div>
                                                @endforeach
                                            </div>

                                            @if ($row->relasifoto->count() > 1)
                                                <button class="carousel-control-prev" type="button"
                                                    data-bs-target="#carouselModal{{ $row->id }}"
                                                    data-bs-slide="prev">
                                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                                    <span class="visually-hidden">Sebelumnya</span>
                                                </button>
                                                <button class="carousel-control-next" type="button"
                                                    data-bs-target="#carouselModal{{ $row->id }}"
                                                    data-bs-slide="next">
                                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                                    <span class="visually-hidden">Berikutnya</span>
                                                </button>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    {{-- @if ($row->relasifoto->count())
                                        @foreach ($row->relasifoto as $foto)
                                            <div class="modal fade" id="fotoModal{{ $row->id }}{{ $loop->index }}"
                                                tabindex="-1"
                                                aria-labelledby="fotoLabel{{ $row->id }}{{ $loop->index }}"
                                                aria-hidden="true">
                                                <div class="modal-dialog modal-dialog-centered modal-lg">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title"
                                                                id="fotoLabel{{ $row->id }}{{ $loop->index }}">Foto
                                                                Laporan</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                                aria-label="Tutup"></button>
                                                        </div>
                                                        <div class="modal-body text-center">
                                                            <img src="{{ $foto->base64 }}" alt="Foto Zoom"
                                                                class="img-fluid rounded" style="max-height: 600px;">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    @endif --}}

                    {{-- @if ($fotoPertama && $fotoPertama->base64)
                                        <div class="modal fade" id="zoomModal{{ $row->id }}" tabindex="-1"
                                            aria-labelledby="zoomLabel{{ $row->id }}" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered modal-lg">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="zoomLabel{{ $row->id }}">Foto
                                                            Pengaduan</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                            aria-label="Tutup"></button>
                                                    </div>
                                                    <div class="modal-body text-center">
                                                        <img src="{{ $fotoPertama->base64 }}" alt="Foto Pengaduan"
                                                            class="img-fluid rounded" style="max-height: 600px;">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endif --}}
                @empty
                    <tr>
                        <td colspan="7" class="text-center">Tidak ada data Laporan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mobile-card">
        @forelse ($data as $row)
            <div class="card mb-3">
                @if ($row->relasifoto->count())
                    <div class="col-md-6 mb-3 mb-md-0">
                        <div id="carouselFoto{{ $row->id }}" class="carousel slide" data-bs-ride="carousel">
                            <div class="carousel-inner rounded">
                                @foreach ($row->relasifoto as $key => $foto)
                                    <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
                                        <img src="{{ asset('storage/' . $foto->foto) }}" class="d-block w-100 img-fluid"
                                            style="object-fit: cover; max-height: 400px" alt="Foto Pengaduan">
                                    </div>
                                @endforeach
                            </div>

                            @if ($row->relasifoto->count() > 1)
                                <button class="carousel-control-prev" type="button"
                                    data-bs-target="#carouselFoto{{ $row->id }}" data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Sebelumnya</span>
                                </button>
                                <button class="carousel-control-next" type="button"
                                    data-bs-target="#carouselFoto{{ $row->id }}" data-bs-slide="next">
                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Berikutnya</span>
                                </button>
                            @endif
                        </div>
                    </div>
                @endif
                <div class="card-body">
                    <h6 class="card-title mb-2">{{ $row->judul }}</h6>

                    <p>
                        <span class="text-muted small">
                            {{ $row->no_pengaduan }}
                        </span>
                    </p>

                    <p>
                        <span class="text-muted small">{{ $row->deskripsi }}</span>
                    </p>



                    <p class="card-text mb-1">
                        <span class="text-muted small">
                            {{ $row->jenis_pengaduan->nama ?? '-' }}
                        </span>

                    </p>
                    <p>
                        <span class="text-muted small">
                            {{ \Carbon\Carbon::parse($row->tgl_pengaduan)->format('d-m-Y H:i:s') }}
                        </span>
                    </p>
                    <p>
                        {{-- Tombol Aksi --}}
                        @if ($row->status === 'Baru')
                            <span class="badge bg-primary">{{ $row->status }}</span>
                        @elseif ($row->status === 'Proses')
                            <span class="badge bg-warning text-dark">{{ $row->status }}</span>
                        @elseif ($row->status === 'Selesai')
                            <span class="badge bg-success">{{ $row->status }}</span>
                        @else
                            <span class="badge bg-secondary">{{ $row->status }}</span>
                        @endif
                    </p>
                    <div class="d-flex gap-2 mt-3">
                        @if ($row->status == 'Baru' || $row->status == 'Proses')
                            <a href="{{ route('pelaporan.edit', $row->id) }}"
                                class="btn btn-sm btn-warning w-100">Edit</a>
                        @else
                            <button class="btn btn-sm btn-secondary w-100" disabled>Edit</button>
                        @endif

                        @if ($row->status == 'Baru')
                            <form action="{{ route('pelaporan.destroy', $row->id) }}" method="POST" class="w-100"
                                onsubmit="return confirm('Yakin hapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger w-100">Hapus</button>
                            </form>
                        @else
                            <button class="btn btn-sm btn-secondary w-100" disabled>Hapus</button>
                        @endif
                    </div>

                </div>
            </div>
        @empty
            <div class="text-center">Tidak ada data Laporan.</div>
        @endforelse
    </div>

@endsection
