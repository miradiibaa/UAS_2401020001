<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Permintaan extends Model
{
    protected $fillable = ['kode', 'user_id', 'ruang_id', 'catatan', 'status', 'catatan_admin'];

    // Helper pembentuk kode baru: RS03, RS04, ...
    public static function kodeBaru(): string
    {
        $terakhir = static::pluck('kode')->map(fn ($kode) => (int) substr($kode, 2))->max() ?? 0;

        return 'RS'.str_pad((string) ($terakhir + 1), 2, '0', STR_PAD_LEFT);
    }
}
