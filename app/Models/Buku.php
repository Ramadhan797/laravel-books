<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Buku extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $fillable = [
        'judul',
        'pengarang',
        'cover',
        'tahun_terbit',
        'kategori_id',
        'penerbit_id',
        'stok',
        'harga',
    ];

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class);
    }

    public function penerbit(): BelongsTo
    {
        return $this->belongsTo(Penerbit::class);
    }

    /**
     * Mengecek apakah stok tersedia
     */
    public function isAvailable()
    {
        return $this->stok > 0;
    }

    /**
     * Mengurangi stok
     */
    public function decreaseStock($quantity = 1)
    {
        if ($this->stok >= $quantity) {
            $this->stok -= $quantity;
            $this->save();
            return true;
        }
        return false;
    }

    /**
     * Menambah stok
     */
    public function increaseStock($quantity = 1)
    {
        $this->stok += $quantity;
        $this->save();
        return true;
    }
}
