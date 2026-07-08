import { useState, useEffect } from "react";

const API_URL = "http://127.0.0.1:8003"; 

export function useSportoviData() {
  const [sportovi, setSportovi] = useState([]);
  const [ucitavanje, setUcitavanje] = useState(true);
  const [greska, setGreska] = useState(null);

  const popraviPutanju = (putanja) => {
    if (!putanja || putanja.startsWith("http")) return putanja;
    const cistaPutanja = putanja.startsWith(".") ? putanja.substring(1) : putanja;
    return `${API_URL}${cistaPutanja.startsWith("/") ? cistaPutanja : "/" + cistaPutanja}`;
  };

  const osvjeziPodatke = () => {
    setUcitavanje(true);
    fetch(`${API_URL}/api/sportovi`) 
      .then((res) => {
        if (!res.ok) throw new Error("Greška pri učitavanju sa Laravel backend-a");
        return res.json();
      })
      .then((data) => {
        const mapiraniPodaci = data.map((sport) => ({
          ...sport,
          slika: popraviPutanju(sport.slika),
          galerija: (sport.galerija || []).map((gSlika) => popraviPutanju(gSlika)),
          sportisti: (sport.sportisti || []).map((sportista) => ({
            ...sportista,
            slika: popraviPutanju(sportista.slika),
          })),
        }));

        setSportovi(mapiraniPodaci);
        setGreska(null);
      })
      .catch((err) => setGreska(err.message))
      .finally(() => setUcitavanje(false));
  };

  const izvrsiPretragu = (pojam) => {
    setUcitavanje(true);
    fetch(`${API_URL}/api/sportovi/pretraga?pojam=${encodeURIComponent(pojam)}`) 
      .then((res) => {
        if (!res.ok) throw new Error("Greška prilikom pretrage na serveru.");
        return res.json();
      })
      .then((data) => {
        const mapiraniPodaci = data.map((sport) => ({
          ...sport,
          slika: popraviPutanju(sport.slika),
          galerija: (sport.galerija || []).map((gSlika) => popraviPutanju(gSlika)),
          sportisti: (sport.sportisti || []).map((s) => ({
            ...s,
            slika: popraviPutanju(s.slika),
          })),
        }));
        setSportovi(mapiraniPodaci);
        setGreska(null);
      })
      .catch((err) => setGreska(err.message))
      .finally(() => setUcitavanje(false));
  };

  useEffect(() => {
    osvjeziPodatke();
  }, []);

  function sacuvajSport(podaciSporta, isEdit = false) {
    const token = localStorage.getItem("auth_token");
    const formData = new FormData();
    
    formData.append("naziv", podaciSporta.naziv);
    formData.append("opis", podaciSporta.opis);
    formData.append("savez", podaciSporta.savez);
    formData.append("pozicije", JSON.stringify(podaciSporta.pozicije));

    if (podaciSporta.slika) {
      formData.append("slika", podaciSporta.slika);
    }

    if (podaciSporta.galerija && podaciSporta.galerija.length > 0) {
      podaciSporta.galerija.forEach((fajl) => {
        formData.append("galerija[]", fajl);
      });
    }

    const url = isEdit 
      ? `${API_URL}/api/sportovi/${podaciSporta.id}` 
      : `${API_URL}/api/sportovi`;

    if (isEdit) {
      formData.append("_method", "PUT");
    }

    fetch(url, {
      method: "POST",
      headers: {
        "Accept": "application/json", 
        "Authorization": `Bearer ${token}` 
      },
      body: formData,
    })
      .then(async (res) => {
        if (!res.ok) {
          const greskaSaServera = await res.json();
          const poruka = typeof greskaSaServera === 'object' 
            ? Object.values(greskaSaServera).flat().join("\n") 
            : greskaSaServera.poruka;
          throw new Error(poruka || "Greška na serveru.");
        }
        return res.json();
      })
      .then((odgovor) => {
        alert(odgovor.poruka);
        osvjeziPodatke();
      })
      .catch((err) => alert(err.message));
  }

  function obrisiSport(sportId) {
    if (!window.confirm("Da li ste sigurni da želite obrisati cijeli ovaj sport i sve njegove sportiste?")) return;
    
    const token = localStorage.getItem("auth_token"); 

    fetch(`${API_URL}/api/sportovi/${sportId}`, {
      method: "DELETE",
      headers: {
        "Accept": "application/json",
        "Authorization": `Bearer ${token}` 
      }
    })
      .then((res) => {
        if (!res.ok) throw new Error("Greška na serveru prilikom brisanja sporta.");
        return res.json();
      })
      .then((odgovor) => {
        alert(odgovor.poruka);
        osvjeziPodatke();
      })
      .catch((err) => alert(err.message));
  }

  function sacuvajSportistu(sportId, podaciSportiste, sportistaIdZaIzmjenu) {
    const isEdit = !!sportistaIdZaIzmjenu;
    const token = localStorage.getItem("auth_token"); 
    const formData = new FormData();
    
    formData.append("sportId", sportId);
    formData.append("ime", podaciSportiste.ime);
    formData.append("uloga", podaciSportiste.uloga);
    formData.append("info", podaciSportiste.info);

    if (podaciSportiste.slika) {
      formData.append("slika", podaciSportiste.slika);
    }

    const url = isEdit 
      ? `${API_URL}/api/sportisti/${sportistaIdZaIzmjenu}` 
      : `${API_URL}/api/sportisti`;

    if (isEdit) {
      formData.append("_method", "PUT");
    }

    fetch(url, { 
      method: "POST", 
      headers: {
        "Accept": "application/json", 
        "Authorization": `Bearer ${token}` 
      },
      body: formData 
    })
      .then(async (res) => {
        if (!res.ok) {
          const greskaSaServera = await res.json();
          const poruka = typeof greskaSaServera === 'object' 
            ? Object.values(greskaSaServera).flat().join("\n") 
            : greskaSaServera.poruka;
          throw new Error(poruka || "Greška na serveru.");
        }
        return res.json();
      })
      .then((odgovor) => { 
        alert(odgovor.poruka); 
        osvjeziPodatke(); 
      })
      .catch((err) => alert(err.message));
  }

  function obrisiSportistu(sportistaId, ime) {
    if (!window.confirm(`Da li ste sigurni da želite obrisati sportistu ${ime}?`)) return;
    
    const token = localStorage.getItem("auth_token"); 

    fetch(`${API_URL}/api/sportisti/${sportistaId}`, {
      method: "DELETE", 
      headers: {
        "Accept": "application/json", 
        "Authorization": `Bearer ${token}` 
      }
    })
      .then((res) => {
        if (!res.ok) throw new Error("Greška na serveru prilikom brisanja sportiste.");
        return res.json();
      })
      .then((odgovor) => {
        alert(odgovor.poruka);
        osvjeziPodatke();
      })
      .catch((err) => alert(err.message));
  }

  return {
    sportovi,
    ucitavanje,
    greska,
    izvrsiPretragu,
    sacuvajSport,
    obrisiSport,
    sacuvajSportistu,
    obrisiSportistu,
  };
}