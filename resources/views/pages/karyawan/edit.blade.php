@extends('layouts.app')
@section('content')
    {{-- <div class="title-group mb-3">
                <h1 class="h2 mb-0">Edit Data Karyawan</h1>
            </div> --}}


    {{-- <div class="custom-block bg-white"> --}}
    <h6 class="mb-3">Formulir Karyawan</h6>

    @if (session('status') === 'karyawan-updated')
        <div class="bg-success bg-opacity-10 border border-success text-success p-3 rounded mb-4">
            <strong class="fw-bold">Berhasil!</strong>
            <span class="ms-1">Data karyawan berhasil diperbarui.</span>
        </div>
    @endif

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

    <form class="custom-form" method="POST" action="{{ route('karyawan.update') }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <!-- Foto Profil -->
        <div class="mb-4">
            <label class="form-label fw-bold text-dark">Foto Profil</label>
            <div class="d-flex align-items-center">
                <div class="me-3">
                    @if ($karyawan->foto)
                        <img src="{{ asset('storage/' . $karyawan->foto) }}" class="profile-image img-fluid"
                            alt="Foto Profil">
                    @else
                        <img src="{{ asset('images/default-profile.png') }}" class="profile-image img-fluid"
                            alt="Foto Default">
                    @endif
                </div>
                <input type="file" class="form-control" name="foto" id="foto">
            </div>
        </div>

        <!-- Data Identitas -->
        <h6 class="fw-bold text-dark mb-3 border-bottom pb-2">Data Identitas</h6>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="nik" class="form-label fw-bold text-dark">NIK</label>
                <input class="form-control" type="text" name="nik" id="nik"
                    value="{{ old('nik', $karyawan->nik) }}">
            </div>
            <div class="col-md-6 mb-3">
                <label for="nrp" class="form-label fw-bold text-dark">NRP</label>
                <input class="form-control" type="text" name="nrp" id="nrp"
                    value="{{ old('nrp', $karyawan->nrp) }}">
            </div>
        </div>

        <div class="mb-3">
            <label for="nama" class="form-label fw-bold text-dark">Nama Lengkap</label>
            <input class="form-control" type="text" name="nama" id="nama"
                value="{{ old('nama', $karyawan->nama) }}">
        </div>

        <!-- Data Kontak -->
        <h6 class="fw-bold text-dark mt-4 mb-3 border-bottom pb-2">Data Kontak</h6>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="email" class="form-label fw-bold text-dark">Email</label>
                <input class="form-control" type="email" name="email" id="email"
                    value="{{ old('email', $karyawan->email) }}">
            </div>
            <div class="col-md-6 mb-3">
                <label for="no_hp" class="form-label fw-bold text-dark">No. HP</label>
                <input class="form-control" type="text" name="no_hp" id="no_hp"
                    value="{{ old('no_hp', $karyawan->no_hp) }}">
            </div>
        </div>

        <!-- Data Pribadi -->
        <h6 class="fw-bold text-dark mt-4 mb-3 border-bottom pb-2">Data Pribadi</h6>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="tanggal_lahir" class="form-label fw-bold text-dark">Tanggal Lahir</label>
                <input class="form-control" type="date" name="tanggal_lahir" id="tanggal_lahir"
                    value="{{ old('tanggal_lahir', $karyawan->tanggal_lahir) }}">
            </div>
            <div class="col-md-6 mb-3">
                <label for="jenis_kelamin" class="form-label fw-bold text-dark">Jenis Kelamin</label>
                <select name="jenis_kelamin" id="jenis_kelamin" class="form-control">
                    <option value="">-- Pilih Jenis Kelamin --</option>
                    <option value="L" {{ old('jenis_kelamin', $karyawan->jenis_kelamin) == 'L' ? 'selected' : '' }}>
                        Laki-laki</option>
                    <option value="P" {{ old('jenis_kelamin', $karyawan->jenis_kelamin) == 'P' ? 'selected' : '' }}>
                        Perempuan</option>
                </select>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="agama" class="form-label fw-bold text-dark">Agama</label>
                <select name="agama" id="agama" class="form-control">
                    <option value="">-- Pilih Agama --</option>
                    @foreach (['Islam', 'Kristen', 'Hindu', 'Budha', 'Konghucu', 'Lainnya'] as $agama)
                        <option value="{{ $agama }}"
                            {{ old('agama', $karyawan->agama) == $agama ? 'selected' : '' }}>
                            {{ $agama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label for="id_status_pernikahan" class="form-label fw-bold text-dark">Status
                    Pernikahan</label>
                <select name="id_status_pernikahan" id="id_status_pernikahan" class="form-control">
                    <option value="">-- Pilih Status Pernikahan --</option>
                    @foreach ($statusPernikahan as $status)
                        <option value="{{ $status->id }}"
                            {{ old('id_status_pernikahan', $karyawan->id_status_pernikahan) == $status->id ? 'selected' : '' }}>
                            {{ $status->nama }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <!-- Data Alamat -->
        <h6 class="fw-bold text-dark mt-4 mb-3 border-bottom pb-2">Data Alamat</h6>

        <div class="mb-3">
            <label for="alamat" class="form-label fw-bold text-dark">Alamat Lengkap</label>
            <textarea class="form-control" name="alamat" id="alamat" rows="3">{{ old('alamat', $karyawan->alamat) }}</textarea>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="kota" class="form-label fw-bold text-dark">Kota</label>
                <input class="form-control" type="text" name="kota" id="kota"
                    value="{{ old('kota', $karyawan->kota) }}">
            </div>
            <div class="col-md-6 mb-3">
                <label for="lokasi_kerja" class="form-label fw-bold text-dark">Lokasi Kerja</label>
                <input class="form-control" type="text" name="lokasi_kerja" id="lokasi_kerja"
                    value="{{ old('lokasi_kerja', $karyawan->lokasi_kerja) }}">
            </div>
        </div>

        <!-- Data Pekerjaan -->
        <h6 class="fw-bold text-dark mt-4 mb-3 border-bottom pb-2">Data Pekerjaan</h6>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="id_jabatan" class="form-label fw-bold text-dark">Jabatan</label>
                <select name="id_jabatan" id="id_jabatan" class="form-control">
                    <option value="">-- Pilih Jabatan --</option>
                    @foreach ($jabatans as $jabatan)
                        <option value="{{ $jabatan->id }}"
                            {{ old('id_jabatan', $karyawan->id_jabatan) == $jabatan->id ? 'selected' : '' }}>
                            {{ $jabatan->nama }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label for="id_kantor" class="form-label fw-bold text-dark">Kantor</label>
                <select name="id_kantor" id="id_kantor" class="form-control">
                    <option value="">-- Pilih Kantor --</option>
                    @foreach ($kantor as $item)
                        <option value="{{ $item->id }}"
                            {{ old('id_kantor', $karyawan->id_kantor) == $item->id ? 'selected' : '' }}>
                            {{ $item->nama }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="mb-3">
            <label for="id_pendidikan" class="form-label fw-bold text-dark">Pendidikan
                Terakhir</label>
            <select name="id_pendidikan" id="id_pendidikan" class="form-control">
                <option value="">-- Pilih Pendidikan --</option>
                @foreach ($pendidikan as $item)
                    <option value="{{ $item->id }}"
                        {{ old('id_pendidikan', $karyawan->id_pendidikan) == $item->id ? 'selected' : '' }}>
                        {{ $item->nama }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Data Asuransi & Rekening -->
        <h6 class="fw-bold text-dark mt-4 mb-3 border-bottom pb-2">Data Asuransi & Rekening</h6>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="no_bpjs_tk" class="form-label fw-bold text-dark">No. BPJS
                    Ketenagakerjaan</label>
                <input class="form-control" type="text" name="no_bpjs_tk" id="no_bpjs_tk"
                    value="{{ old('no_bpjs_tk', $karyawan->no_bpjs_tk) }}">
            </div>
            <div class="col-md-6 mb-3">
                <label for="no_bpjs_kes" class="form-label fw-bold text-dark">No. BPJS
                    Kesehatan</label>
                <input class="form-control" type="text" name="no_bpjs_kes" id="no_bpjs_kes"
                    value="{{ old('no_bpjs_kes', $karyawan->no_bpjs_kes) }}">
            </div>
        </div>

        <div class="mb-3">
            <label for="no_rekening" class="form-label fw-bold text-dark">No. Rekening</label>
            <input class="form-control" type="text" name="no_rekening" id="no_rekening"
                value="{{ old('no_rekening', $karyawan->no_rekening) }}">
        </div>

        <!-- Tombol Aksi -->
        <div class="d-flex gap-2 mt-5">
            <button type="button" class="btn btn-outline-secondary w-100 fw-bold"
                onclick="window.history.back()">Kembali</button>
            <button type="submit" class="btn btn-primary w-100 fw-bold">Simpan Perubahan</button>
        </div>
    </form>

@endsection
