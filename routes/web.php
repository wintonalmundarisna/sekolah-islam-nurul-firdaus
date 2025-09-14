<?php

use App\Http\Controllers\FasilitasController;
use App\Models\FieldTrip;
use App\Models\SkPenerimaanPpdb;
use App\Models\Guru;
use App\Models\Pesan;
use App\Models\KalenderAkademik;
use App\Models\InformasiPpdb;
use App\Models\TataTertib;
use App\Models\Workshop;
use App\Models\Parenting;
use App\Models\KurikulumKelasSatu;
use App\Models\KurikulumKelasDua;
use App\Models\KurikulumKelasTiga;
use App\Models\KurikulumKelasEmpat;
use App\Models\KurikulumKelasLima;
use App\Models\KurikulumKelasEnam;
use App\Models\TenagaKependidikan;
use App\Models\Fasilitas;
use App\Models\KegiatanLuar;
use App\Models\KegiatanTerdekat;
use App\Models\Alumni;
use App\Models\PesertaDidik;
use App\Models\PenerimaanPpdb;
use App\Models\KegiatanTahunan;
use App\Models\ProgramUnggulan;
use App\Models\ProgramSemester;
use Illuminate\Support\Facades\Route;
use Barryvdh\DomPDF\Facade\PDF;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\FieldTripController;
use App\Http\Controllers\PenerimaanPpdbController;
use App\Models\Ekstrakurikuler;
// use App\Models\KomiteSekolah;
use Illuminate\Support\Facades\Response;
// use PDF;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::redirect('/laravel/login', '/admin/login')->name('login');

Route::get('/', function () {
    return view('index');
});

Route::get('/yayasan/beranda/beranda', function () {
    return view('yayasan.beranda.beranda');
});

Route::get('/yayasan/sambutanKepsek/sambutan-kepsek', function () {
    return view('yayasan.sambutanKepsek.sambutan-kepsek');
});

Route::get('/yayasan/profile/visi-misi-tujuan', function () {
    return view('yayasan.profile.visi-misi-tujuan');
});

Route::get('/yayasan/profile/data-sekolah', [FasilitasController::class, 'data']);
// Route::get('/yayasan/profile/data-sekolah', function () {
//     return view('yayasan.profile.data-sekolah', [FasilitasController::class, 'data']);
// });

Route::get('/yayasan/profile/info-pendidik', function () {
    return view('yayasan.profile.info-pendidik', [
        'data' => Guru::get()
    ]);
});

Route::get('/yayasan/profile/info-tenaga-pendidik', function () {
    return view('yayasan.profile.info-tenaga-pendidik', [
        'data' => TenagaKependidikan::get()
    ]);
});

Route::get('/komite-sekolah', function () {
    return view('komite-sekolah', [
        // 'data' => KomiteSekolah::get()
    ]);
});

Route::get('/yayasan/programsekolah/kegiatan-tahunan', function () {
    return view('yayasan.programsekolah.kegiatan-tahunan', [
        'data' => KegiatanTahunan::get()
    ]);
});

Route::get('/yayasan/programsekolah/kegiatan-unggulan', function () {
    return view('yayasan.programsekolah.kegiatan-unggulan', [
        'data' => ProgramUnggulan::get()
    ]);
});

Route::get('/yayasan/programsekolah/program-semester', function () {
    return view('yayasan.programsekolah.program-semester', [
        'data' => ProgramSemester::get()
    ]);
});

Route::get('/yayasan/programsekolah/ekskul', function () {
    return view('yayasan.programsekolah.ekskul', [
        'data' => Ekstrakurikuler::get()
    ]);
});

Route::get('/yayasan/informasi/fasilitas-sekolah',  [FasilitasController::class, 'index']);

Route::get('/yayasan/informasi/kegiatan-terdekat', function () {
    return view('yayasan.informasi.kegiatan-terdekat', [
        'data' => KegiatanTerdekat::get()
    ]);
});

Route::get('/yayasan/informasi/kegiatan-luar', function () {
    return view('yayasan.informasi.kegiatan-luar', [
        'data' => KegiatanLuar::get()
    ]);
});

Route::get('/yayasan/informasi/alumni', function () {
    return view('yayasan.informasi.alumni', [
        'data' => Alumni::get()
    ]);
});

Route::get('/yayasan/kurikulum/kurikulum-kelas-1', function () {
    return view('yayasan.kurikulum.kurikulum-kelas-1', [
        'data' => KurikulumKelasSatu::get()
    ]);
});

Route::get('/yayasan/kurikulum/kurikulum-kelas-2', function () {
    return view('yayasan.kurikulum.kurikulum-kelas-2', [
        'data' => KurikulumKelasDua::get()
    ]);
});

Route::get('/yayasan/kurikulum/kurikulum-kelas-3', function () {
    return view('yayasan.kurikulum.kurikulum-kelas-3', [
        'data' => KurikulumKelasTiga::get()
    ]);
});

Route::get('/yayasan/kurikulum/kurikulum-kelas-4', function () {
    return view('yayasan.kurikulum.kurikulum-kelas-4', [
        'data' => KurikulumKelasEmpat::get()
    ]);
});
Route::get('/yayasan/kurikulum/kurikulum-kelas-5', function () {
    return view('yayasan.kurikulum.kurikulum-kelas-5', [
        'data' => KurikulumKelasLima::get()
    ]);
});

Route::get('/yayasan/kurikulum/kurikulum-kelas-6', function () {
    return view('yayasan.kurikulum.kurikulum-kelas-6', [
        'data' => KurikulumKelasEnam::get()
    ]);
});

Route::get('/yayasan/kurikulum/kalender-akademik', function () {
    $data = KalenderAkademik::where('is_active', 1)->first();
    // dd($data);
    $filename = $data->kalender;
    $path = storage_path('app/public/' . $filename);

    return Response::make(file_get_contents($path), 200, [
        'Content-Type' => 'application/pdf',
        'Content-Disposition' => 'inline; filename="' . basename($path) . '"'
    ]);
});

// Route::get('/yayasan/kesiswaan/tata-tertib-peserta-didik', function () {
//     $data = TataTertib::get()->first();
//     $filename = $data->dokumen;
//     $path = storage_path('app/public/' . $filename);

//     return Response::make(file_get_contents($path), 200, [
//         'Content-Type' => 'application/pdf',
//         'Content-Disposition' => 'inline; filename="' . basename($path) . '"'
//     ]);
// });

Route::get('/yayasan/kesiswaan/tata-tertib-peserta-didik', function () {
    $data = TataTertib::first();

    if (!$data || !$data->dokumen) {
        return abort(404, 'Dokumen tidak ditemukan di database.');
    }

    $path = storage_path('app/public/' . $data->dokumen);

    if (!file_exists($path)) {
        return abort(404, 'File fisik tidak ditemukan di storage.');
    }

    return response()->file($path, [
        'Content-Type' => 'application/pdf',
        'Content-Disposition' => 'inline; filename="' . basename($path) . '"'
    ]);
});


Route::get('/yayasan/kesiswaan/program-kesiswaan', function () {
    return view('yayasan.kesiswaan.program-kesiswaan');
});

Route::get('/yayasan/kesiswaan/inpresik', function () {
    return view('yayasan.kesiswaan.inpresik');
});

Route::get('/yayasan/gallery/gallery', [FieldTripController::class, 'index']);

Route::get('/yayasan/kontak/kontak', function () {
    return view('yayasan.kontak.kontak');
});

// PPDB
Route::get('/yayasan/ppdb/informasi', function () {
    return view('yayasan.ppdb.informasi', [
        'data' => InformasiPpdb::get()
    ]);
});

Route::resource('/yayasan/ppdb/form-online', PenerimaanPpdbController::class);

Route::get('/yayasan/ppdb/pengumuman', function () {
    return view('yayasan.ppdb.pengumuman', [
        'data' => SkPenerimaanPpdb::get()
    ]);
});

Route::get('/yayasan/ppdb/ppdb-online', function () {
    return view('yayasan.ppdb.ppdb-online');
});
// PPDB

Route::get('/yayasan/kesiswaan/daftar-peserta-didik', function () {
    return view('yayasan.kesiswaan.daftar-peserta-didik', [
        'data' => PesertaDidik::get()
    ]);
});

Route::post('/yayasan/kontak/pesan', function (Request $request) {
    $data = [
        'nama'  => $request['nama'],
        'email' => $request['email'],
        'judul' => $request['judul'],
        'pesan' => $request['pesan'],
    ];

    Pesan::create($data);
    return redirect('/yayasan/kontak/kontak')->with('success', 'Pesan berhasil dikirimkan.');
});

Route::get('/show-pdf/{id}', function (Request $request, $id) {
    $data = SkPenerimaanPpdb::find($id);
    $filename = $data->surat_keputusan;
    $path = storage_path('app/public/' . $filename);

    return Response::make(file_get_contents($path), 200, [
        'Content-Type' => 'application/pdf',
        'Content-Disposition' => 'inline; filename="' . basename($path) . '"'
    ]);
});

// filament preview
// foto peserta
// Route::get('/preview/foto/{path}', function ($path) {
//     $decodedPath = urldecode($path); // penting kalau ada spasi atau karakter khusus

//     if (!Storage::disk('local')->exists($decodedPath)) {
//         abort(404);
//     }

//     return response()->file(storage_path('app/' . $decodedPath));
// })->where('path', '.*')->name('preview.foto');

// akte
// Route::get('/preview/akte/{filename}', function ($filename) {
//     $path = 'private/akte-peserta-didik/' . $filename;

//     if (!Storage::disk('local')->exists($path)) {
//         abort(404);
//     }

//     return response()->file(storage_path('app/' . $path));
// })->name('preview.akte');

// kk
// Route::get('/preview/kk/{filename}', function ($filename) {
//     $path = 'private/kk-peserta-didik/' . $filename;

//     if (!Storage::disk('local')->exists($path)) {
//         abort(404);
//     }

//     return response()->file(storage_path('app/' . $path));
// })->name('preview.kk');

// ktp
// Route::get('/preview/ktp/{filename}', function ($filename) {
//     $path = 'private/ortu-peserta-didik/' . $filename;

//     if (!Storage::disk('local')->exists($path)) {
//         abort(404);
//     }

//     return response()->file(storage_path('app/' . $path));
// })->name('preview.ktp');

Route::get('/preview/{jenis}/{filename}', function ($jenis, $filename) {
    $folderMap = [
        'foto' => 'private/foto-peserta-didik',
        'ktp'  => 'private/ortu-peserta-didik',
        'akte' => 'private/akte-peserta-didik',
        'kk'   => 'private/kk-peserta-didik',
    ];

    if (!array_key_exists($jenis, $folderMap)) {
        abort(404, 'Jenis file tidak dikenali');
    }

    $path = storage_path('app/' . $folderMap[$jenis] . '/' . $filename);
    $fallback = public_path('assets/default-teacher.jpg');

    return file_exists($path) && is_readable($path)
        ? response()->file($path)
        : response()->file($fallback);
})->name('preview.gambar');


// done
