<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    use HasFactory;

    protected $fillable = [
        'image_path',
        'deskripsi',
    ];

    // Accessor: URL lengkap gambar
    public function getImageUrlAttribute(): string
    {
        return asset('storage/' . $this->image_path);
    }
}