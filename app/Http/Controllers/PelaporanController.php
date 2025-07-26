<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use Illuminate\Http\Request;
use App\Models\PengaduanFoto;
use App\Models\PengaduanJenis;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class PelaporanController extends Controller
{
    public function exportAll(Request $request)
    {
        $startDate = $request->query('start_date');
        $endDate = $request->query('end_date');
        $jenis_pengaduan = $request->query('jenis_pengaduan');
        $nama_karyawan = $request->query('karyawan');
        $nama_kantor = $request->query('kantor');

        $query = Pengaduan::with(['karyawan.kantor', 'jenis_pengaduan', 'relasifoto']);

        if ($startDate && $endDate) {
            $query->whereBetween('tgl_pengaduan', [$startDate, $endDate]);
        }

        if ($jenis_pengaduan) {
            $query->whereHas('jenis_pengaduan', function ($q) use ($jenis_pengaduan) {
                $q->where('nama', $jenis_pengaduan);
            });
        }

        if ($nama_karyawan) {
            $query->whereHas('karyawan', function ($q) use ($nama_karyawan) {
                $q->where('nama', $nama_karyawan);
            });
        }

        if ($nama_kantor) {
            $query->whereHas('karyawan.kantor', function ($q) use ($nama_kantor) {
                $q->where('nama', $nama_kantor);
            });
        }

        $pengaduan = $query->orderBy('tgl_pengaduan', 'asc')
            // ->take(30)
            ->get();

        $pdf = Pdf::loadView('pages.pelaporan.print.exportpdf', [
            'pengaduan' => $pengaduan,
            'start_date' => $startDate,
            'end_date' => $endDate,
        ])
            ->setPaper('A4', 'landscape');;

        return $pdf->download('pelaporan.pdf');
    }
    public function hapusFoto($id)
    {
        $foto = PengaduanFoto::findOrFail($id); // Sesuaikan model
        if (file_exists(public_path('storage/' . $foto->foto))) {
            unlink(public_path('storage/' . $foto->foto));
        }
        $foto->delete();

        return back()->with('success', 'Foto berhasil dihapus');
    }

    public function show($id)
    {
        $data = Pengaduan::with('jenis_pengaduan', 'relasifoto', 'karyawan')->findOrFail($id);
        return view('pages.pelaporan.show', compact('data'));
    }

    // public function hapusFoto($id)
    // {
    //     $foto = PengaduanFoto::findOrFail($id);

    //     // Ambil path lengkap ke file
    //     $filePath = public_path($foto->foto); // karena isinya 'pengaduan_fotos/xxx.jpg'

    //     // Hapus file dari folder publik (jika ada)
    //     if (File::exists($filePath)) {
    //         File::delete($filePath);
    //     }

    //     // Hapus data dari DB
    //     $foto->delete();

    //     return back()->with('success', 'Foto berhasil dihapus.');
    // }


    public function index()
    {
        $karyawan = Auth::user()?->karyawan;

        if (!$karyawan) {
            abort(403, 'Karyawan tidak ditemukan.');
        }

        $data = Pengaduan::with(['jenis_pengaduan', 'relasifoto'])
            ->where('id_karyawan', $karyawan->id)
            ->latest()
            ->get();

        return view('pages.pelaporan.index', compact('data'));
    }

    public function search(Request $request)
    {
        $karyawan = Auth::user()?->karyawan;

        if (!$karyawan) {
            abort(403, 'Karyawan tidak ditemukan.');
        }

        $query = Pengaduan::with(['relasifoto', 'karyawan', 'jenis_pengaduan'])
            ->where('id_karyawan', $karyawan->id); // 👈 batasi hanya milik user login

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                    ->orWhere('deskripsi', 'like', "%{$search}%")
                    ->orWhere('lokasi', 'like', "%{$search}%");
            });
        }

        $data = $query->latest()->get();

        return view('pages.pelaporan.index', compact('data'));
    }


    public function create()
    {
        $jenis = \App\Models\PengaduanJenis::all();

        // Format nomor pengaduan
        $tanggal = now()->format('dmY');
        $count = \App\Models\Pengaduan::whereDate('created_at', now())->count() + 1;
        $nomorUrut = str_pad($count, 4, '0', STR_PAD_LEFT);
        $no_pengaduan = 'P-' . $tanggal . '-' . $nomorUrut;

        return view('pages.pelaporan.create', compact('jenis', 'no_pengaduan', 'tanggal'));
    }

    public function store(Request $request)
    {
        $karyawan = Auth::user()?->karyawan;

        if (!$karyawan) {
            abort(403, 'Karyawan tidak ditemukan.');
        }

        $request->validate([
            'no_pengaduan' => 'required|unique:pengaduan,no_pengaduan',
            'tgl_pengaduan' => 'required|date',
            'judul' => 'required',
            'deskripsi' => 'required',
            'lokasi' => 'required',
            'id_jns_pengaduan' => 'required|exists:pengaduan_jenis,id',
            'id_karyawan' => 'required|exists:karyawan,id',
            'fotos.*' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ], [
            'no_pengaduan.required' => 'Nomor pengaduan wajib diisi.',
            'no_pengaduan.unique' => 'Nomor pengaduan sudah digunakan.',

            'tgl_pengaduan.required' => 'Tanggal pengaduan wajib diisi.',
            'tgl_pengaduan.date' => 'Format tanggal pengaduan tidak valid.',

            'judul.required' => 'Judul pengaduan wajib diisi.',
            'deskripsi.required' => 'Deskripsi pengaduan wajib diisi.',
            'lokasi.required' => 'Lokasi kejadian wajib diisi.',

            'id_jns_pengaduan.required' => 'Jenis pengaduan wajib dipilih.',
            'id_jns_pengaduan.exists' => 'Jenis pengaduan tidak ditemukan.',

            'id_karyawan.required' => 'Pelapor (karyawan) wajib dipilih.',
            'id_karyawan.exists' => 'Data karyawan tidak ditemukan.',

            'fotos.*.image' => 'Setiap file foto harus berupa gambar.',
            'fotos.*.mimes' => 'Format foto harus jpeg, png, atau jpg.',
            'fotos.*.max' => 'Ukuran foto maksimal 2MB per file.',
        ]);


        $pengaduan = Pengaduan::create([
            'id_karyawan' => $karyawan->id,
            'no_pengaduan' => $request->no_pengaduan,
            'tgl_pengaduan' => $request->tgl_pengaduan,
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'lokasi' => $request->lokasi,
            'id_jns_pengaduan' => $request->id_jns_pengaduan,
            'status' => 'Baru', // 👈 Default diisi di sini
        ]);

        if ($request->hasFile('fotos')) {
            foreach ($request->file('fotos') as $file) {
                $filename = uniqid() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('storage/pengaduan_fotos'), $filename);

                $pengaduan->relasifoto()->create([
                    'foto' => 'pengaduan_fotos/' . $filename
                ]);
            }
        }

        return redirect()->route('pelaporan.index')->with('success', 'Data pengaduan berhasil disimpan.');
    }

    public function edit($id)
    {
        $data = Pengaduan::with('relasifoto')->findOrFail($id);
        $jenis = PengaduanJenis::all();
        $no_pengaduan = $data->no_pengaduan;
        return view('pages.pelaporan.edit', compact('data', 'jenis', 'no_pengaduan'));
    }

    public function update(Request $request, $id)
    {
        $karyawan = Auth::user()?->karyawan;
        $pengaduan = Pengaduan::where('id', $id)->where('id_karyawan', $karyawan->id)->firstOrFail();

        $request->validate([
            'no_pengaduan' => 'required|unique:pengaduan,no_pengaduan,' . $pengaduan->id,
            'tgl_pengaduan' => 'required|date',
            'judul' => 'required',
            'deskripsi' => 'required',
            'lokasi' => 'required',
            'id_jns_pengaduan' => 'required|exists:pengaduan_jenis,id',

            'fotos.*' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $pengaduan->update([
            'no_pengaduan' => $request->no_pengaduan,
            'tgl_pengaduan' => $request->tgl_pengaduan,
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'lokasi' => $request->lokasi,
            'id_jns_pengaduan' => $request->id_jns_pengaduan,
            'id_karyawan' => $request->id_karyawan,

        ]);

        if ($request->hasFile('fotos')) {
            foreach ($request->file('fotos') as $file) {
                $filename = uniqid() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('storage/pengaduan_fotos'), $filename);

                $pengaduan->relasifoto()->create([
                    'foto' => 'pengaduan_fotos/' . $filename
                ]);
            }
        }

        return redirect()->route('pelaporan.index')->with('success', 'Data pengaduan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $pengaduan = Pengaduan::findOrFail($id);

        if ($pengaduan->status !== 'Baru') {
            return redirect()->route('pelaporan.index')
                ->with('error', 'Data tidak bisa dihapus karena sudah diproses.');
        }

        // Hapus relasi foto jika ada
        if ($pengaduan->relasifoto()->count()) {
            foreach ($pengaduan->relasifoto as $foto) {
                if ($foto->foto && Storage::exists('public/' . $foto->foto)) {
                    Storage::delete('public/' . $foto->foto);
                }
                $foto->delete();
            }
        }

        $pengaduan->delete();

        return redirect()->route('pelaporan.index')
            ->with('success', 'Data pengaduan berhasil dihapus.');
    }
}
