<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use HasFactory;

    // Konstanta kategori diperbarui sesuai dengan menu di foto Warkop
    public const KATEGORI_LIST = [
        'Big Meals',
        'Light Meals',
        'Aneka Cemilan',
        'Aneka Roti Bakar',
        'Aneka Pisang',
        'Series Kopi',
        'Series Susu',
        'Series Teh',
        'Series Segar',
        'Series Energy',
    ];

    protected $fillable = [
        'nama_menu',
        'kategori',
        'harga',
        'deskripsi',
        'image_path',
        'is_available',
    ];

    // Casts dari kamu yang sangat bagus untuk menjaga konsistensi tipe data
    protected $casts = [
        'harga'        => 'integer',
        'is_available' => 'boolean',
    ];

    // Accessor: format harga ke rupiah
    public function getHargaFormattedAttribute(): string
    {
        return 'Rp ' . number_format($this->harga, 0, ',', '.');
    }

    // Scope: filter by kategori
    public function scopeByKategori($query, string $kategori)
    {
        return $query->where('kategori', $kategori);
    }
}