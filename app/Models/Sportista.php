<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Sportista extends Model
{
    protected $table = 'sportisti';

    protected $fillable = ['sport_id', 'ime', 'uloga', 'info', 'slika'];

    // veza: sportista pripada jednom sportu
    public function sport(): BelongsTo
    {
        return $this->belongsTo(Sport::class, 'sport_id');
    }
}
