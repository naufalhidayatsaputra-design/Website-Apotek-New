<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Medicine extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'price',
        'description',
        'expired',
        'medicine_image',
        'category_id',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'expired' => 'date',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Produk yang tanggal kedaluwarsanya belum lewat (hari ini masih dihitung).
     */
    public function scopeNotExpired(Builder $query): void
    {
        $query->whereDate('medicines.expired', '>=', today()->toDateString());
    }

    public function scopeExpiredOnly(Builder $query): void
    {
        $query->whereDate('medicines.expired', '<', today()->toDateString());
    }

    /**
     * Pencarian berdasarkan nama. Karakter wildcard LIKE di-escape agar
     * input pengguna diperlakukan sebagai teks biasa.
     */
    public function scopeSearch(Builder $query, ?string $term): void
    {
        $term = trim((string) $term);

        if ($term === '') {
            return;
        }

        $escaped = str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $term);

        $query->whereRaw("medicines.name like ? escape '!'", ['%'.$escaped.'%']);
    }

    public function scopeSortedBy(Builder $query, ?string $sort): void
    {
        match ($sort) {
            'nama' => $query->orderBy('medicines.name')->orderBy('medicines.id'),
            'harga_terendah' => $query->orderBy('medicines.price')->orderBy('medicines.id'),
            'harga_tertinggi' => $query->orderByDesc('medicines.price')->orderBy('medicines.id'),
            default => $query->orderByDesc('medicines.id'),
        };
    }

    public function isExpired(): bool
    {
        return $this->expired !== null && $this->expired->lt(today());
    }

    /**
     * Gambar hasil unggahan baru disimpan sebagai path di disk "public"
     * (mis. "medicines/abc.jpg"). Data lama hanya berisi nama file yang
     * berada di public/gambars dan tidak boleh dihapus oleh aplikasi.
     */
    public function hasManagedImage(): bool
    {
        return $this->medicine_image !== null && str_contains($this->medicine_image, '/');
    }

    protected function formattedPrice(): Attribute
    {
        return Attribute::get(fn () => 'Rp '.number_format((int) $this->price, 0, ',', '.'));
    }

    protected function formattedExpired(): Attribute
    {
        return Attribute::get(
            fn () => $this->expired?->copy()->locale('id')->translatedFormat('j F Y')
        );
    }

    protected function imageUrl(): Attribute
    {
        return Attribute::get(function () {
            $image = $this->medicine_image;

            if (! $image) {
                return null;
            }

            if ($this->hasManagedImage()) {
                return Storage::disk('public')->url($image);
            }

            return asset('gambars/'.rawurlencode($image));
        });
    }
}
