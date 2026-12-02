<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Merek extends Model
{
    protected $table = 'merek';

    protected $fillable = ['nama'];

    public function produk(): HasMany
    {
        return $this->hasMany(Produk::class, 'merek_id');
    }

    public function bisaDihapus(): bool
    {
        return $this->produk()->count() === 0;
    }
}
