<?php

namespace App\Http\Controllers;

use App\Models\PenerimaanPpdb;
use App\Models\InformasiPpdb;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Http\UploadedFile;

class PenerimaanPpdbController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $informasi = InformasiPpdb::where('judul_informasi', 'Pembukaan SPMB')->first();

        if ($informasi && $informasi->is_active == 1) {
            return view('sd.ppdb.form-online');
        } else {
            return abort(503, 'SPMB Ditutup');
        }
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
         // 1. Validasi input
         $validated = $request->validate([
            'nama' => 'required',
            'jk' => 'required',
            'sekolah-asal' => 'required',
            'tempat-lahir' => 'required',
            'tanggal-lahir' => 'required',
            'tinggi-badan' => 'required',
            'berat-badan' => 'required',
            'alamat' => 'required',
            'jenis-tinggal' => 'required',

            'nama-ayah' => 'required',
            'hp-ayah' => 'required',
            'jenjang-pendidikan-ayah' => 'required',
            'pekerjaan-ayah' => 'required',
            'penghasilan-ayah' => 'required',

            'nama-ibu' => 'required',
            'hp-ibu' => 'required',
            'jenjang-pendidikan-ibu' => 'required',
            'pekerjaan-ibu' => 'required',
            'penghasilan-ibu' => 'required',

            'nama-wali',
            'hp-wali',
            'jenjang-pendidikan-wali',
            'pekerjaan-wali',
            'penghasilan-wali',
            'foto' => 'image|max:5120', // kalau ada upload file 5 mb
            'foto-akte' => 'image|max:5120',
            'foto-kk' => 'image|max:5120',
            'foto-ktp-ayah' => 'image|max:5120',
            'foto-ktp-ibu' => 'image|max:5120',
            'foto-ktp-wali' => 'image|max:5120',
        ]);

        function generateSanitizedFilename(UploadedFile $file, string $namaPeserta, string $jenis): string
        {
            $prefix = substr(Str::uuid(), 0, 5);

            // Slug nama peserta didik
            $sanitizedNama = Str::slug($namaPeserta, '-');

            // Ambil ekstensi file
            $extension = $file->getClientOriginalExtension();

            // Format: uuid_jenis_nama.ext
            return "{$prefix}-{$jenis}-{$sanitizedNama}.{$extension}";
        }

        $namaPeserta = $request->input('nama'); // Pastikan nama tersedia di request

        // Mapping field => [jenis, folder, disk]
        $fileMappings = [
            // 'foto'         => ['foto', 'peserta-didik', 'public'],
            'foto'         => ['foto', 'private/foto-peserta-didik', 'local'],
            'foto-akte'    => ['akte', 'private/akte-peserta-didik', 'local'],
            'foto-kk'      => ['kk', 'private/kk-peserta-didik', 'local'],
            'foto-ktp-ayah'=> ['ktp-ayah', 'private/ortu-peserta-didik', 'local'],
            'foto-ktp-ibu' => ['ktp-ibu', 'private/ortu-peserta-didik', 'local'],
            'foto-ktp-wali' => ['ktp-wali', 'private/ortu-peserta-didik', 'local'],
        ];

        // Loop semua mapping
        foreach ($fileMappings as $field => [$jenis, $folder, $disk]) {
            if ($request->hasFile($field)) {
                $filename = generateSanitizedFilename($request->file($field), $namaPeserta, $jenis);
                $validated[$field] = $request->file($field)->storeAs($folder, $filename, $disk);
            }
        }

        // menambahkan ' ada no hp
        // Tambahin prefix '  kalau fieldnya ada
        foreach (['hp-ayah', 'hp-ibu', 'hp-wali'] as $field) {
            if (!empty($validated[$field])) {
                // Pastikan tidak double '
                $validated[$field] = ltrim($validated[$field]);
                if (!Str::startsWith($validated[$field], "'")) {
                    $validated[$field] = "' " . $validated[$field];
                }
            }
        }

        // Simpan ke database
        PenerimaanPpdb::create($validated);
        return redirect()->route('form-online.sd.index')->with('success', 'Peserta berhasil mendaftar!');
    }

    /**
     * Display the specified resource.
     */
    public function show(PenerimaanPpdb $penerimaanPpdb)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PenerimaanPpdb $penerimaanPpdb)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, PenerimaanPpdb $penerimaanPpdb)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PenerimaanPpdb $penerimaanPpdb)
    {
        //
    }
}

// done
