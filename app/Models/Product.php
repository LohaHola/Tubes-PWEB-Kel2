<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'nama', 'harga', 'deskripsi', 'gambar', 'stok'
    ];

    /**
     * Public URL for the stored product image (disk public), or null if none.
     */
    protected function gambarUrl(): Attribute
    {
        return Attribute::get(function (): ?string {
            $path = $this->gambar;
            if ($path === null || $path === '') {
                return null;
            }
            if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
                return $path;
            }
            $path = ltrim($path, '/');

            return asset('storage/'.$path);
        });
    }

    public function sales()
    {
        return $this->hasMany(Sale::class);
    }
}
