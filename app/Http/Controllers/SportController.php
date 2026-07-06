<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SportController extends Controller
{
    public function index()
    {
        $sportovi = DB::select("SELECT id, naziv, opis, savez, slika FROM sportovi ORDER BY id ASC");

        $rezultat = [];

        foreach ($sportovi as $sport) {
            $sportId = (int) $sport->id;

            $galerija = DB::table('galerija')
                ->where('sport_id', $sportId)
                ->orderBy('redoslijed', 'ASC')
                ->pluck('slika')
                ->toArray();

            $pozicije = DB::table('pozicije')
                ->where('sport_id', $sportId)
                ->orderBy('id', 'ASC')
                ->pluck('naziv')
                ->toArray();

            $sportisti = DB::table('sportisti')
                ->where('sport_id', $sportId)
                ->orderBy('ime', 'ASC')
                ->get()
                ->map(function ($item) {
                    $item->id = (int) $item->id;
                    return $item;
                })
                ->toArray();

            $rezultat[] = [
                "id"        => $sportId,
                "naziv"     => $sport->naziv,
                "slika"     => $sport->slika,
                "galerija"  => $galerija,
                "opis"      => $sport->opis,
                "savez"     => $sport->savez,
                "pozicije"  => $pozicije,
                "sportisti" => $sportisti,
            ];
        }

        return response()->json($rezultat);
    }

    public function search(Request $request)
    {
        $pojam = trim($request->query('pojam', ''));

        if ($pojam === '') {
            return $this->index();
        }

        $like = "%" . $pojam . "%";

        $sportovi = DB::select("
            SELECT DISTINCT s.id, s.naziv, s.slika, s.opis, s.savez
            FROM sportovi s
            WHERE s.naziv LIKE ?
               OR s.id IN (
                   SELECT DISTINCT sp.sport_id
                   FROM sportisti sp
                   WHERE sp.ime LIKE ? OR sp.uloga LIKE ?
               )
            ORDER BY s.id ASC
        ", [$like, $like, $like]);

        $rezultat = [];

        foreach ($sportovi as $sport) {
            $sportId = (int) $sport->id;

            $galerija = DB::table('galerija')->where('sport_id', $sportId)->orderBy('redoslijed', 'ASC')->pluck('slika')->toArray();
            $pozicije = DB::table('pozicije')->where('sport_id', $sportId)->orderBy('id', 'ASC')->pluck('naziv')->toArray();

            $nazivOdgovara = mb_stripos($sport->naziv, $pojam) !== false;

            if ($nazivOdgovara) {
                $sportisti = DB::table('sportisti')->where('sport_id', $sportId)->orderBy('ime', 'ASC')->get();
            } else {
                $sportisti = DB::table('sportisti')
                    ->where('sport_id', $sportId)
                    ->where(function ($query) use ($like) {
                        $query->where('ime', 'LIKE', $like)->orWhere('uloga', 'LIKE', $like);
                    })
                    ->orderBy('ime', 'ASC')
                    ->get();
            }

            foreach ($sportisti as $sp) {
                $sp->id = (int) $sp->id;
            }

            $rezultat[] = [
                "id"        => $sportId,
                "naziv"     => $sport->naziv,
                "slika"     => $sport->slika,
                "galerija"  => $galerija,
                "opis"      => $sport->opis,
                "savez"     => $sport->savez,
                "pozicije"  => $pozicije,
                "sportisti" => $sportisti,
            ];
        }

        return response()->json($rezultat);
    }


    public function destroy(int $id)
    {
        $obrisano = DB::delete("DELETE FROM sportovi WHERE id = ?", [$id]);

        if ($obrisano) {
            return response()->json([
                "poruka" => "Sport uspješno obrisan iz baze!"
            ], 200, [], JSON_UNESCAPED_UNICODE);
        } else {
            return response()->json([
                "poruka" => "Sport nije pronađen u bazi."
            ], 404, [], JSON_UNESCAPED_UNICODE);
        }
    }
}
