<?php

use App\Http\Controllers\FasilitasController;
use App\Models\FieldTrip;
use App\Models\SkPenerimaanPpdb;
use App\Models\Guru;
use App\Models\Pesan;
use App\Models\PesanTk;
use App\Models\KalenderAkademik;
use App\Models\InformasiPpdb;
use App\Models\InformasiPpdbTk;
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
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\PenerimaanPpdbController;
use App\Http\Controllers\PenerimaanPpdbTkController;
use App\Models\AlumniTk;
use App\Models\Ekstrakurikuler;
use App\Models\EkstrakurikulerTk;
use App\Models\GuruTk;
use App\Models\KalenderAkademikTk;
use App\Models\KegiatanLuarTk;
use App\Models\KegiatanTahunanTk;
use App\Models\KegiatanTerdekatTk;
use App\Models\KurikulumKelasDuaTk;
use App\Models\KurikulumKelasSatuTk;
use App\Models\PesertaDidikTk;
use App\Models\ProgramSemesterTk;
use App\Models\ProgramUnggulanTk;
use App\Models\SkPpdbTk;
use App\Models\TataTertibTk;
use App\Models\TenagaKependidikanTk;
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

// FOLDER SD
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
    if (!KalenderAkademik::where('is_active', 1)->exists()) {
        return abort(404, 'File tidak ditemukan');
    } else {
        $data = KalenderAkademik::where('is_active', 1)->first();
        $filename = $data->kalender;

        $path = storage_path('app/public/' . $filename);

        return Response::make(file_get_contents($path), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . basename($path) . '"'
        ]);
    }
});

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
        'data' => InformasiPpdb::where('is_active', 1)->get()
    ]);
});

// Route::resource('/sd/ppdb/form-online', PenerimaanPpdbController::class);
Route::resource('/sd/ppdb/form-online', PenerimaanPpdbController::class)->names([
    'index'  => 'form-online.sd.index',
    'store'  => 'form-online.sd.store',
    'create' => 'form-online.sd.create',
    'show'   => 'form-online.sd.show',
    'edit'   => 'form-online.sd.edit',
    'update' => 'form-online.sd.update',
    'destroy'=> 'form-online.sd.destroy',
]);

Route::get('/sd/ppdb/pengumuman', function () {
    $data = SkPenerimaanPpdb::all();

    if($data->isEmpty()) {
        return abort(503);
    } else {
        return view('sd.ppdb.pengumuman', [
            'data' => $data
        ]);
    }
});

Route::get('/ppdb-online', function () {
    return view('ppdb-online');
});
// PPDB

Route::get('/sd/kesiswaan/daftar-peserta-didik', function () {
    if (request()->has('foto')) {
        $filename = request()->get('foto');

    //   Cegah double 'private/' di path
        $relativePath = str_starts_with($filename, 'private/') ? $filename : 'private/' . $filename;
        $fullPath = storage_path('app/' . $relativePath);

        if (!file_exists($fullPath)) {
            $fullPath = public_path('images/default.jpg');
        }

        $mimeType = mime_content_type($fullPath) ?: 'image/jpeg';
        return response()->file($fullPath, ['Content-Type' => $mimeType]);
    }

    $data = \App\Models\PesertaDidik::get();
    return view('sd.kesiswaan.daftar-peserta-didik', compact('data'));
})->name('sd.kesiswaan.daftar-peserta-didik');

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


// FOLDER TK
Route::get('/tk/beranda/beranda', function () {
    return view('tk.beranda.beranda');
});

Route::get('/tk/sambutanKepsek/sambutan-kepsek', function () {
    return view('tk.sambutanKepsek.sambutan-kepsek');
});

Route::get('/tk/profile/visi-misi-tujuan', function () {
    return view('tk.profile.visi-misi-tujuan');
});

Route::get('/tk/profile/data-sekolah', [FasilitasController::class, 'datatk']);

Route::get('/tk/profile/info-pendidik', function () {
    return view('tk.profile.info-pendidik', [
        'data' => GuruTk::get()
    ]);
});

Route::get('/tk/profile/info-tenaga-pendidik', function () {
    return view('tk.profile.info-tenaga-pendidik', [
        'data' => TenagaKependidikanTk::get()
    ]);
});

Route::get('/tk/programsekolah/kegiatan-tahunan', function () {
    return view('tk.programsekolah.kegiatan-tahunan', [
        'data' => KegiatanTahunanTk::get()
    ]);
});

Route::get('/tk/programsekolah/kegiatan-unggulan', function () {
    return view('tk.programsekolah.kegiatan-unggulan', [
        'data' => ProgramUnggulanTk::get()
    ]);
});

Route::get('/tk/programsekolah/program-semester', function () {
    return view('tk.programsekolah.program-semester', [
        'data' => ProgramSemesterTk::get()
    ]);
});

Route::get('/tk/programsekolah/ekskul', function () {
    return view('tk.programsekolah.ekskul', [
        'data' => EkstrakurikulerTk::get()
    ]);
});

Route::get('/tk/informasi/fasilitas-sekolah',  [FasilitasController::class, 'indextk']);

Route::get('/tk/informasi/kegiatan-terdekat', function () {
    return view('tk.informasi.kegiatan-terdekat', [
        'data' => KegiatanTerdekatTk::get()
    ]);
});

Route::get('/tk/informasi/kegiatan-luar', function () {
    return view('tk.informasi.kegiatan-luar', [
        'data' => KegiatanLuarTk::get()
    ]);
});

Route::get('/tk/informasi/alumni', function () {
    return view('tk.informasi.alumni', [
        'data' => AlumniTk::get()
    ]);
});

Route::get('/tk/kurikulum/kurikulum-tk-a', function () {
    return view('tk.kurikulum.kurikulum-tk-a', [
        'data' => KurikulumKelasSatuTk::get()
    ]);
});

Route::get('/tk/kurikulum/kurikulum-tk-b', function () {
    return view('tk.kurikulum.kurikulum-tk-b', [
        'data' => KurikulumKelasDuaTk::get()
    ]);
});

Route::get('/tk/kurikulum/kalender-akademik', function () {
    if (!KalenderAkademikTk::where('is_active', 1)->exists()) {
        return abort(404, 'File tidak ditemukan');
    } else {
        $data = KalenderAkademikTk::where('is_active', 1)->first();
        $filename = $data->kalender;

        $path = storage_path('app/public/' . $filename);

        return Response::make(file_get_contents($path), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . basename($path) . '"'
        ]);
    }
});

Route::get('/tk/kesiswaan/tata-tertib-peserta-didik', function () {
    $data = TataTertibTk::first();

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


Route::get('/tk/kesiswaan/program-kesiswaan', function () {
    return view('tk.kesiswaan.program-kesiswaan');
});

Route::get('/tk/kesiswaan/inpresik', function () {
    return view('tk.kesiswaan.inpresik');
});

Route::get('/tk/gallery/gallery', [GalleryController::class, 'index']);

Route::get('/tk/kontak/kontak', function () {
    return view('tk.kontak.kontak');
});

// PPDB
Route::get('/tk/ppdb/informasi', function () {
    return view('tk.ppdb.informasi', [
        'data' => InformasiPpdbTk::where('is_active', 1)->get()
    ]);
});

// Route::resource('/tk/ppdb/form-online', PenerimaanPpdbTkController::class)->name('form-online.tk.index');
Route::resource('/tk/ppdb/form-online', PenerimaanPpdbTkController::class)->names([
    'index'  => 'form-online.tk.index',
    'store'  => 'form-online.tk.store',
    'create' => 'form-online.tk.create',
    'show'   => 'form-online.tk.show',
    'edit'   => 'form-online.tk.edit',
    'update' => 'form-online.tk.update',
    'destroy'=> 'form-online.tk.destroy',
]);


Route::get('/tk/ppdb/pengumuman', function () {
    $data = SkPpdbTk::all();

    if($data->isEmpty()) {
        return abort(503);
    } else {
        return view('tk.ppdb.pengumuman', [
            'data' => $data
        ]);
    }
})->name('tk.ppdb.pengumuman');

Route::get('/show-pdf-tk/{id}', function (Request $request, $id) {
    $data = SkPpdbTk::find($id);
    $filename = $data->surat_keputusan;
    $path = storage_path('app/public/' . $filename);

    return Response::make(file_get_contents($path), 200, [
        'Content-Type' => 'application/pdf',
        'Content-Disposition' => 'inline; filename="' . basename($path) . '"'
    ]);
});

Route::get('/ppdb-online', function () {
    return view('ppdb-online');
});
// PPDB

Route::get('/tk/kesiswaan/daftar-peserta-didik', function () {
    if (request()->has('foto')) {
        $filename = request()->get('foto');

    //   Cegah double 'private/' di path
        $relativePath = str_starts_with($filename, 'private/') ? $filename : 'private/' . $filename;
        $fullPath = storage_path('app/' . $relativePath);

        if (!file_exists($fullPath)) {
            $fullPath = public_path('images/default.jpg');
        }

        $mimeType = mime_content_type($fullPath) ?: 'image/jpeg';
        return response()->file($fullPath, ['Content-Type' => $mimeType]);
    }
    
    $data = \App\Models\PesertaDidikTk::get();
    return view('tk.kesiswaan.daftar-peserta-didik', compact('data'));
})->name('tk.kesiswaan.daftar-peserta-didik');

Route::post('/tk/kontak/pesan', function (Request $request) {
    $data = [
        'nama'  => $request['nama'],
        'email' => $request['email'],
        'judul' => $request['judul'],
        'pesan' => $request['pesan'],
    ];

    PesanTk::create($data);
    return redirect('/tk/kontak/kontak')->with('success', 'Pesan berhasil dikirimkan.');
});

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