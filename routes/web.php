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
use App\Models\KegiatanTahunan;
use App\Models\ProgramUnggulan;
use App\Models\ProgramSemester;
use Illuminate\Support\Facades\Route;
use Barryvdh\DomPDF\Facade\PDF;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\FieldTripController;
use App\Models\Ekstrakurikuler;
// use App\Models\KomiteSekolah;
// use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Response;

// use PDF;
use Illuminate\Support\Facades\Storage;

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

Route::get('/sd/beranda/beranda', function () {
    return view('sd.beranda.beranda');
});

Route::get('/sd/sambutanKepsek/sambutan-kepsek', function () {
    return view('sd.sambutanKepsek.sambutan-kepsek');
});

Route::get('/sd/profile/visi-misi-tujuan', function () {
    return view('sd.profile.visi-misi-tujuan');
});

Route::get('/sd/profile/data-sekolah', [FasilitasController::class, 'data']);
// Route::get('/sd/profile/data-sekolah', function () {
//     return view('sd.profile.data-sekolah', [FasilitasController::class, 'data']);
// });

Route::get('/sd/profile/info-pendidik', function () {
    return view('sd.profile.info-pendidik', [
        'data' => Guru::get()
    ]);
});

Route::get('/sd/profile/info-tenaga-pendidik', function () {
    return view('sd.profile.info-tenaga-pendidik', [
        'data' => TenagaKependidikan::get()
    ]);
});

Route::get('/komite-sekolah', function () {
    return view('komite-sekolah', [
        // 'data' => KomiteSekolah::get()
    ]);
});

Route::get('/sd/programsekolah/kegiatan-tahunan', function () {
    return view('sd.programsekolah.kegiatan-tahunan', [
        'data' => KegiatanTahunan::get()
    ]);
});

Route::get('/sd/programsekolah/kegiatan-unggulan', function () {
    return view('sd.programsekolah.kegiatan-unggulan', [
        'data' => ProgramUnggulan::get()
    ]);
});

Route::get('/sd/programsekolah/program-semester', function () {
    return view('sd.programsekolah.program-semester', [
        'data' => ProgramSemester::get()
    ]);
});

Route::get('/sd/programsekolah/ekskul', function () {
    return view('sd.programsekolah.ekskul', [
        'data' => Ekstrakurikuler::get()
    ]);
});

Route::get('/sd/informasi/fasilitas-sekolah',  [FasilitasController::class, 'index']);

Route::get('/sd/informasi/kegiatan-terdekat', function () {
    return view('sd.informasi.kegiatan-terdekat', [
        'data' => KegiatanTerdekat::get()
    ]);
});

Route::get('/sd/informasi/kegiatan-luar', function () {
    return view('sd.informasi.kegiatan-luar', [
        'data' => KegiatanLuar::get()
    ]);
});

Route::get('/sd/informasi/alumni', function () {
    return view('sd.informasi.alumni', [
        'data' => Alumni::get()
    ]);
});

Route::get('/sd/kurikulum/kurikulum-kelas-1', function () {
    return view('sd.kurikulum.kurikulum-kelas-1', [
        'data' => KurikulumKelasSatu::get()
    ]);
});

Route::get('/sd/kurikulum/kurikulum-kelas-2', function () {
    return view('sd.kurikulum.kurikulum-kelas-2', [
        'data' => KurikulumKelasDua::get()
    ]);
});

Route::get('/sd/kurikulum/kurikulum-kelas-3', function () {
    return view('sd.kurikulum.kurikulum-kelas-3', [
        'data' => KurikulumKelasTiga::get()
    ]);
});

Route::get('/sd/kurikulum/kurikulum-kelas-4', function () {
    return view('sd.kurikulum.kurikulum-kelas-4', [
        'data' => KurikulumKelasEmpat::get()
    ]);
});
Route::get('/sd/kurikulum/kurikulum-kelas-5', function () {
    return view('sd.kurikulum.kurikulum-kelas-5', [
        'data' => KurikulumKelasLima::get()
    ]);
});

Route::get('/sd/kurikulum/kurikulum-kelas-6', function () {
    return view('sd.kurikulum.kurikulum-kelas-6', [
        'data' => KurikulumKelasEnam::get()
    ]);
});

Route::get('/sd/kurikulum/kalender-akademik', function () {
    $data = KalenderAkademik::where('is_active', 1)->first();
    // dd($data);
    $filename = $data->kalender;
    $path = storage_path('app/public/' . $filename);

    return Response::make(file_get_contents($path), 200, [
        'Content-Type' => 'application/pdf',
        'Content-Disposition' => 'inline; filename="' . basename($path) . '"'
    ]);
});

// Route::get('/sd/kesiswaan/tata-tertib-peserta-didik', function () {
//     $data = TataTertib::get()->first();
//     $filename = $data->dokumen;
//     $path = storage_path('app/public/' . $filename);

//     return Response::make(file_get_contents($path), 200, [
//         'Content-Type' => 'application/pdf',
//         'Content-Disposition' => 'inline; filename="' . basename($path) . '"'
//     ]);
// });

Route::get('/sd/kesiswaan/tata-tertib-peserta-didik', function () {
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


Route::get('/sd/kesiswaan/program-kesiswaan', function () {
    return view('sd.kesiswaan.program-kesiswaan');
});

Route::get('/sd/kesiswaan/inpresik', function () {
    return view('sd.kesiswaan.inpresik');
});

Route::get('/sd/gallery/gallery', [FieldTripController::class, 'index']);

Route::get('/sd/kontak/kontak', function () {
    return view('sd.kontak.kontak');
});

// PPDB
Route::get('/sd/ppdb/informasi', function () {
    return view('sd.ppdb.informasi', [
        'data' => InformasiPpdb::get()
    ]);
});

<<<<<<< Updated upstream
Route::get('/yayasan/ppdb/form-online', function () {
    return view('yayasan.ppdb.form-online');
});

=======
Route::resource('/sd/ppdb/form-online', PenerimaanPpdbController::class);
>>>>>>> Stashed changes

Route::get('/sd/ppdb/pengumuman', function () {
    return view('sd.ppdb.pengumuman', [
        'data' => SkPenerimaanPpdb::get()
    ]);
});

Route::get('/sd/ppdb/ppdb-online', function () {
    return view('sd.ppdb.ppdb-online');
});
// PPDB

Route::get('/sd/kesiswaan/daftar-peserta-didik', function () {
    return view('sd.kesiswaan.daftar-peserta-didik', [
        'data' => PesertaDidik::get()
    ]);
});

Route::post('/sd/kontak/pesan', function (Request $request) {
    $data = [
        'nama'  => $request['nama'],
        'email' => $request['email'],
        'judul' => $request['judul'],
        'pesan' => $request['pesan'],
    ];

    Pesan::create($data);
    return redirect('/sd/kontak/kontak')->with('success', 'Pesan berhasil dikirimkan.');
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
