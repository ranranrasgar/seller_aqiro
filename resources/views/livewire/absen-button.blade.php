{{-- custom-block-balance --}}
<div class="custom-block custom-block-balance bg-white w-100 mt-3" id="absen-box">
    <div class="d-flex align-items-center justify-content-between mt-2 mb-3">

        {{-- <h5 class="card-title mb-3">Absensi Hari Ini</h5> --}}

        @if ($statusAbsen === 'belum_masuk')
            {{-- Tombol pilihan status Absen --}}
            <div class="d-grid gap-2 w-100">
                <button wire:click.prevent="absen('h')" class="btn btn-success btn-absen">
                    <i class="bi bi-check-circle"></i> Absen Hadir
                </button>

                <button wire:click.prevent="absen('s')" class="btn btn-danger btn-absen">
                    <i class="bi bi-emoji-frown"></i> Absen Sakit
                </button>

                <button wire:click.prevent="absen('i')" class="btn btn-warning btn-absen">
                    <i class="bi bi-file-earmark-text"></i> Absen Izin
                </button>

                <button wire:click.prevent="absen('a')" class="btn btn-secondary btn-absen">
                    <i class="bi bi-x-circle"></i> Absen Alfa
                </button>
            </div>
        @elseif ($statusAbsen === 'masuk_belum_keluar')
            {{-- Tombol Absen Keluar --}}
            <button type="button" wire:click.prevent="absenKeluar" class="btn btn-warning w-100 btn-absen">
                <i class="bi bi-box-arrow-left"></i> Absen Keluar
            </button>
        @else
            {{-- Sudah Absen --}}
            <button type="button" class="btn btn-secondary w-100 btn-absen" disabled>
                <i class="bi bi-check-circle"></i> Sudah Absen
            </button>
        @endif

    </div>

    <div class="d-flex">
        <div>
            <small>Absen Terakhir</small>
            @php
                $statusMap = [
                    'h' => ['label' => 'Hadir', 'class' => 'badge bg-primary'],
                    's' => ['label' => 'Sakit', 'class' => 'badge bg-warning text-dark'],
                    'i' => ['label' => 'Izin', 'class' => 'badge bg-info text-dark'],
                    'a' => ['label' => 'Alfa', 'class' => 'badge bg-danger'],
                ];
            @endphp

            @if ($absenTerakhir)
                @php
                    $status = $statusMap[$absenTerakhir->status] ?? [
                        'label' => 'Tidak Diketahui',
                        'class' => 'badge bg-secondary',
                    ];
                @endphp
                <div class="{{ $status['class'] }}">{{ $status['label'] }}
                </div> <br>
                <small>{{ \Carbon\Carbon::parse($absenTerakhir->tgl_masuk)->format('d/m/Y H:i') }} / </small>
                <small>{{ \Carbon\Carbon::parse($absenTerakhir->tgl_keluar)->format('H:i') }}</small>
            @else
                <div class="badge bg-secondary">Belum Absen</div>
            @endif
        </div>
    </div>

</div>

{{-- <div class="custom-block custom-block-balance bg-white w-100 mt-4" id="absen-box">
    <div class="d-flex align-items-center justify-content-between mt-3 mb-3">
        @if ($statusAbsen === 'belum_masuk')
            <button type="button" wire:click.prevent="absenMasuk" class="btn btn-success">
                <i class="bi bi-box-arrow-in-right"></i> Absen Masuk
            </button>
        @elseif($statusAbsen === 'masuk_belum_keluar')
            <button type="button" wire:click.prevent="absenKeluar" class="btn btn-warning">
                <i class="bi bi-box-arrow-left"></i> Absen Keluar
            </button>
        @else
            <button type="button" class="btn btn-secondary" disabled>
                <i class="bi bi-check-circle"></i> Sudah Absen
            </button>
        @endif
    </div>

    <div class="d-flex">
        <div>
            <small>Absen Terakhir</small>
            @if ($absenTerakhir)
                <p>{{ \Carbon\Carbon::parse($absenTerakhir->tgl_masuk)->format('d/m/Y H:i') }}</p>
            @else
                <p class="text-muted">Belum ada</p>
            @endif
        </div>
    </div>
</div> --}}
