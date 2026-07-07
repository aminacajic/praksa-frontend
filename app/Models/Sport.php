<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sport extends Model
{
    protected $table = 'sportovi';  // Eksplicitno ime tabele zbog bos.jez 

    protected $fillable = ['naziv', 'opis', 'savez', 'slika']; //kolone

    // veza: Sport ima mnogo slika u galeriji
    public function galerija(): HasMany
    {
        return $this->hasMany(Galerija::class, 'sport_id');
    }

    // veza
    public function pozicije(): HasMany
    {
        // Drugi parametar je strani ključ u tabeli 'pozicije'
        return $this->hasMany(Pozicija::class, 'sport_id');
    }

    // veza
    public function sportisti(): HasMany
    {
        return $this->hasMany(Sportista::class, 'sport_id');
    }
}
