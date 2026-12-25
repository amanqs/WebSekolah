<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BukuNonTeks extends Model
{
    use HasFactory;

    protected $table = 'buku_non_teks';

    protected $fillable = [
        'title',
        'slug',
        'kode_buku',
        'category_id',
        'category',
        'author',
        'publisher',
        'published_year',
        'isbn',
        'cover_image',
        'file_path',
        'file_extension',
        'file_size',
        'download_count',
        'stok',
        'stok_tersedia',
        'lokasi_rak',
        'synopsis',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'download_count' => 'integer',
        'file_size' => 'integer',
        'stok' => 'integer',
        'stok_tersedia' => 'integer',
    ];

    public function peminjamans(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(PeminjamanBuku::class, 'buku_id');
    }

    public function categoryRelation(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(EbookCategory::class, 'category_id');
    }

    public static function boot(): void
    {
        parent::boot();

        static::saving(function ($item) {
            if (empty($item->slug)) {
                $item->slug = Str::slug($item->title) . '-' . Str::random(5);
            }

            // Sync category string from relation if empty
            if (!empty($item->category_id) && empty($item->category)) {
                $cat = EbookCategory::find($item->category_id);
                if ($cat) {
                    $item->category = $cat->name;
                }
            }

            // Extract file metadata if file_path is uploaded
            if (!empty($item->file_path)) {
                $item->file_extension = strtolower(pathinfo($item->file_path, PATHINFO_EXTENSION)) ?: 'pdf';
                try {
                    if (Storage::disk('public')->exists($item->file_path)) {
                        $item->file_size = Storage::disk('public')->size($item->file_path);
                    }
                } catch (\Throwable $e) {}
            } else {
                if (empty($item->file_extension)) {
                    $item->file_extension = 'pdf';
                }
                if (empty($item->file_size)) {
                    $item->file_size = 0;
                }
            }
        });
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function getCoverUrlAttribute(): string
    {
        if ($this->cover_image && Storage::disk('public')->exists($this->cover_image)) {
            return asset('storage/' . $this->cover_image);
        }

        if ($this->cover_image && filter_var($this->cover_image, FILTER_VALIDATE_URL)) {
            return $this->cover_image;
        }

        return 'https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?w=600&auto=format&fit=crop&q=80';
    }

    public function getFormattedFileSizeAttribute(): string
    {
        $bytes = $this->file_size;
        if ($bytes <= 0) {
            return 'E-Book PDF';
        }
        $units = ['B', 'KB', 'MB', 'GB'];
        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }

        return round($bytes, 2) . ' ' . $units[$i];
    }
}

