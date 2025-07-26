@extends('layouts.app')

@section('content')
    <div class="title-group mb-3">
        <h1 class="h2 mb-0">Bagaimana kami bisa membantu?</h1>
    </div>

    <div class="row my-12">
        <div class="col-lg-7 col-12">
            {{-- <div class="custom-block bg-white">
                    <form class="custom-form search-form" action="#" method="post" role="form">
                        <div class="row">
                            <div class="col-lg-12 mb-2">
                                <h6>Cari topik bantuan</h6>
                            </div>

                            <div class="col-lg-8 col-md-8 col-12">
                                <input class="form-control mb-lg-0 mb-md-0" name="search" type="text"
                                    placeholder="Cari..." aria-label="Search">
                            </div>

                            <div class="col-lg-4 col-md-4 col-12">
                                <button type="submit" class="form-control">
                                    Cari
                                </button>
                            </div>
                        </div>
                    </form>
                </div> --}}

            <div class="custom-block custom-block-faq">
                <h5 class="mb-4">Pertanyaan yang Sering Diajukan</h5>

                <strong class="d-block mb-2">Bagaimana cara mengubah profil saya?</strong>
                <p>Buka menu <strong>Profil</strong> dari dropdown pengguna di pojok kanan atas. Klik tombol <em>Edit
                        Profil</em>, ubah data yang diperlukan, lalu tekan <em>Simpan</em>.</p>

                <strong class="d-block mt-3 mb-2">Bagaimana cara mengganti password?</strong>
                <p>Masuk ke halaman <strong>Profil</strong>, lalu pilih tab <em>Ganti Password</em>. Masukkan password
                    lama dan password baru, kemudian simpan perubahan.</p>

                <strong class="d-block mt-3 mb-2">Bagaimana cara mengedit data karyawan?</strong>
                <p>Buka menu <strong>Pengaturan</strong> di dropdown pengguna, pilih karyawan yang ingin diedit, lalu
                    tekan <em>Edit</em>. Setelah melakukan perubahan, klik <em>Simpan</em>.</p>

                <strong class="d-block mt-3 mb-2">Bagaimana cara membuat laporan?</strong>
                <p>Masuk ke menu <strong>Pelaporan</strong> di sidebar. Klik tombol <em>Buat Pengaduan</em>, isi
                    formulir pelaporan, unggah foto (jika ada), dan klik <em>Simpan</em>.</p>

                <strong class="d-block mt-3 mb-2">Bagaimana cara mengedit laporan yang sudah dikirim?</strong>
                <p>Pada daftar laporan, klik tombol <em>Edit</em> di samping laporan yang ingin diubah. Ubah informasi
                    yang diperlukan lalu klik <em>Update</em>.</p>

                <strong class="d-block mt-3 mb-2">Bagaimana cara melihat notifikasi laporan?</strong>
                <p>Klik ikon <i class="bi-bell"></i> lonceng di kanan atas. Di sana Anda bisa melihat status terbaru
                    dari laporan yang Anda kirim.</p>

                <strong class="d-block mt-3 mb-2">Bagaimana cara melakukan absensi?</strong>
                <p>Pergi ke menu <strong>Absensi</strong> di sidebar. Klik <em>Absen Masuk</em> saat mulai bekerja dan
                    <em>Absen Keluar</em> saat selesai. Pastikan GPS aktif jika sistem memerlukannya.
                </p>
            </div>
        </div>

        <div class="col-lg-5 col-12">
            <div class="custom-block custom-block-contact">
                <h6 class="mb-4">Masih butuh bantuan lainnya?</h6>

                <p>
                    <strong>Hubungi kami:</strong>
                    <a href="tel:6281234567890" class="ms-2">
                        (+62) 852-1640-6789
                    </a>
                </p>

                <a href="https://wa.me/6285216406789" target="_blank" class="btn custom-btn custom-btn-bg-white mt-3">
                    Chat dengan tim kami
                </a>

            </div>
        </div>
    </div>
@endsection
