@extends('layouts.app')
@section('content')

    {{-- <div class="title-group mb-3">
            <h1 class="h2 mb-0">Ubah Laporan</h1>
        </div> --}}


    <h6 class="mb-4">Formulir Ubah Laporan</h6>

    {{-- ✅ Error Message --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Gagal!</strong> Ada kesalahan:
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- ✅ Form Start --}}
    <form class="custom-form" action="{{ route('pelaporan.update', $data->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        {{-- 🧩 Include Form Isi --}}
        @include('pages.pelaporan.form', ['pengaduan' => $data, 'jenis' => $jenis])

        {{-- 📁 Upload Section --}}
        <div class="d-flex flex-column gap-2 mt-4">

            {{-- ✅ Mobile (Show Modal, input di form) --}}
            <div class="mobile-card">
                <div class="d-flex mt-4 gap-2">
                    <button type="button" class="btn btn-outline-secondary w-100 fw-bold" data-bs-toggle="modal"
                        data-bs-target="#uploadModal">
                        Ambil Foto
                    </button>
                    <button type="submit" class="btn btn-primary w-100 fw-bold">Update</button>
                </div>
                {{-- Hidden Input di Form --}}
                <input type="file" name="fotos[]" id="cameraInput" accept="image/*" capture="environment" class="d-none"
                    multiple>
                <input type="file" name="fotos[]" id="galleryInput" accept="image/*" class="d-none" multiple>

                <div id="previewMobile" class="d-flex flex-wrap mt-3 justify-content-center"></div>

            </div>

            {{-- ✅ Desktop --}}
            <div class="desktop-table">
                <label for="uploadFoto" class="form-label">Ambil Foto</label>
                <input type="file" name="fotos[]" id="uploadFoto" class="form-control mb-2" accept="image/*" multiple>

                <div id="previewDesktop" class="d-flex flex-wrap mt-2"></div>

                <button type="submit" class="btn btn-primary fw-bold">Update</button>
            </div>
        </div>
    </form>

    {{-- 📷 Modal Upload (Mobile Only) --}}
    <div class="modal fade" id="uploadModal" tabindex="-1" aria-labelledby="uploadModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content rounded">
                <div class="modal-body text-center">
                    <h6 class="mb-3">Pilih Sumber Foto</h6>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-outline-secondary "
                            onclick="document.getElementById('cameraInput').click()">
                            Kamera
                        </button>
                        <button type="button" class="btn btn-outline-secondary "
                            onclick="document.getElementById('galleryInput').click()">
                            Galeri
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- 🖼️ Preview Foto Lama --}}
    @if ($data->relasifoto->count())
        <div class="mt-4">
            <label><strong>Foto Sebelumnya</strong></label>
            <div class="row">
                @foreach ($data->relasifoto as $foto)
                    <div class="col-md-3 mb-3 text-center">
                        <img src="{{ asset('storage/' . $foto->foto) }}" class="img-fluid rounded border"
                            style="max-height: 150px;">

                        <form class="custom-form" action="{{ route('pelaporan.foto.destroy', $foto->id) }}" method="POST"
                            onsubmit="return confirm('Hapus foto ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-secondary w-100 fw-bold">Hapus</button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
    </div>


    {{-- 📜 Responsive Styles --}}
    <style>
        @media (max-width: 767.98px) {
            .desktop-table {
                display: none;
            }

            .mobile-card {
                display: block;
            }
        }

        @media (min-width: 768px) {
            .mobile-card {
                display: none;
            }
        }

        #previewMobile img,
        #previewDesktop img {
            width: 90px;
            margin: 4px;
            border-radius: 0.5rem;
            border: 1px solid #dee2e6;
        }
    </style>

    {{-- 🧠 JS Preview --}}
    <script>
        function previewFiles(input, containerId) {
            const container = document.getElementById(containerId);
            container.innerHTML = '';
            Array.from(input.files).forEach(file => {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const img = document.createElement('img');
                    img.src = e.target.result;
                    container.appendChild(img);
                };
                reader.readAsDataURL(file);
            });
        }

        document.getElementById('uploadFoto')?.addEventListener('change', function() {
            previewFiles(this, 'previewDesktop');
        });

        document.getElementById('cameraInput')?.addEventListener('change', function() {
            previewFiles(this, 'previewMobile');
        });

        document.getElementById('galleryInput')?.addEventListener('change', function() {
            previewFiles(this, 'previewMobile');
        });
    </script>
@endsection
