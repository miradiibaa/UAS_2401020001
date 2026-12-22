<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Permintaan extends Model
{
    protected $fillable = ['kode', 'user_id', 'ruang_id', 'catatan', 'status', 'catatan_admin'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function ruang(): BelongsTo
    {
        return $this->belongsTo(Ruang::class);
    }

    // Helper pembentuk kode baru: RS03, RS04, ...
    public static function kodeBaru(): string
    {
        $terakhir = static::pluck('kode')->map(fn ($kode) => (int) substr($kode, 2))->max() ?? 0;

        return 'RS'.str_pad((string) ($terakhir + 1), 2, '0', STR_PAD_LEFT);
    }
}
