# BH Sport – Baza sportista Bosne i Hercegovine (Laravel + React Verzija)

Web aplikacija za prikaz sportova i sportista Bosne i Hercegovine, sa naprednim administratorskim panelom za upravljanje podacima. Sistem je u potpunosti refaktorisan – stari proceduralni PHP kod zamijenjen je **Laravel Frameworkom** organizovanim prema **MVC arhitekturi**, dok je frontend realizovan u **Reactu (Vite)**.

---

# Novo u ovoj verziji (Laravel + React)

- **Laravel Sanctum autentifikacija:** Implementiran kompletan sistem prijave (Login) i odjave (Logout) zasnovan na API tokenima (`Bearer token` proslijeđen kroz React Axios/Fetch zaglavlja).

- **Autorizacija i uloge (Roles):**
  - `user` ima pristup javnim dijelovima aplikacije (Početna, Sportovi, Vijesti).
  - `admin` ima ekskluzivan pristup kompletnom CRUD administratorskom panelu.

- **Zaštićene rute (Protected & Admin Routes):**
  - Frontend dinamički sakriva Admin sekciju iz navigacije za obične korisnike.
  - Direktan pokušaj pristupa stranici `/admin` programski je blokiran ukoliko korisnik nema administratorska prava.

- **Eloquent ORM i migracije:**
  - Struktura baze podataka i početni podaci kontrolišu se kroz Laravel migracije i Seedere.

---

# Tehnologije

- **Frontend:** React (Vite), JavaScript, CSS3
- **Backend:** Laravel Framework
- **Baza podataka:** MySQL (XAMPP)

---

# Eksterni API

- **DummyJSON** – za stranicu Vijesti (sportski artikli)

---

# Funkcionalnosti

- Pregled svih sportova sa pretragom.
- Pregled detalja sporta:
  - galerija slika
  - lista sportista sa pretragom
- Pregled detalja sportiste:
  - biografija
  - najveći uspjesi
- Pregled vijesti – dohvat artikala sa eksternog API-ja (Fetch API).

### Admin panel

- dodavanje i uređivanje sportova
  - naziv
  - opis
  - savez
  - slika
  - galerija
  - pozicije
- dodavanje i uređivanje sportista
  - ime
  - pozicija/uloga
  - slika
  - informacije
- mogućnost dodavanja nove pozicije direktno iz forme
- pregled, pretraga i brisanje sportova i sportista
- upload i trajno čuvanje slika na serveru (`backend/public/images`)

---

# Struktura baze podataka (Eloquent modeli)

Struktura baze podataka definisana je kroz Laravel migracije i mapirana sljedećim Eloquent modelima u folderu `app/Models/`.

## User (`users`)

- autentifikacija
- uloge (`admin` i `user`)

## Sport (`sportovi`)

Polja:

- id
- naziv
- opis
- savez
- slika

Relacije:

- hasMany(Galerija)
- hasMany(Pozicija)
- hasMany(Sportista)

## Galerija (`galerija`)

Relacije:

- belongsTo(Sport)

## Pozicija (`pozicije`)

- jedinstvena kombinacija (`sport_id`, `naziv`)

Relacije:

- belongsTo(Sport)

## Sportista (`sportisti`)

Polja:

- id
- ime
- uloga
- info
- slika

Relacije:

- belongsTo(Sport)

> **Napomena:** Svi strani ključevi (`sport_id`) koriste `onDelete('cascade')`, tako da se prilikom brisanja sporta automatski brišu svi povezani sportisti, galerija i pozicije.

---

# Pokretanje projekta

## 0. Kloniranje projekta

Ako projekat pokrećete prvi put:

```bash
git clone https://github.com/aminacajic/praksa-frontend.git
cd praksa-frontend
```

Ako je projekat već kloniran:

```bash
git checkout laravel-react
git pull origin laravel-react
```

---

# 1. Backend (Laravel + XAMPP)

## Pokrenite XAMPP

Pokrenite:

- Apache
- MySQL

### MacOS

Ako MySQL neće da se pokrene zbog konflikta na portu **3306**, ugasite sistemski MySQL:

```bash
sudo pkill -x mysqld
```

Nakon toga ponovo pokrenite MySQL iz XAMPP-a.

---

## Smještaj projekta

### macOS

```text
/Applications/XAMPP/xamppfiles/htdocs/praksa/
```

### Windows

```text
C:\xampp\htdocs\praksa\
```

---

## Ulazak u backend

```bash
cd backend
```

---

## Podesite `.env`

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel_sportovi
DB_USERNAME=root
DB_PASSWORD=

SESSION_DRIVER=file
```

---

# 2. Kreiranje baze i migracije

Otvorite novi terminal u VS Code-u unutar foldera **backend**.

## Kreiranje baze

### macOS

```bash
/Applications/XAMPP/xamppfiles/bin/mysqladmin -u root create laravel_sportovi
```

### Windows

```bash
C:\xampp\mysql\bin\mysqladmin -u root create laravel_sportovi
```

---

## Pokretanje migracija i Seedera

```bash
php artisan migrate --seed
```

Za potpuno resetovanje baze:

```bash
php artisan migrate:fresh --seed
```

Nakon prve uspješne migracije možete vratiti:

```env
SESSION_DRIVER=database
```

---

# 3. Pokretanje Laravel servera

Pokrenite backend:

```bash
php artisan serve --port=8003
```

Backend će biti dostupan na:

```
http://127.0.0.1:8003
```

---

## Test API-ja

Otvorite:

```
http://127.0.0.1:8003/api/sportovi
```

Ako dobijete JSON odgovor, backend radi ispravno.

---

# Rješavanje problema sa portom 8003

## Windows

Pronađite proces:

```bash
netstat -ano | findstr :8003
```

Zatim ga ugasite:

```bash
taskkill /PID <PID_broj> /F
```

---

## macOS / Linux

Pronađite proces:

```bash
lsof -i :8003
```

Ugasite ga:

```bash
kill -9 <PID_broj>
```

---

# 4. Pokretanje React frontenda

Otvorite novi terminal.

```bash
cd frontend
npm install
npm run dev
```

Frontend će biti dostupan na:

```
http://localhost:5173
```

API zahtjevi automatski se šalju na:

```
http://127.0.0.1:8003/api/
```

---

# Produkcijski build

```bash
cd frontend
npm run build
```

---

# Testni podaci za prijavu

Za potrebe testiranja aplikacije kroz Laravel Seeder kreirana su dva korisnička naloga.

| Uloga | Email | Lozinka | Admin panel |
|-------|-------|----------|-------------|
| Administrator | admin@sport.ba | admin123 | Da |
| Korisnik | user@sport.ba | user123 | Ne |

---
