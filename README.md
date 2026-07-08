# BH Sport – Baza sportista Bosne i Hercegovine (Laravel + React Verzija)

Web aplikacija za prikaz sportova i sportista Bosne i Hercegovine, sa naprednim administratorskim panelom za upravljanje podacima. Sistem je u potpunosti refaktorisan (Week 4) – stari proceduralni PHP kod zamijenjen je **Laravel Frameworkom** organizovanim prema **MVC arhitekturi**, dok je frontend realizovan u **Reactu (Vite)**.

---

## Novo u ovoj verziji Week 4 

* **Laravel Sanctum autentifikacija:** Implementiran kompletan sistem prijave (Login) i odjave (Logout) zasnovan na API tokenima.
* **Autorizacija i uloge (Roles):** Korisnici su podijeljeni na uloge `admin` i `user`.
  * `user` ima pristup javnim dijelovima aplikacije (Početna, Sportovi, Vijesti).
  * `admin` ima ekskluzivan pristup kompletnom CRUD administratorskom panelu.
* **Zaštićene rute (Protected & Admin Routes):** Frontend dinamički sakriva Admin sekciju iz navigacije za obične korisnike i programski blokira direktne URL pokušaje pristupa stranici `/admin` ako korisnik nema administratorska prava.
* **Eloquent ORM & Migracije:** Struktura baze podataka i početni podaci kontrolišu se kroz Laravel migracije i sijače podataka (Seeders).

---

## Tehnologije

* **Frontend:** React (Vite), JavaScript, CSS3 
* **Backend:** Laravel Framework
* **Baza podataka:** MySQL

---

#### Eksterni API

* [DummyJSON](https://dummyjson.com/) – za stranicu Vijesti (sportski artikli)

#### Funkcionalnosti

* Pregled svih sportova, sa pretragom
* Pregled detalja sporta – galerija slika, lista sportista sa pretragom
* Pregled detalja sportiste – biografija i najveći uspjesi
* Pregled vijesti – dohvat artikala sa eksternog API-ja (Fetch API)
* Admin panel:
  * dodavanje / uređivanje sporta (naziv, opis, savez, slika, galerija, pozicije)
  * dodavanje / uređivanje sportiste (ime, pozicija/uloga, slika, info), uz mogućnost dodavanja nove pozicije direktno iz forme
  * pregled, pretraga i brisanje sportova/sportista
  * upload i trajno čuvanje slika na serveru (`backend/images`)

---

## Struktura baze podataka (Eloquent Modeli)

Struktura baze podataka je programski definisana kroz Laravel migracije i mapirana kroz sljedeće Eloquent modele unutar `app/Models/` foldera:

* **User** (tabela `users`) – Autentifikacija, uloge (`admin` / `user`).
* **Sport** (tabela `sportovi`) – id, naziv, opis, savez, slika. Relacije: `hasMany(Galerija)`, `hasMany(Pozicija)`, `hasMany(Sportista)`.
* **Galerija** (tabela `galerija`) – Slike za galeriju sporta. Relacija: `belongsTo(Sport)`.
* **Pozicija** (tabela `pozicije`) – Pozicije u sportu (Unique: `sport_id` + `naziv`). Relacija: `belongsTo(Sport)`.
* **Sportista** (tabela `sportisti`) – id, ime, uloga, info, slika. Relacija: `belongsTo(Sport)`.

> **Napomena o kaskadnom brisanju:** Svi strani ključevi (`sport_id`) u migracijama koriste `.onDelete('cascade')`. Brisanjem sporta, sistem automatski briše sve povezane slike u galeriji, pozicije i sportiste iz baze.

---

## Pokretanje projekta

### 1. Korak: Konfiguracija Laravel Backenda

1. Pokrenite **XAMPP** (Apache i MySQL server).
2. Uđite u svoj phpMyAdmin i kreirajte potpuno praznu bazu podataka pod nazivom: `laravel_sportovi`.
3. U korijenu Laravel projekta otvorite `.env` fajl i podesite konekciju sa bazom:

    ```env
    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=laravel_sportovi
    DB_USERNAME=root
    DB_PASSWORD=

    SESSION_DRIVER=file
    ```

### 2. Korak: Pokretanje migracija i seeding baze

Otvorite terminal u korijenu Laravel projekta i pokrenite komandu za automatsku izgradnju tabela i punjenje početnim podacima (uključujući testne korisnike):

```bash
php artisan migrate --seed
```

Za resetovanje baze u bilo kom trenutku koristite:

```bash
php artisan migrate:fresh --seed
```

Nakon prve migracije, u `.env` fajlu vratite driver za sesije na bazu podataka:

```env
SESSION_DRIVER=database
```

### 3. Korak: Pokretanje Backend servera

```bash
php artisan serve
```

Backend će biti dostupan na adresi: `http://127.0.0.1:8003/`.

Testiranje API-ja: Otvorite `http://127.0.0.1:8003/api/sportovi` da provjerite ispravnost JSON ispisa.

### 4. Korak: Pokretanje Frontenda (React + Vite)

Otvorite poseban terminal za frontend folder i pokrenite:

```bash
cd frontend
npm install
npm run dev
```

Aplikacija će se pokrenuti na adresi `http://localhost:5173`.

---

## Testni podaci za prijavu (Credentials)

Za potrebe testiranja aplikacije i evaluacije mentora, u bazu su kroz Seeder ubačena dva profila korisnika:

| Uloga (Role) | Email Adresa | Lozinka | Pristup Admin Panelu |
|---|---|---|---|
| Administrator | admin@sport.ba | admin123 | DA (Puni CRUD pristup) |
| Obični Korisnik | user@sport.ba | user123 | NE (Skriveno iz menija i blokirano) |
```
