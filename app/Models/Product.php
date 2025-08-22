<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $table = 'products';
    protected $primaryKey = 'id';
    protected $fillable = [
        'name', 'category_id', 'size', 'weight', 'price', 'foto', 'fotos', 'transmisi', 'odo', 'deskripsi', 'merk', 'tahun', 'warna', 'status'
    ];

    // Helper untuk akses array gambar
    public function getFotosArrayAttribute() {
        return $this->fotos ? json_decode($this->fotos, true) : [];
    }


    // Relasi ke category
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}