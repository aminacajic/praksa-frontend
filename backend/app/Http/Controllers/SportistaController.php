<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sport;
use App\Models\Sportista;
use Illuminate\Support\Facades\Auth;

class SportistaController extends Controller
{

    public function store(Request $request)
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

    public function update(Request $request, int $id)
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

    public function destroy(int $id)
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
