<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class PesertaDidik extends Model
{
    use HasFactory;
    protected $guarded = ['id'];

    // untuk menampilkan gambar di resource
    // public function getPreviewUrl($jenis, $field)
    // {
    //     if (!$this->{$field}) {
    //         return asset('assets/default-teacher.jpg');
    //     }

    //     $path = storage_path('app/' . $this->{$field});

    //     return file_exists($path) && is_readable($path)
    //         ? 'data:image/' . pathinfo($path, PATHINFO_EXTENSION) . ';base64,' . base64_encode(file_get_contents($path))
    //         : asset('assets/default-teacher.jpg');
    // }

    public function getPreviewUrl($jenis, $field)
    {
        $path = storage_path('app/' . $this->{$field});
        $fallback = public_path('assets/default-teacher.jpg');

        $target = file_exists($path) && is_readable($path) ? $path : $fallback;

        return 'data:image/' . pathinfo($target, PATHINFO_EXTENSION) . ';base64,' . base64_encode(file_get_contents($target));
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
}

// done
