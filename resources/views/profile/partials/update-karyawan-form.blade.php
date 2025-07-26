<section>
    <form method="POST" action="{{ route('karyawan.update', $karyawan->id) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <!-- NIK -->
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">NIK</label>
            <input type="text" name="nik" value="{{ old('nik', $karyawan->nik) }}" maxlength="16"
                class="mt-1 block w-full rounded-md border-gray-300" required>
        </div>

        <!-- Nama -->
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Nama</label>
            <input type="text" name="nama" value="{{ old('nama', $karyawan->nama) }}"
                class="mt-1 block w-full rounded-md border-gray-300" required>
        </div>

        <!-- Email -->
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Email</label>
            <input type="email" name="email" value="{{ old('email', $karyawan->email) }}"
                class="mt-1 block w-full rounded-md border-gray-300" required>
        </div>

        <!-- No HP -->
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">No HP</label>
            <input type="text" name="no_hp" value="{{ old('no_hp', $karyawan->no_hp) }}"
                class="mt-1 block w-full rounded-md border-gray-300">
        </div>

        <!-- Alamat -->
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Alamat</label>
            <textarea name="alamat" rows="3" class="mt-1 block w-full rounded-md border-gray-300">{{ old('alamat', $karyawan->alamat) }}</textarea>
        </div>

        <!-- Tanggal Lahir -->
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Tanggal Lahir</label>
            <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', $karyawan->tanggal_lahir) }}"
                class="mt-1 block w-full rounded-md border-gray-300">
        </div>

        <!-- Jenis Kelamin -->
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Jenis Kelamin</label>
            <select name="jenis_kelamin" class="mt-1 block w-full rounded-md border-gray-300">
                <option value="L" {{ old('jenis_kelamin', $karyawan->jenis_kelamin) == 'L' ? 'selected' : '' }}>
                    Laki-laki</option>
                <option value="P" {{ old('jenis_kelamin', $karyawan->jenis_kelamin) == 'P' ? 'selected' : '' }}>
                    Perempuan</option>
            </select>
        </div>

        <!-- Agama -->
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Agama</label>
            <input type="text" name="agama" value="{{ old('agama', $karyawan->agama) }}"
                class="mt-1 block w-full rounded-md border-gray-300">
        </div>

        <!-- Foto -->
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Foto</label>
            <input type="file" name="foto" class="mt-1 block w-full rounded-md border-gray-300">
            @if ($karyawan->foto)
                <img src="{{ asset('storage/' . $karyawan->foto) }}" class="mt-2 h-20" alt="Foto Karyawan">
            @endif
        </div>

        <!-- Slip Gaji -->
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">File Slip Gaji</label>
            <input type="file" name="file_slip_gaji" class="mt-1 block w-full rounded-md border-gray-300">
            @if ($karyawan->file_slip_gaji)
                <a href="{{ asset('storage/' . $karyawan->file_slip_gaji) }}" target="_blank"
                    class="text-sm text-blue-500 underline">Lihat Slip Gaji</a>
            @endif
        </div>

        <!-- Pendidikan -->
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Pendidikan Terakhir</label>
            <select name="id_pendidikan" class="mt-1 block w-full rounded-md border-gray-300">
                @foreach ($pendidikans as $item)
                    <option value="{{ $item->id }}"
                        {{ old('id_pendidikan', $karyawan->id_pendidikan) == $item->id ? 'selected' : '' }}>
                        {{ $item->nama }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Status Pernikahan -->
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Status Pernikahan</label>
            <select name="id_status_pernikahan" class="mt-1 block w-full rounded-md border-gray-300">
                @foreach ($statusPernikahans as $item)
                    <option value="{{ $item->id }}"
                        {{ old('id_status_pernikahan', $karyawan->id_status_pernikahan) == $item->id ? 'selected' : '' }}>
                        {{ $item->nama }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- No BPJS TK -->
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">No BPJS TK</label>
            <input type="text" name="no_bpjs_tk" value="{{ old('no_bpjs_tk', $karyawan->no_bpjs_tk) }}"
                class="mt-1 block w-full rounded-md border-gray-300">
        </div>

        <!-- No BPJS Kesehatan -->
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">No BPJS Kesehatan</label>
            <input type="text" name="no_bpjs_kes" value="{{ old('no_bpjs_kes', $karyawan->no_bpjs_kes) }}"
                class="mt-1 block w-full rounded-md border-gray-300">
        </div>

        <!-- No Rekening -->
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">No Rekening</label>
            <input type="text" name="no_rekening" value="{{ old('no_rekening', $karyawan->no_rekening) }}"
                class="mt-1 block w-full rounded-md border-gray-300">
        </div>

        <!-- Tanggal Masuk -->
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Tanggal Masuk</label>
            <input type="date" name="tanggal_masuk" value="{{ old('tanggal_masuk', $karyawan->tanggal_masuk) }}"
                class="mt-1 block w-full rounded-md border-gray-300">
        </div>

        <!-- Status Aktif -->
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Status Aktif</label>
            <select name="is_active" class="mt-1 block w-full rounded-md border-gray-300">
                <option value="1" {{ old('is_active', $karyawan->is_active) ? 'selected' : '' }}>Aktif</option>
                <option value="0" {{ old('is_active', $karyawan->is_active) == 0 ? 'selected' : '' }}>Nonaktif
                </option>
            </select>
        </div>

        <!-- Submit -->
        <div class="mt-6">
            <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md">Simpan Perubahan</button>
        </div>
    </form>

</section>
