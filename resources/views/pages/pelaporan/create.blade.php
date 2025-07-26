@extends('layouts.app')
@section('content')
    {{--
            <div class="title-group mb-3">
                <h1 class="h2 mb-0">Buat Laporan</h1>
            </div> --}}


    <h6 class="mb-4">Formulir Laporan</h6>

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
    <form class="custom-form" id="laporanForm" action="{{ route('pelaporan.store') }}" method="POST"
        enctype="multipart/form-data">
        @csrf

        {{-- 🧩 Include Form Isi --}}
        @include('pages.pelaporan.form')

        {{-- 📁 Upload Section --}}
        <div class="d-flex flex-column gap-2 mt-4">

            {{-- ✅ Mobile (Show Modal, file tetap dalam form) --}}
            <div class="mobile-card">
                <div class="d-flex mt-4 gap-2">
                    <button type="button" class="btn btn-outline-secondary w-100 fw-bold" data-bs-toggle="modal"
                        data-bs-target="#uploadModal">
                        Upload Foto
                    </button>
                    <button type="submit" class="btn btn-primary w-100 fw-bold">Simpan</button>
                </div>
                {{-- Hidden Inputs --}}
                <input type="file" name="fotos[]" id="cameraInput" accept="image/*" capture="environment" class="d-none"
                    multiple>
                <input type="file" name="fotos[]" id="galleryInput" accept="image/*" class="d-none" multiple>

                <div id="previewMobile" class="d-flex flex-wrap mt-3 justify-content-center"></div>

            </div>

            {{-- ✅ Desktop --}}
            <div class="desktop-table">
                <label for="uploadFoto" class="form-label">Pilih Foto</label>
                <input type="file" name="fotos[]" id="uploadFoto" class="form-control mb-2" accept="image/*" multiple>

                <div id="previewDesktop" class="d-flex flex-wrap mt-2"></div>

                <button type="submit" class="btn btn-primary w-100 mt-2">Simpan</button>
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
                        <button type="button" class="btn btn-outline-secondary w-100"
                            onclick="document.getElementById('cameraInput').click()">
                            Kamera
                        </button>
                        <button type="button" class="btn btn-outline-secondary w-100"
                            onclick="document.getElementById('galleryInput').click()">
                            Galeri
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- 🖼️ Preview Jika Edit --}}
    @if (isset($pengaduan) && $pengaduan->fotos)
        <div class="row mt-4">
            @foreach ($pengaduan->fotos as $foto)
                <div class="col-3 mb-2">
                    <img src="{{ asset('storage/' . $foto->file_path) }}" class="img-fluid rounded border">
                </div>
            @endforeach
        </div>
    @endif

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

    {{-- 🧠 JS Preview & Resize --}}
    <script>
        const maxSize = 2 * 1024 * 1024; // 2MB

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

        async function compressAndPreview(inputId, containerId) {
            const input = document.getElementById(inputId);
            const files = input.files;
            const dataTransfer = new DataTransfer();

            for (const file of files) {
                if (file.size > maxSize) {
                    const resized = await resizeImage(file, 1280, 0.7);
                    if (resized.size <= maxSize) {
                        dataTransfer.items.add(resized);
                    } else {
                        alert(`File "${file.name}" terlalu besar (>2MB) meskipun sudah dikompres.`);
                    }
                } else {
                    dataTransfer.items.add(file);
                }
            }

            input.files = dataTransfer.files;
            previewFiles(input, containerId);
        }

        function resizeImage(file, maxDim, quality = 0.8) {
            return new Promise((resolve) => {
                const reader = new FileReader();
                reader.onload = function(event) {
                    const img = new Image();
                    img.onload = function() {
                        let width = img.width;
                        let height = img.height;
                        if (width > height && width > maxDim) {
                            height *= maxDim / width;
                            width = maxDim;
                        } else if (height > maxDim) {
                            width *= maxDim / height;
                            height = maxDim;
                        }

                        const canvas = document.createElement('canvas');
                        canvas.width = width;
                        canvas.height = height;
                        const ctx = canvas.getContext('2d');
                        ctx.drawImage(img, 0, 0, width, height);

                        canvas.toBlob((blob) => {
                            const resizedFile = new File([blob], file.name, {
                                type: file.type,
                                lastModified: Date.now()
                            });
                            resolve(resizedFile);
                        }, file.type, quality);
                    };
                    img.src = event.target.result;
                };
                reader.readAsDataURL(file);
            });
        }

        document.getElementById('uploadFoto')?.addEventListener('change', () => {
            compressAndPreview('uploadFoto', 'previewDesktop');
        });

        document.getElementById('cameraInput')?.addEventListener('change', () => {
            compressAndPreview('cameraInput', 'previewMobile');
        });

        document.getElementById('galleryInput')?.addEventListener('change', () => {
            compressAndPreview('galleryInput', 'previewMobile');
        });
    </script>
@endsection
