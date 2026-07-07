<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PocetniPodaciSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('sportovi')->insertOrIgnore([
            [
                'id' => 1,
                'naziv' => 'Nogomet',
                'opis' => 'Krovna kuća bh. fudbala - Nogometni/Fudbalski savez BiH.',
                'savez' => 'Nogometni/Fudbalski savez BiH (NFSBiH) osnovan je 1992. godine. Najveći uspjeh je plasman na SP u Brazilu 2014.',
                'slika' => './images/nogomet.png',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'id' => 2,
                'naziv' => 'Košarka',
                'opis' => 'Košarkaški savez Bosne i Hercegovine i naši Zmajevi.',
                'savez' => 'Košarkaški savez BiH (KSBiH). Istorijski uspjeh: EP za kadete (U16) 2015. godine.',
                'slika' => './images/kosarka.png',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'id' => 3,
                'naziv' => 'Rukomet',
                'opis' => 'Rukometni savez BiH - ponosni učesnici evropskih prvenstava.',
                'savez' => 'Rukometni savez BiH (RSBiH). Reprezentacija je višestruki učesnik Svjetskih i Evropskih prvenstava.',
                'slika' => './images/rukomet.png',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'id' => 4,
                'naziv' => 'Odbojka',
                'opis' => 'Odbojkaški savez BiH i uspjesi naših reprezentativki.',
                'savez' => 'Odbojkaški savez BiH (OSBiH). Ističu se uspjesi ženske seniorske reprezentacije i reprezentacije u sjedećoj odbojci.',
                'slika' => './images/odbojka.svg',
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);

        DB::table('galerija')->insertOrIgnore([
            ['id' => 1, 'sport_id' => 1, 'slika' => './images/galerija_nogomet_1.jpg', 'redoslijed' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 2, 'sport_id' => 1, 'slika' => './images/galerija_nogomet_2.jpg', 'redoslijed' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 3, 'sport_id' => 2, 'slika' => './images/galerija_kosarka_1.jpg', 'redoslijed' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 4, 'sport_id' => 2, 'slika' => './images/galerija_kosarka_2.jpg', 'redoslijed' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 5, 'sport_id' => 3, 'slika' => './images/galerija_rukomet_1.jpg', 'redoslijed' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6, 'sport_id' => 3, 'slika' => './images/galerija_rukomet_2.jpg', 'redoslijed' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 7, 'sport_id' => 4, 'slika' => './images/galerija_odbojka_1.jpg', 'redoslijed' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 8, 'sport_id' => 4, 'slika' => './images/galerija_odbojka_2.jpg', 'redoslijed' => 2, 'created_at' => now(), 'updated_at' => now()]
        ]);

        DB::table('pozicije')->insertOrIgnore([
            ['id' => 1,  'sport_id' => 1, 'naziv' => 'Napadač', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 2,  'sport_id' => 1, 'naziv' => 'Vezni igrač', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 3,  'sport_id' => 1, 'naziv' => 'Golman', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 4,  'sport_id' => 1, 'naziv' => 'Odbrana', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 5,  'sport_id' => 2, 'naziv' => 'Bek / Krilo', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6,  'sport_id' => 2, 'naziv' => 'Centar', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 7,  'sport_id' => 2, 'naziv' => 'Bek šuter', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 8,  'sport_id' => 2, 'naziv' => 'Playmaker', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 9,  'sport_id' => 3, 'naziv' => 'Golman', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 10, 'sport_id' => 3, 'naziv' => 'Lijevo krilo', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 11, 'sport_id' => 3, 'naziv' => 'Desno krilo', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 12, 'sport_id' => 3, 'naziv' => 'Bek', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 13, 'sport_id' => 3, 'naziv' => 'Pivot', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 14, 'sport_id' => 4, 'naziv' => 'Primač', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 15, 'sport_id' => 4, 'naziv' => 'Tehničar', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 16, 'sport_id' => 4, 'naziv' => 'Libero', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 17, 'sport_id' => 4, 'naziv' => 'Korektor', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 18, 'sport_id' => 4, 'naziv' => 'Srednji bloker', 'created_at' => now(), 'updated_at' => now()]
        ]);

        DB::table('sportisti')->insertOrIgnore([
            ['id' => 1, 'sport_id' => 1, 'ime' => 'Edin Džeko', 'uloga' => 'Napadač', 'info' => 'Najbolji strijelac u historiji reprezentacije BiH.', 'slika' => './images/dzeko.jpg', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 2, 'sport_id' => 1, 'ime' => 'Miralem Pjanić', 'uloga' => 'Vezni igrač', 'info' => 'Dugogodišnji motor reprezentacije i bivši igrač Juventusa i Barcelone.', 'slika' => './images/pjanic.jpg', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 3, 'sport_id' => 1, 'ime' => 'Kerim Alajbegovic', 'uloga' => 'Vezni igrač', 'info' => 'Rođen je u Njemačkoj. Karijeru je započeo u Red Bull Salzburgu.', 'slika' => './images/kerim.jpg', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 4, 'sport_id' => 2, 'ime' => 'Džanan Musa', 'uloga' => 'Bek / Krilo', 'info' => 'Jedan od najboljih igrača Evrope i član Real Madrida.', 'slika' => './images/musa.jpg', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 5, 'sport_id' => 2, 'ime' => 'Jusuf Nurkić', 'uloga' => 'Centar', 'info' => 'Uspješni bh. košarkaš u NBA ligi.', 'slika' => './images/nurkic.jpg', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6, 'sport_id' => 3, 'ime' => 'Benjamin Burić', 'uloga' => 'Golman', 'info' => 'Jedan od najboljih svjetskih rukometnih golmana, brani u Bundesligi.', 'slika' => './images/buric.png', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 7, 'sport_id' => 4, 'ime' => 'Edina Begić', 'uloga' => 'Primač', 'info' => 'Dugogodišnja kapitenka i jedna od najboljih odbojkašica u regiji.', 'slika' => './images/begic.png', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 8, 'sport_id' => 4, 'ime' => 'Elena Babić', 'uloga' => 'Korektor', 'info' => 'Iskusna odbojkašica bh. reprezentacije.', 'slika' => './images/babic.png', 'created_at' => now(), 'updated_at' => now()]
        ]);
    }
}
