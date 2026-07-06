<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StraniceController extends Controller
{
    public function pocetna()
    {
        return view('pocetna', ['naslov' => 'Početna Stranica - Sportisti BiH']);
    }

    public function oNama()
    {
        return view('o-nama', ['naslov' => 'O Nama']);
    }

    public function kontakt()
    {
        return view('kontakt', ['naslov' => 'Kontaktirajte Nas']);
    }
}
