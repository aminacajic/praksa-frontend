<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Sport;
use App\Models\Sportista;
use App\Models\Pozicija;
use App\Models\Galerija;
use App\Http\Requests\StoreSportRequest;
use App\Http\Requests\UpdateSportRequest;
use Illuminate\Support\Facades\Auth;

class SportController extends Controller
{
    public function index()
    {
        $sportovi = Sport::with(['galerija', 'pozicije', 'sportisti'])->orderBy('id', 'ASC')->get();

        $rezultat = $sportovi->map(function ($sport) {
            return [
                "id"        => (int) $sport->id,
                "naziv"     => $sport->naziv,
                "slika"     => $sport->slika,
                "galerija"  => $sport->galerija->pluck('slika')->toArray(),
                "opis"      => $sport->opis,
                "savez"     => $sport->savez,
                "pozicije"  => $sport->pozicije->pluck('naziv')->toArray(),
                "sportisti" => $sport->sportisti->map(function ($s) {
                    $s->id = (int) $s->id;
                    return $s;
                })->toArray(),
            ];
        });

        return response()->json($rezultat);
    }

    public function search(Request $request)
    {
        $pojam = trim($request->query('pojam', ''));

        if ($pojam === '') {
            return $this->index();
        }

        $like = "%" . $pojam . "%";

        $sportovi = Sport::with(['galerija', 'pozicije', 'sportisti'])
            ->where('naziv', 'LIKE', $like)
            ->orWhereHas('sportisti', function ($query) use ($like) {
                $query->where('ime', 'LIKE', $like)->orWhere('uloga', 'LIKE', $like);
            })
            ->orderBy('id', 'ASC')
            ->get();

        $rezultat = $sportovi->map(function ($sport) use ($pojam, $like) {
            $nazivOdgovara = mb_stripos($sport->naziv, $pojam) !== false;

            $sportisti = $nazivOdgovara
                ? $sport->sportisti
                : $sport->sportisti()->where('ime', 'LIKE', $like)->orWhere('uloga', 'LIKE', $like)->get();

            return [
                "id"        => (int) $sport->id,
                "naziv"     => $sport->naziv,
                "slika"     => $sport->slika,
                "galerija"  => $sport->galerija->pluck('slika')->toArray(),
                "opis"      => $sport->opis,
                "savez"     => $sport->savez,
                "pozicije"  => $sport->pozicije->pluck('naziv')->toArray(),
                "sportisti" => $sportisti->map(function ($s) {
                    $s->id = (int) $s->id;
                    return $s;
                })->toArray(),
            ];
        });

        return response()->json($rezultat);
    }

    public function destroy(int $id)
    {
        if (Auth::user()->role !== 'admin') {
            return response()->json(['message' => 'Nemate ovlaštenje za ovu akciju.'], 403);
        }
        $sport = Sport::find($id);

        if ($sport) {
            $sport->delete();
            return response()->json(["poruka" => "Sport uspješno obrisan iz baze!"], 200, [], JSON_UNESCAPED_UNICODE);
        }

        return response()->json(["poruka" => "Sport nije pronađen u bazi."], 404, [], JSON_UNESCAPED_UNICODE);
    }

    // mijenjamo Request sa StoreSportRequest
    public function store(StoreSportRequest $request)
    {

        if (Auth::user()->role !== 'admin') {
            return response()->json(['message' => 'Nemate ovlaštenje za ovu akciju.'], 403);
        }
        // Podaci su sad provjereni prije ove linije
        $naziv = trim($request->input('naziv'));
        $opis = trim($request->input('opis', ''));
        $savez = trim($request->input('savez', ''));
        $pozicije = json_decode($request->input('pozicije', '[]'), true);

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
            $sport = Sport::create([
                'naziv' => $naziv,
                'opis' => $opis,
                'savez' => $savez,
                'slika' => $putanjaGlavne
            ]);

            if ($request->hasFile('galerija')) {
                $fajlovi = $request->file('galerija');
                $red = 1;
                foreach ($fajlovi as $fajl) {
                    if (!$fajl->isValid()) continue;
                    $ext = strtolower($fajl->getClientOriginalExtension());
                    $novoIme = "gal_" . time() . "_" . bin2hex(random_bytes(2)) . "_{$red}." . $ext;
                    $fajl->move($dirSlike, $novoIme);

                    $sport->galerija()->create([
                        'slika' => "./images/" . $novoIme,
                        'redoslijed' => $red++
                    ]);
                }
            }

            if (!empty($pozicije)) {
                foreach ($pozicije as $poz) {
                    $poz = trim($poz);
                    if ($poz !== "") {
                        $sport->pozicije()->firstOrCreate(['naziv' => $poz]);
                    }
                }
            }

            DB::commit();

            return response()->json([
                "poruka" => "Novi sport uspješno kreiran!",
                "id"     => (int)$sport->id,
            ], 200, [], JSON_UNESCAPED_UNICODE);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(["poruka" => "Greška pri upisivanju: " . $e->getMessage()], 500);
        }
    }

    // mijenjamo Request s UpdateSportRequest
    public function update(UpdateSportRequest $request, int $id)
    {
        if (Auth::user()->role !== 'admin') {
            return response()->json(['message' => 'Nemate ovlaštenje za ovu akciju.'], 403);
        }
        $sport = Sport::find($id);
        if (!$sport) {
            return response()->json(["poruka" => "Sport nije pronađen."], 404);
        }

        $naziv    = trim($request->input('naziv', $sport->naziv));
        $opis     = trim($request->input('opis', $sport->opis));
        $savez    = trim($request->input('savez', $sport->savez));
        $pozicije = json_decode($request->input('pozicije', '[]'), true);

        $putanjaGl = $sport->slika;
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
            $sport->update([
                'naziv' => $naziv,
                'opis' => $opis,
                'savez' => $savez,
                'slika' => $putanjaGl
            ]);

            if ($request->hasFile('galerija')) {
                $fajlovi = $request->file('galerija');
                $maxRed = $sport->galerija()->max('redoslijed') ?? 0;

                foreach ($fajlovi as $fajl) {
                    if (!$fajl->isValid()) continue;
                    $ext = strtolower($fajl->getClientOriginalExtension());
                    $novoIme = "gal_" . time() . "_" . bin2hex(random_bytes(2)) . "." . $ext;
                    $fajl->move($dirSlike, $novoIme);

                    $sport->galerija()->create([
                        'slika' => "./images/" . $novoIme,
                        'redoslijed' => ++$maxRed
                    ]);
                }
            }

            $sport->pozicije()->delete();
            if (!empty($pozicije)) {
                foreach ($pozicije as $poz) {
                    $poz = trim($poz);
                    if ($poz !== "") {
                        $sport->pozicije()->firstOrCreate(['naziv' => $poz]);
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

    // inline validacija 
    public function storeSportista(Request $request)
    {
        if (Auth::user()->role !== 'admin') {
            return response()->json(['message' => 'Nemate ovlaštenje za ovu akciju.'], 403);
        }
        $request->validate([
            'sportId' => 'required|integer|exists:sportovi,id',
            'ime'     => 'required|string|min:2|max:255',
            'uloga'   => 'required|string|min:2|max:255',
            'info'    => 'nullable|string',
            'slika'   => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $sportId = (int) $request->input('sportId');
        $sport   = Sport::find($sportId);

        $dirSlike = public_path('images/');
        $putanjaSlika = "./images/placeholder.png";

        if ($request->hasFile('slika') && $request->file('slika')->isValid()) {
            $fajl = $request->file('slika');
            $ext = strtolower($fajl->getClientOriginalExtension());
            $novoIme = time() . "_" . bin2hex(random_bytes(4)) . "." . $ext;
            $fajl->move($dirSlike, $novoIme);
            $putanjaSlika = "./images/" . $novoIme;
        }

        $sportista = $sport->sportisti()->create([
            'ime'   => trim($request->input('ime')),
            'uloga' => trim($request->input('uloga')),
            'info'  => trim($request->input('info', '')),
            'slika' => $putanjaSlika
        ]);

        $sport->pozicije()->firstOrCreate(['naziv' => trim($request->input('uloga'))]);

        return response()->json(["poruka" => "Sportista uspješno dodan!", "id" => (int)$sportista->id], 200, [], JSON_UNESCAPED_UNICODE);
    }

    public function updateSportista(Request $request, int $id)
    {
        if (Auth::user()->role !== 'admin') {
            return response()->json(['message' => 'Nemate ovlaštenje za ovu akciju.'], 403);
        }

        $request->validate([
            'sportId' => 'sometimes|required|integer|exists:sportovi,id',
            'ime'     => 'sometimes|required|string|min:2|max:255',
            'uloga'   => 'sometimes|required|string|min:2|max:255',
            'info'    => 'nullable|string',
            'slika'   => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $sportista = Sportista::find($id);
        if (!$sportista) {
            return response()->json(["poruka" => "Sportista nije pronađen."], 404);
        }

        $sportId = (int) $request->input('sportId', $sportista->sport_id);

        $putanjaSlika = $sportista->slika;
        $dirSlike = public_path('images/');

        if ($request->hasFile('slika') && $request->file('slika')->isValid()) {
            $fajl = $request->file('slika');
            $ext = strtolower($fajl->getClientOriginalExtension());
            $novoIme2 = time() . "_" . bin2hex(random_bytes(4)) . "." . $ext;
            $fajl->move($dirSlike, $novoIme2);
            $putanjaSlika = "./images/" . $novoIme2;
        }

        $sportista->update([
            'sport_id' => $sportId,
            'ime'      => trim($request->input('ime', $sportista->ime)),
            'uloga'    => trim($request->input('uloga', $sportista->uloga)),
            'info'     => trim($request->input('info', $sportista->info)),
            'slika'    => $putanjaSlika
        ]);

        if ($request->has('uloga')) {
            $sportista->sport->pozicije()->firstOrCreate(['naziv' => trim($request->input('uloga'))]);
        }

        return response()->json(["poruka" => "Podaci o sportisti su uspješno izmijenjeni!"], 200, [], JSON_UNESCAPED_UNICODE);
    }

    public function destroySportista(int $id)
    {
        if (Auth::user()->role !== 'admin') {
            return response()->json(['message' => 'Nemate ovlaštenje za ovu akciju.'], 403);
        }
        $sportista = Sportista::find($id);

        if ($sportista) {
            $sportista->delete();
            return response()->json(["poruka" => "Sportista uspješno obrisan!"], 200, [], JSON_UNESCAPED_UNICODE);
        }

        return response()->json(["poruka" => "Sportista sa tim ID-em nije pronađen."], 404, [], JSON_UNESCAPED_UNICODE);
    }
}
