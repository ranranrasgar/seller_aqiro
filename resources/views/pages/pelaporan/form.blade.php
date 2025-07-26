@php
    $karyawanLogin = Auth::user()?->karyawan;
@endphp

{{-- Hidden Fields --}}
<input type="hidden" name="id_karyawan" value="{{ $karyawanLogin?->id }}">
<input type="hidden" name="nama_pelapor" value="{{ $karyawanLogin?->nama }}">
<input type="hidden" name="no_pengaduan" value="{{ $no_pengaduan }}">
<input type="hidden" name="tgl_pengaduan"
    value="{{ old('tgl_pengaduan', isset($pengaduan->tgl_pengaduan) ? \Carbon\Carbon::parse($pengaduan->tgl_pengaduan)->format('Y-m-d\TH:i') : now()->format('Y-m-d\TH:i')) }}">

{{-- Judul --}}
<div class="mb-3">
    <label class="form-label">Judul</label>
    <input type="text" name="judul" class="form-control" value="{{ old('judul', $pengaduan->judul ?? '') }}"
        required>
</div>

{{-- Deskripsi --}}
<div class="mb-3">
    <label class="form-label">Deskripsi</label>
    <textarea name="deskripsi" class="form-control" rows="3" required>{{ old('deskripsi', $pengaduan->deskripsi ?? '') }}</textarea>
</div>

{{-- Jenis Pengaduan --}}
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

{{-- Lokasi --}}
<div class="mb-3">
    <label class="form-label">Lokasi</label>
    <input type="text" name="lokasi" class="form-control" value="{{ old('lokasi', $pengaduan->lokasi ?? '') }}">
</div>
