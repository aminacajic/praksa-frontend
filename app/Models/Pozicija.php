<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pozicija extends Model
{
    protected $table = 'pozicije';

    protected $fillable = ['sport_id', 'naziv'];

    // veza: pozicija pripada jednom sportu
    public function sport(): BelongsTo
    {
        return $this->belongsTo(Sport::class, 'sport_id');
    }
}
