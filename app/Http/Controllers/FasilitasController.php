<?php

namespace App\Http\Controllers;

use App\Models\Fasilitas;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreFasilitasRequest;
use App\Http\Requests\UpdateFasilitasRequest;
use App\Models\FasilitasTk;
use App\Models\PesertaDidik;
use App\Models\PesertaDidikTk;
use App\Models\Guru;
use App\Models\GuruTk;
use App\Models\TenagaKependidikan;
use App\Models\TenagaKependidikanTk;
use Illuminate\Http\Request;


class FasilitasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $kategori = $request->kategori;
        if ($request->kategori) {
            $data = Fasilitas::where('kategori', $kategori)->get();
        } else {
            $data = Fasilitas::get();
        }
        return view('sd.informasi.fasilitas-sekolah', [
            'data' => $data,
            'kategori' => $kategori,
        ]);
    }

    public function indextk(Request $request)
    {
        $kategori = $request->kategori;
        if ($request->kategori) {
            $data = FasilitasTk::where('kategori', $kategori)->get();
        } else {
            $data = FasilitasTk::get();
        }
        return view('tk.informasi.fasilitas-sekolah', [
            'data' => $data,
            'kategori' => $kategori,
        ]);
    }

    public function data()
    {
        $jmlSiswa = PesertaDidik::count();
        $laki = PesertaDidik::where('jk', 'Laki-laki')->count();
        $perempuan = PesertaDidik::where('jk', 'Perempuan')->count();

        $jmlGuru = Guru::count();
        $jmlTendik = TenagaKependidikan::count();
        $staff = $jmlGuru + $jmlTendik;

        $fasilitas = Fasilitas::all();

        return view('sd.profile.data-sekolah', [
            'staff' => $staff,
            'siswa_laki' => $laki,
            'siswa_perempuan' => $perempuan,
            'semua_siswa' => $jmlSiswa,
            'fasilitas' => $fasilitas,
        ]);
    }

    public function datatk()
    {
        $jmlSiswa = PesertaDidikTk::count();
        $laki = PesertaDidikTk::where('jk', 'Laki-laki')->count();
        $perempuan = PesertaDidikTk::where('jk', 'Perempuan')->count();

        $jmlGuru = GuruTk::count();
        $jmlTendik = TenagaKependidikanTk::count();
        $staff = $jmlGuru + $jmlTendik;

        $fasilitas = FasilitasTk::all();

        return view('tk.profile.data-sekolah', [
            'staff' => $staff,
            'siswa_laki' => $laki,
            'siswa_perempuan' => $perempuan,
            'semua_siswa' => $jmlSiswa,
            'fasilitas' => $fasilitas,
        ]);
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
    public function store(StoreFasilitasRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Fasilitas $fasilitas)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Fasilitas $fasilitas)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateFasilitasRequest $request, Fasilitas $fasilitas)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Fasilitas $fasilitas)
    {
        //
    }
}
