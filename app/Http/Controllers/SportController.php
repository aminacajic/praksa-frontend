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

    public function store(Request $request)
    {
        // 1. Validacija naziva (kao tvoj trim i provera praznog stringa)
        $naziv = trim($request->input('naziv', ''));
        $opis = trim($request->input('opis', ''));
        $savez = trim($request->input('savez', ''));
        $pozicije = json_decode($request->input('pozicije', '[]'), true);

        if ($naziv === "") {
            return response()->json(["poruka" => "Naziv sporta je obavezan!"], 400);
        }

        // 2. Putanja za slike (Laravel public direktorijum)
        $dirSlike = public_path('images/');
        if (!is_dir($dirSlike)) {
            mkdir($dirSlike, 0777, true);
        }

        $putanjaGlavne = "./images/placeholder.png";

        // Provera i upload glavne slike
        if ($request->hasFile('slika') && $request->file('slika')->isValid()) {
            $fajl = $request->file('slika');
            $ext = strtolower($fajl->getClientOriginalExtension());
            $novoIme = "sport_" . time() . "_" . bin2hex(random_bytes(4)) . "." . $ext;
            $fajl->move($dirSlike, $novoIme);
            $putanjaGlavne = "./images/" . $novoIme;
        }

        // 3. Pokretanje transakcije nad bazom (identično kao tvoj beginTransaction)
        DB::beginTransaction();
        try {
            // Upis u tabelu `sportovi`
            DB::insert(
                "INSERT INTO sportovi (naziv, opis, savez, slika) VALUES (?, ?, ?, ?)",
                [$naziv, $opis, $savez, $putanjaGlavne]
            );

            // Uzimamo ID tek kreiranog sporta
            $sportId = DB::getPdo()->lastInsertId();

            // Provera i upload višestrukih slika za galeriju
            if ($request->hasFile('galerija')) {
                $fajlovi = $request->file('galerija');
                $red = 1;
                foreach ($fajlovi as $fajl) {
                    if (!$fajl->isValid()) continue;
                    $ext = strtolower($fajl->getClientOriginalExtension());
                    $novoIme = "gal_" . time() . "_" . bin2hex(random_bytes(2)) . "_{$red}." . $ext;
                    $fajl->move($dirSlike, $novoIme);

                    DB::insert(
                        "INSERT INTO galerija (sport_id, slika, redoslijed) VALUES (?, ?, ?)",
                        [$sportId, "./images/" . $novoIme, $red++]
                    );
                }
            }

            // Upis pozicija ako ih ima
            if (!empty($pozicije)) {
                foreach ($pozicije as $poz) {
                    $poz = trim($poz);
                    if ($poz !== "") {
                        // Koristimo INSERT IGNORE baš kao u tvom kodu
                        DB::insert("INSERT IGNORE INTO pozicije (sport_id, naziv) VALUES (?, ?)", [$sportId, $poz]);
                    }
                }
            }

            // Ako je sve prošlo ok, sačuvaj u bazu
            DB::commit();

            return response()->json([
                "poruka" => "Novi sport uspješno kreiran!",
                "id"     => (int)$sportId,
            ], 200, [], JSON_UNESCAPED_UNICODE);
        } catch (\Exception $e) {
            // Ako nešto pukne, poništi sve izmene u bazi
            DB::rollBack();
            return response()->json(["poruka" => "Greška pri upisivanju: " . $e->getMessage()], 500);
        }
    }
}
