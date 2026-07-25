<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Mews\Purifier\Facades\Purifier;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Artikel extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'judul',
        'slug',
        'ringkasan',
        'konten',
        'gambar_sampul',
        'penulis',
        'status',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Artikel $artikel) {
            if (blank($artikel->slug) && filled($artikel->judul)) {
                $artikel->slug = static::generateUniqueSlug($artikel->judul, $artikel->id);
            }

            if ($artikel->isDirty('status') && $artikel->status === 'published' && blank($artikel->published_at)) {
                $artikel->published_at = now();
            }

            if ($artikel->isDirty('konten') && filled($artikel->konten)) {
                // Konten dirender mentah (unescaped) di halaman publik, jadi harus
                // dibersihkan dari tag/atribut berbahaya sebelum disimpan.
                $artikel->konten = Purifier::clean($artikel->konten);
            }
        });
    }

    public static function generateUniqueSlug(string $judul, ?int $ignoreId = null): string
    {
        $base = Str::slug($judul);
        $slug = $base;
        $suffix = 1;

        while (
            static::where('slug', $slug)
                ->when($ignoreId, fn (Builder $query) => $query->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$base}-{$suffix}";
            $suffix++;
        }

        return $slug;
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published');
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function getGambarSampulUrlAttribute(): ?string
    {
        return $this->gambar_sampul ? asset('storage/'.$this->gambar_sampul) : null;
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logFillable()->logOnlyDirty();
    }
}
