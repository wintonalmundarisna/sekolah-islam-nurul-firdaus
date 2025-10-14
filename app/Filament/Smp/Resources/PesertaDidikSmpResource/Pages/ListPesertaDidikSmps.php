<?php

namespace App\Filament\Smp\Resources\PesertaDidikSmpResource\Pages;

use App\Filament\Smp\Resources\PesertaDidikSmpResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;

use Filament\Forms;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Schema;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Filament\Actions\Action;

use App\Models\PesertaDidik;
use Filament\Resources\Resource;
use Filament\Tables;
// use Filament\Tables\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Notifications\Notification;

class ListPesertaDidikSmps extends ListRecords
{
    protected static string $resource = PesertaDidikSmpResource::class;

    public $zipFile;
    protected function getHeaderActions(): array
    {
        return [
            \EightyNine\ExcelImport\ExcelImportAction::make()
                ->slideOver()
                ->label("Import Data Excel")
                ->icon("heroicon-s-document-arrow-down")
                ->color("primary")
                // ->use(App\Imports\MyClientImport::class)
                ->processCollectionUsing(function (string $modelClass, Collection $collection) {
                    return $collection->map(function ($row) use ($modelClass) {
                        // Do some stuff with the collection
                        try {
                            $data = [
                                'foto' => $row['foto_peserta_didik'],
                                'nama' => $row['nama'],
                                'nipd' => $row['nipd'],
                                'jk' => $row['jenis_kelamin'],
                                'nisn' => $row['nisn'],
                                'tempat-lahir' => $row['tempat_lahir'],
                                'tanggal-lahir' => $row['tanggal_lahir'],
                                'nik' => $row['nik'],
                                'agama' => $row['agama'],
                                'alamat' => $row['alamat'],
                                'rt' => $row['rt'],
                                'rw' => $row['rw'],
                                'dusun' => $row['dusun'],
                                'kelurahan' => $row['kelurahan'],
                                'kecamatan' => $row['kecamatan'],
                                'kode-pos' => $row['kode_pos'],
                                'jenis-tinggal' => $row['jenis_tinggal'],
                                'alat-transportasi' => $row['alat_transportasi'],
                                'telepon' => $row['telepon'],
                                'hp' => $row['nomor_hp'],
                                'email' => $row['email'],
                                'skhun' => $row['skhun'],
                                'penerima-kps' => $row['penerima_kps'],
                                'no-kps' => $row['no_kps'],
                                'nama-ayah' => $row['nama_ayah'],
                                'tahun-lahir-ayah' => $row['tahun_lahir_ayah'],
                                'hp-ayah' => $row['no_hp_ayah'],
                                'jenjang-pendidikan-ayah' => $row['jenjang_pendidikan_ayah'],
                                'pekerjaan-ayah' => $row['pekerjaan_ayah'],
                                'penghasilan-ayah' => $row['penghasilan_ayah'],
                                'nik-ayah' => $row['nik_ayah'],
                                'foto-ktp-ayah' => $row['foto_ktp_ayah'],
                                'nama-ibu' => $row['nama_ibu'],
                                'tahun-lahir-ibu' => $row['tahun_lahir_ibu'],
                                'hp-ibu' => $row['no_hp_ibu'],
                                'jenjang-pendidikan-ibu' => $row['jenjang_pendidikan_ibu'],
                                'pekerjaan-ibu' => $row['pekerjaan_ibu'],
                                'penghasilan-ibu' => $row['penghasilan_ibu'],
                                'nik-ibu' => $row['nik_ibu'],
                                'foto-ktp-ibu' => $row['foto_ktp_ibu'],
                                'nama-wali' => $row['nama_wali'],
                                'tahun-lahir-wali' => $row['tahun_lahir_wali'],
                                'hp-wali' => $row['no_hp_wali'],
                                'jenjang-pendidikan-wali' => $row['jenjang_pendidikan_wali'],
                                'pekerjaan-wali' => $row['pekerjaan_wali'],
                                'penghasilan-wali' => $row['penghasilan_wali'],
                                'nik-wali' => $row['nik_wali'],
                                'foto-ktp-wali' => $row['foto_ktp_wali'],
                                'rombel-saat-ini' => $row['rombel_saat_ini'],
                                'no-ujian-nasional' => $row['nomor_ujian_nasional'],
                                'no-seri-ijazah' => $row['nomor_seri_ijazah'],
                                'penerima-kip' => $row['penerima_kip'],
                                'no-kip' => $row['nomor_kip'],
                                'nama-di-kip' => $row['nama_kip'],
                                'no-kks' => $row['nomor_kks'],
                                'no-akta-lahir' => $row['nomor_registrasi_akte_lahir'],
                                'foto-akte' => $row['foto_akte_lahir'],
                                'bank' => $row['nama_bank'],
                                'no-rekening-bank' => $row['nomor_rekening_bank'],
                                'rekening-atas-nama' => $row['rekening_atas_nama'],
                                'layak-pip' => $row['layak_pip_usulan_dari_sekolah'],
                                'alasan-layak-pip' => $row['alasan_layak_pip'],
                                'kebutuhan-khusus' => $row['kebutuhan_khusus'],
                                'sekolah-asal' => $row['sekolah_asal'],
                                'anak-ke-berapa' => $row['anak_ke_berapa'],
                                'lintang' => $row['lintang'],
                                'bujur' => $row['bujur'],
                                'no-kk' => $row['nomor_kk'],
                                'foto-kk' => $row['foto_kk'],
                                'berat-badan' => $row['berat_badan'],
                                'tinggi-badan' => $row['tinggi_badan'],
                                'lingkar-kepala' => $row['lingkar_kepala'],
                                'jml-saudara-kandung' => $row['jumlah_saudara_kandung'],
                                'jarak-ke-sekolah' => $row['jarak_rumah_ke_sekolah_km'],
                            ];
                            $modelClass::create($data);
                        } catch (\Exception $e) {
                            // Menangkap dan mencetak kesalahan
                            Log::error('Error saving data: ' . $e->getMessage());
                        }
                    });

                    return $results->filter(); // buang null
                }),

            Actions\CreateAction::make()
            ->icon('heroicon-s-plus-circle'),
            
            Action::make('importZipFoto')
                // ->icon('heroicon-m-arrow-down-tray')
                ->icon('heroicon-s-photo')
                ->label('Import ZIP Foto')
                ->form([
                    FileUpload::make('zipFile')
                        ->label('Upload File ZIP')
                        ->acceptedFileTypes([
                            'application/zip',
                            'application/x-zip-compressed',
                            'application/octet-stream',
                            '.zip',
                        ])
                        ->storeFiles(false) // penting agar bisa akses getRealPath()
                        ->required()
                        ->validationMessages([
                            'required' => 'Wajib diisi!',
                        ]),
                ])
                ->action(function (array $data) {
                    $zipFile = $data['zipFile']; // ini adalah UploadedFile
                    $zipPath = $zipFile->getRealPath();

                    $zip = new \ZipArchive();
                    if ($zip->open($zipPath) === TRUE) {
                        for ($i = 0; $i < $zip->numFiles; $i++) {
                            $fileNameInZip = $zip->getNameIndex($i);

                            // ubah nama file ZIP jadi path asli
                            $originalPath = str_replace('_', '/', $fileNameInZip);

                            $targetPath = storage_path('app/' . $originalPath);
                            $targetDir = dirname($targetPath);

                            if (!is_dir($targetDir)) {
                                mkdir($targetDir, 0775, true);
                            }

                            copy("zip://{$zipPath}#{$fileNameInZip}", $targetPath);
                        }
                        $zip->close();

                        Notification::make()
                            ->title('Import Foto Berhasil')
                            ->success()
                            ->send();
                    } else {
                        Notification::make()
                            ->title('Gagal membuka file ZIP')
                            ->danger()
                            ->send();
                    }
                })

        ];
    }
}
