@php
    // Dapatkan data karyawan yang sedang login
    $karyawanLogin = Auth::user()?->karyawan;
@endphp

{{-- ID karyawan tetap dikirim ke server --}}
<input type="hidden" name="id_karyawan" value="{{ $karyawanLogin?->id }}">

<div class="mb-3">
    {{-- <label class="form-label">Nama Pelapor</label> --}}
    <input type="hidden" name="nama_pelapor" class="form-control" value="{{ $karyawanLogin?->nama }}" readonly>
</div>

<div class="mb-3">
    {{-- <label class="form-label">No. Laporan</label> --}}
    <input type="hidden" name="no_pengaduan" class="form-control" value="{{ $no_pengaduan }}" readonly required>
</div>

<div class="mb-3">
    {{-- <label class="form-label">Tanggal</label> --}}
    <input type="hidden" name="tgl_pengaduan" class="form-control"
        value="{{ old('tgl_pengaduan', isset($pengaduan->tgl_pengaduan) ? \Carbon\Carbon::parse($pengaduan->tgl_pengaduan)->format('Y-m-d\TH:i') : now()->format('Y-m-d\TH:i')) }}"
        required>

</div>

<div class="mb-3">
    <label class="form-label">Judul</label>
    <input type="text" name="judul" class="form-control" value="{{ old('judul', $pengaduan->judul ?? '') }}"
        required>
</div>

<div class="mb-3">
    <label class="form-label">Deskripsi</label>
    <textarea name="deskripsi" class="form-control" rows="4" required>{{ old('deskripsi', $pengaduan->deskripsi ?? '') }}</textarea>
</div>

<div class="mb-3">
    <label class="form-label">Jenis Pengaduan</label>
    <select name="id_jns_pengaduan" class="form-control" required>
        <option value="">-- Pilih Jenis --</option>
        @foreach ($jenis as $j)
            <option value="{{ $j->id }}"
                {{ old('id_jns_pengaduan', $pengaduan->id_jns_pengaduan ?? '') == $j->id ? 'selected' : '' }}>
                {{ $j->nama }}
            </option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label class="form-label">Lokasi</label>
    <input type="text" name="lokasi" class="form-control" value="{{ old('lokasi', $pengaduan->lokasi ?? '') }}">
</div>

{{-- <div class="mb-3">
    <label class="form-label">Foto Laporan</label>
    <input type="file" name="fotos[]" class="form-control" multiple accept="image/*" capture="environment">
    <small class="form-text text-muted">Bisa pilih lebih dari 1 foto.</small>
</div> --}}

<div class="mb-3">
    <label class="form-label">Foto Laporan</label>

    <!-- Input dari Kamera -->
    <input type="file" name="fotos[]" class="form-control mb-2" accept="image/*" capture="environment">
    <small class="form-text text-muted">Ambil langsung dari Kamera</small>

    <!-- Input dari Galeri -->
    <input type="file" name="fotos[]" class="form-control mt-2" accept="image/*" multiple>
    <small class="form-text text-muted">Atau pilih dari Galeri (bisa lebih dari 1)</small>
</div>

@if (isset($pengaduan) && $pengaduan->fotos)
    <div class="row">
        @foreach ($pengaduan->fotos as $foto)
            <div class="col-3 mb-2">
                <img src="{{ asset('storage/' . $foto->file_path) }}" class="img-fluid rounded border">
            </div>
        @endforeach
    </div>
@endif
