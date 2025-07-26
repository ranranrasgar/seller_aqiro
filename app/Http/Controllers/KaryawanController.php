<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use Inertia\Response;
use App\Models\Karyawan;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class KaryawanController extends Controller
{

    public function exportPdf(Request $request)
    {
        $kantor = $request->query('id_kantor');
        $kota = $request->query('kota');
        $kelamin = $request->query('jenis_kelamin');

        // dd(request()->all());
        // exit;

        $karyawans = Karyawan::with(['user', 'kantor', 'pendidikan', 'status_pernikahan'])
            ->when($kantor, function ($query) use ($kantor) {
                $query->whereHas('kantor', function ($q) use ($kantor) {
                    $q->where('nama', $kantor);
                });
            })
            ->when($kota, function ($query) use ($kota) {
                $query->whereHas('kantor', function ($q) use ($kota) {
                    $q->where('kota', $kota);
                });
            })
            ->when($kelamin, function ($query) use ($kelamin) {
                $query->where('jenis_kelamin', $kelamin);
            })
            ->limit(100)
            ->get();

        $pdf = Pdf::loadView('pages.karyawan.print.exportpdf', compact('karyawans'))
            ->setPaper('A4', 'landscape');

        return $pdf->download('data_karyawan.pdf');
    }

    public function slipGaji()
    {
        // Ambil user yang sedang login
        $user = Auth::user();

        // Ambil data karyawan terkait user tersebut
        $karyawan = Karyawan::where('id_user', $user->id)
            ->whereNotNull('file_slip_gaji')
            ->first();

        // Kirim data sebagai array agar tetap bisa digunakan di view (loop)
        return view('pages.penggajian.index', [
            'karyawans' => $karyawan ? [$karyawan] : []
        ]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit()
    {
        $user = Auth::user();
        $karyawan = $user->karyawan;

        if (!$karyawan) {
            abort(404, 'Data karyawan tidak ditemukan.');
        }

        return view('pages.karyawan.edit', [
            'user' => $user,
            'karyawan' => $karyawan,
            'jabatans' => \App\Models\Jabatan::all(),
            'statusPernikahan' => \App\Models\StatusPernikahan::all(),
            'pendidikan' => \App\Models\Pendidikan::all(),
            'kantor' => \App\Models\Kantor::all(),
        ]);
    }


    /**
     * Update the specified resource in storage.
     */ public function update(Request $request)
    {
        $user = Auth::user();
        $karyawan = $user->karyawan;

        $request->validate([
            'nik' => 'required|size:16|unique:karyawan,nik,' . $karyawan->id,
            'nama' => 'required|string|max:100',
            'email' => 'required|email|unique:karyawan,email,' . $karyawan->id,
            'no_hp' => 'nullable|string|max:100',
            'alamat' => 'nullable|string',
            'tanggal_lahir' => 'nullable|date',
            'jenis_kelamin' => 'nullable|in:L,P',
            'agama' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->except('foto');

        // Jika ada file foto baru
        if ($request->hasFile('foto')) {
            // Hapus file lama jika ada
            if ($karyawan->foto && Storage::disk('public')->exists($karyawan->foto)) {
                Storage::disk('public')->delete($karyawan->foto);
            }

            // Simpan file baru
            $path = $request->file('foto')->store('karyawan_fotos', 'public');
            $data['foto'] = $path;
        }

        $karyawan->update($data);

        return redirect()->route('karyawan.edit')->with('status', 'karyawan-updated');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
