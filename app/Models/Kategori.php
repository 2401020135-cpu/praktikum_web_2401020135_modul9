<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kategori extends Model
{
    // Whitelist kolom yang boleh diisi massal (proteksi mass assignment)
    protected $fillable = ['nama'];

    public function dokumens(): HasMany
    {
        return $this->hasMany(Dokumen::class); //artinya satu Kategori punya banyak  Dokumen
    }
}