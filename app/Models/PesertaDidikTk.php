<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class PesertaDidikTk extends Model
{
    use HasFactory;
    protected $guarded = ['id'];
    protected $table = 'peserta_didik_tks';

    public function getPreviewUrl($jenis, $field)
    {
        $filename = $this->{$field};

        // Jika field kosong/null, langsung pakai fallback
        if (empty($filename)) {
            $fallback = public_path('assets/default-teacher.jpg');

            if (!file_exists($fallback) || !is_readable($fallback)) {
                return ''; // fallback pun tidak ada
            }

            return 'data:image/' . pathinfo($fallback, PATHINFO_EXTENSION) . ';base64,' . base64_encode(file_get_contents($fallback));
        }

        $path = storage_path('app/' . $filename);

        if (!file_exists($path) || !is_readable($path)) {
            // fallback jika file asli tidak ditemukan
            $fallback = public_path('assets/default-teacher.jpg');

            if (!file_exists($fallback) || !is_readable($fallback)) {
                return '';
            }

            return 'data:image/' . pathinfo($fallback, PATHINFO_EXTENSION) . ';base64,' . base64_encode(file_get_contents($fallback));
        }

        // file asli ditemukan
        return 'data:image/' . pathinfo($path, PATHINFO_EXTENSION) . ';base64,' . base64_encode(file_get_contents($path));
    }



    // daftar semua field yang berupa file
    protected static array $fileFields = [
        'foto',
        'foto-ktp-ayah',
        'foto-ktp-ibu',
        'foto-ktp-wali',
        'foto-akte',
        'foto-kk',
    ];

    protected static function booted()
    {
        static::deleted(function ($peserta) {
            foreach (self::$fileFields as $field) {
                $path = $peserta[$field] ?? null;
                if ($path) {
                    self::deleteFileFromDisk($path);
                }
            }
        });

        static::updating(function ($peserta) {
            foreach (self::$fileFields as $field) {
                if ($peserta->getOriginal($field) && $peserta->isDirty($field)) {
                    self::deleteFileFromDisk($peserta->getOriginal($field));
                }
            }
        });
    }

    /**
     * Hapus file dari disk yang sesuai
     */
    protected static function deleteFileFromDisk($path)
    {
        if (str_starts_with($path, 'private/foto-peserta-didik')) {
            Storage::disk('local')->delete($path);
        } elseif (str_starts_with($path, 'private/ortu-peserta-didik')) {
            Storage::disk('local')->delete($path);
        } elseif (str_starts_with($path, 'private/akte-peserta-didik')) {
            Storage::disk('local')->delete($path);
        } elseif (str_starts_with($path, 'private/kk-peserta-didik')) {
            Storage::disk('local')->delete($path);
        }
         else {
            Storage::disk('public')->delete($path);
        }
    }

    // kasih alias supaya bisa dipanggil normal seperti rombel_saat_ini
    // public function getRombelSaatIniAttribute()
    // {
    //     return $this->attributes['rombel-saat-ini'] ?? null;
    // }
}
