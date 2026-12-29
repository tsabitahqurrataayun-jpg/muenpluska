<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Berita extends Model
{
    use SoftDeletes;

    protected $table = 'beritas';

    protected $fillable = [
        'user_id', 'kategori_id', 'judul', 'slug', 'ringkasan', 'isi',
        'gambar_utama', 'tanggal_kegiatan', 'status', 'published_at',
    ];

    protected $casts = [
        'tanggal_kegiatan' => 'date',
        'published_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        // Artikel yang diterbitkan tanpa tanggal publikasi otomatis memakai waktu sekarang
        static::saving(function (Berita $berita) {
            if ($berita->status === 'published' && empty($berita->published_at)) {
                $berita->published_at = now();
            }
        });
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }
}
