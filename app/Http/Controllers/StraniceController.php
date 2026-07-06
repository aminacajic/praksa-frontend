<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StraniceController extends Controller
{
    public function pocetna()
    {
        return view('pocetna', [
            'naslov' => 'Početna Stranica - Sportisti BiH',
            'poruka' => 'Dobrodošli u digitalnu bazu podataka najboljih sportista i sportskih kolektiva Bosne i Hercegovine.'
        ]);
    }

    public function oNama()
    {
        return view('o-nama', [
            'naslov' => 'O Nama',
            'opis' => 'Mi smo platforma posvećena promociji bosanskohercegovačkog sporta i naših ambasadora u svijetu.'
        ]);
    }

    public function kontakt()
    {
        return view('kontakt', [
            'naslov' => 'Kontaktirajte Nas',
            'email' => 'info@bhsport.ba'
        ]);
    }
}
