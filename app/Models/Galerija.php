<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Galerija extends Model
{
    protected $table = 'galerija';

    protected $fillable = ['sport_id', 'slika', 'redoslijed'];

    // veza: slika iz galerije pripada jednom sportu
    public function sport(): BelongsTo
    {
        return $this->belongsTo(Sport::class, 'sport_id');
    }
}
