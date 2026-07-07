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
        $naziv = trim($request->input('naziv', ''));
        $opis = trim($request->input('opis', ''));
        $savez = trim($request->input('savez', ''));
        $pozicije = json_decode($request->input('pozicije', '[]'), true);

        if ($naziv === "") {
            return response()->json(["poruka" => "Naziv sporta je obavezan!"], 400);
        }

        $dirSlike = public_path('images/');
        if (!is_dir($dirSlike)) {
            mkdir($dirSlike, 0777, true);
        }

        $putanjaGlavne = "./images/placeholder.png";

        if ($request->hasFile('slika') && $request->file('slika')->isValid()) {
            $fajl = $request->file('slika');
            $ext = strtolower($fajl->getClientOriginalExtension());
            $novoIme = "sport_" . time() . "_" . bin2hex(random_bytes(4)) . "." . $ext;
            $fajl->move($dirSlike, $novoIme);
            $putanjaGlavne = "./images/" . $novoIme;
        }

        DB::beginTransaction();
        try {
            DB::insert(
                "INSERT INTO sportovi (naziv, opis, savez, slika) VALUES (?, ?, ?, ?)",
                [$naziv, $opis, $savez, $putanjaGlavne]
            );

            $sportId = DB::getPdo()->lastInsertId();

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

            if (!empty($pozicije)) {
                foreach ($pozicije as $poz) {
                    $poz = trim($poz);
                    if ($poz !== "") {
                        DB::insert("INSERT IGNORE INTO pozicije (sport_id, naziv) VALUES (?, ?)", [$sportId, $poz]);
                    }
                }
            }

            DB::commit();

            return response()->json([
                "poruka" => "Novi sport uspješno kreiran!",
                "id"     => (int)$sportId,
            ], 200, [], JSON_UNESCAPED_UNICODE);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(["poruka" => "Greška pri upisivanju: " . $e->getMessage()], 500);
        }
    }

    public function storeSportista(Request $request)
    {
        $sportId = (int) $request->input('sportId', 0);
        $ime     = trim($request->input('ime', ''));
        $uloga   = trim($request->input('uloga', ''));
        $info    = trim($request->input('info', ''));

        if ($sportId <= 0 || $ime === "" || $uloga === "") {
            return response()->json(["poruka" => "sportId, ime i uloga su obavezni!"], 400);
        }

        $sport = DB::select("SELECT id FROM sportovi WHERE id = ?", [$sportId]);
        if (empty($sport)) {
            return response()->json(["poruka" => "Sport sa ID-em $sportId nije pronađen."], 404);
        }

        $dirSlike = public_path('images/');
        $putanjaSlika = "./images/placeholder.png";

        if ($request->hasFile('slika') && $request->file('slika')->isValid()) {
            $fajl = $request->file('slika');
            $ext = strtolower($fajl->getClientOriginalExtension());
            $novoIme = time() . "_" . bin2hex(random_bytes(4)) . "." . $ext;
            $fajl->move($dirSlike, $novoIme);
            $putanjaSlika = "./images/" . $novoIme;
        }

        DB::insert(
            "INSERT INTO sportisti (sport_id, ime, uloga, info, slika) VALUES (?, ?, ?, ?, ?)",
            [$sportId, $ime, $uloga, $info, $putanjaSlika]
        );
        $noviId = DB::getPdo()->lastInsertId();

        DB::insert("INSERT IGNORE INTO pozicije (sport_id, naziv) VALUES (?, ?)", [$sportId, $uloga]);

        return response()->json(["poruka" => "Sportista uspješno dodan!", "id" => (int)$noviId], 200, [], JSON_UNESCAPED_UNICODE);
    }

    public function destroySportista(int $id)
    {
        $obrisano = DB::delete("DELETE FROM sportisti WHERE id = ?", [$id]);

        if ($obrisano) {
            return response()->json(["poruka" => "Sportista uspješno obrisan!"], 200, [], JSON_UNESCAPED_UNICODE);
        } else {
            return response()->json(["poruka" => "Sportista sa tim ID-em nije pronađen."], 404, [], JSON_UNESCAPED_UNICODE);
        }
    }

    public function update(Request $request, int $id)
    {
        $naziv    = trim($request->input('naziv', ''));
        $opis     = trim($request->input('opis', ''));
        $savez    = trim($request->input('savez', ''));
        $pozicije = json_decode($request->input('pozicije', '[]'), true);

        if ($naziv === "") {
            return response()->json(["poruka" => "Naziv je obavezan."], 400);
        }

        $sport = DB::select("SELECT slika FROM sportovi WHERE id = ?", [$id]);
        if (empty($sport)) {
            return response()->json(["poruka" => "Sport nije pronađen."], 404);
        }

        $putanjaGl = $sport[0]->slika;
        $dirSlike  = public_path('images/');

        if ($request->hasFile('slika') && $request->file('slika')->isValid()) {
            $fajl = $request->file('slika');
            $ext = strtolower($fajl->getClientOriginalExtension());
            $novoIme = "sport_" . time() . "." . $ext;
            $fajl->move($dirSlike, $novoIme);
            $putanjaGl = "./images/" . $novoIme;
        }

        DB::beginTransaction();
        try {
            DB::update("UPDATE sportovi SET naziv=?, opis=?, savez=?, slika=? WHERE id=?", [$naziv, $opis, $savez, $putanjaGl, $id]);

            if ($request->hasFile('galerija')) {
                $fajlovi = $request->file('galerija');
                $maxRed = DB::table('galerija')->where('sport_id', $id)->max('redoslijed') ?? 0;

                foreach ($fajlovi as $fajl) {
                    if (!$fajl->isValid()) continue;
                    $ext = strtolower($fajl->getClientOriginalExtension());
                    $novoIme = "gal_" . time() . "_" . bin2hex(random_bytes(2)) . "." . $ext;
                    $fajl->move($dirSlike, $novoIme);

                    DB::insert("INSERT INTO galerija (sport_id, slika, redoslijed) VALUES (?, ?, ?)", [$id, "./images/" . $novoIme, ++$maxRed]);
                }
            }

            DB::delete("DELETE FROM pozicije WHERE sport_id=?", [$id]);
            if (!empty($pozicije)) {
                foreach ($pozicije as $poz) {
                    $poz = trim($poz);
                    if ($poz !== "") {
                        DB::insert("INSERT IGNORE INTO pozicije (sport_id, naziv) VALUES (?, ?)", [$id, $poz]);
                    }
                }
            }

            DB::commit();
            return response()->json(["poruka" => "Izmjene na sportu uspješno sačuvane!"], 200, [], JSON_UNESCAPED_UNICODE);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(["poruka" => "Greška: " . $e->getMessage()], 500);
        }
    }

    public function updateSportista(Request $request, int $id)
    {
        $sportId   = (int) $request->input('sportId', 0);
        $novoIme   = trim($request->input('ime', ''));
        $novaUloga = trim($request->input('uloga', ''));
        $noviInfo  = trim($request->input('info', ''));

        if ($sportId <= 0 || $novoIme === "" || $novaUloga === "") {
            return response()->json(["poruka" => "sportId, ime i uloga su obavezni!"], 400);
        }

        $sportista = DB::select("SELECT slika FROM sportisti WHERE id = ? AND sport_id = ?", [$id, $sportId]);
        if (empty($sportista)) {
            return response()->json(["poruka" => "Sportista nije pronađen u ovom sportu."], 404);
        }

        $putanjaSlika = $sportista[0]->slika;
        $dirSlike = public_path('images/');

        if ($request->hasFile('slika') && $request->file('slika')->isValid()) {
            $fajl = $request->file('slika');
            $ext = strtolower($fajl->getClientOriginalExtension());
            $novoIme2 = time() . "_" . bin2hex(random_bytes(4)) . "." . $ext;
            $fajl->move($dirSlike, $novoIme2);
            $putanjaSlika = "./images/" . $novoIme2;
        }

        DB::update("UPDATE sportisti SET ime=?, uloga=?, info=?, slika=? WHERE id=?", [$novoIme, $novaUloga, $noviInfo, $putanjaSlika, $id]);
        DB::insert("INSERT IGNORE INTO pozicije (sport_id, naziv) VALUES (?, ?)", [$sportId, $novaUloga]);

        return response()->json(["poruka" => "Podaci o sportisti su uspješno izmijenjeni!"], 200, [], JSON_UNESCAPED_UNICODE);
    }
}
