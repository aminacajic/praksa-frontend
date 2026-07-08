# BH Sport – Baza sportista Bosne i Hercegovine (Laravel Verzija)

Web aplikacija za prikaz sportova i sportista Bosne i Hercegovine, sa administratorskim panelom za unos i uređivanje podataka. Izrađena u **React-u (Vite)** na frontendu i **Laravel Framework-u** na backendu, organizovana prema modernoj **MVC arhitekturi**.

Ovo je unaprijeđena faza projekta (**Week 4**) gdje je stari čisti PHP kod u potpunosti zamijenjen Laravel frameworkom, uveden je **Eloquent ORM** za upravljanje bazom podataka, a struktura baze se kontroliše kroz **Migracije** i **Seeders** (Sijače podataka).

---

## Funkcionalnosti

* **Pregled svih sportova**, sa pretragom i filtriranjem.
* **Pregled detalja sporta** – galerija slika, lista sportista sa ugrađenom pretragom.
* **Pregled detalja sportiste** – biografija, uloga i najveći uspjesi.
* **Pregled vijesti** – dohvat eksternih sportskih artikala koristeći **DummyJSON API** (Fetch API).
* **Admin panel (Kompletan CRUD modul):**
    * Dodavanje i uređivanje sporta (naziv, opis, savez, glavna slika, galerija, pozicije).
    * Dodavanje i uređivanje sportiste (ime, pozicija/uloga, slika, info), uz mogućnost automatskog generisanja nove pozicije direktno iz forme.
    * Pregled, pretraga i kaskadno brisanje sportova i sportista.
    * Upload i trajno čuvanje slika na serveru unutar `public/images/` direktorija.

---

## Tehnologije

* **Frontend:** React (Vite), JavaScript, CSS
* **Backend:** Laravel Framework (Rute, Kontroleri, Eloquent ORM, Blade predlošci)
* **Baza podataka:** MySQL (`laravel_sportovi`)

---

## Arhitektura Baze Podataka (Eloquent Modeli)

Struktura baze podataka je programski definisana kroz Laravel migracije i mapirana kroz sljedeće **Eloquent modele** unutar `app/Models/` foldera:

* **`Sport`** (tabela `sportovi`) – id, naziv, opis, savez, slika, timestamps.
    * *Relacije:* `hasMany(Galerija)`, `hasMany(Pozicija)`, `hasMany(Sportista)`.
* **`Galerija`** (tabela `galerija`) – id, sport_id, slika, redoslijed, timestamps.
    * *Relacije:* `belongsTo(Sport)`.
* **`Pozicija`** (tabela `pozicije`) – id, sport_id, naziv, timestamps (Unique: `sport_id` + `naziv`).
    * *Relacije:* `belongsTo(Sport)`.
* **`Sportista`** (tabela `sportisti`) – id, sport_id, ime, uloga, info, slika, timestamps.
    * *Relacije:* `belongsTo(Sport)`.

> **Napomena o kaskadnom brisanju:** Svi strani ključevi (`sport_id`) u migracijama su definisani sa `.onDelete('cascade')`. Brisanjem sporta, Laravel i MySQL automatski brišu sve povezane slike u galeriji, pozicije i sportiste.

---

## Pokretanje Projekta

### 1. Korak: Konfiguracija Laravel Backenda (`.env`)

1.  Pokrenite **XAMPP** (Apache i MySQL server).
2.  Uđite u svoj **phpMyAdmin** i kreirajte potpuno praznu bazu podataka pod nazivom: **`laravel_sportovi`**.
3.  U korijenu Laravel projekta otvorite **`.env`** fajl i podesite konekciju sa bazom:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel_sportovi
DB_USERNAME=root
DB_PASSWORD=

# Tokom prve migracije, session driver držite na 'file'
SESSION_DRIVER=file

## 2. Korak: Pokretanje migracija i punjenje baze podataka (Seeding)

Laravel omogućava da jednim klikom izgradite kompletnu strukturu i napunite je početnim podacima. Otvorite terminal u korijenu Laravel projekta i pokrenite:

```bash
# Pokretanje migracija i ubacivanje fabričkih seed podataka
php artisan migrate --seed
```

 **Korisna naredba za resetovanje:** Ukoliko u bilo kom trenutku želite obrisati sve, ponovo kreirati tabele od nule i ubaciti svježe početne podatke, pokrenite:

```bash
php artisan migrate:fresh --seed
```

Nakon uspješne migracije, u `.env` fajlu možete vratiti driver za sesije na bazu podataka:

```
SESSION_DRIVER=database
```

---

## 3. Korak: Pokretanje Backend Servera

Da biste pokrenuli Laravelov lokalni razvojni server, izvršite:

```bash
php artisan serve
```

Backend će biti dostupan na adresi: `http://127.0.0.1:8003/` ili `http://localhost:8003`.

* **Testiranje API-ja:** Da provjerite radi li sve, otvorite `http://localhost:8003/api/sportovi` u browseru. Ako dobijete čist JSON ispis sa sportovima, backend je 100% ispravan.

