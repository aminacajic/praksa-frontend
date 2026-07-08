import { useEffect, useState } from "react";
import { NavLink, useLocation, useNavigate } from "react-router-dom";

const VISINA_HEADERA = 80; 

export default function Header() {
  const navigate = useNavigate();
  const location = useLocation();

  const [naSportovima, setNaSportovima] = useState(false);
  
  const jePrijavljen = Boolean(localStorage.getItem("auth_token"));
  const jeAdmin = localStorage.getItem("user_role") === "admin";

  useEffect(() => {
    if (location.pathname !== "/") {
      setNaSportovima(false);
      return;
    }

    function provjeriPoziciju() {
      const sekcija = document.getElementById("sportisti");
      if (!sekcija) return;
      setNaSportovima(sekcija.getBoundingClientRect().top <= VISINA_HEADERA);
    }

    provjeriPoziciju();
    window.addEventListener("scroll", provjeriPoziciju);
    return () => window.removeEventListener("scroll", provjeriPoziciju);
  }, [location.pathname]);

  function idiNaPocetnu(e) {
    e.preventDefault();
    if (!jePrijavljen) return;
    
    if (location.pathname !== "/") {
      navigate("/");
    } else {
      window.scrollTo({ top: 0, behavior: "smooth" });
    }
  }

  function idiNaSportove(e) {
    e.preventDefault();
    if (location.pathname !== "/") {
      navigate("/");
      setTimeout(() => {
        document.getElementById("sportisti")?.scrollIntoView({ behavior: "smooth" });
      }, 80);
    } else {
      document.getElementById("sportisti")?.scrollIntoView({ behavior: "smooth" });
    }
  }

  function obradiOdjavu() {
    localStorage.removeItem("auth_token");
    localStorage.removeItem("user_role"); 
    navigate("/login");
  }

  return (
    <header>
      <div>
        <img className="logo" src="./images/logo.png" alt="Logo BH sporta" />
        <h1 className={`klik-naslov ${!jePrijavljen ? "bez-kurzora" : ""}`} onClick={idiNaPocetnu}>
          BH sport
        </h1>
      </div>
      
      {jePrijavljen && (
        <nav>
          <ul>
            <li>
              <NavLink
                to="/"
                end
                onClick={idiNaPocetnu}
                className={() =>
                  location.pathname === "/" && !naSportovima ? "aktivna-ruta" : ""
                }
              >
                Početna
              </NavLink>
            </li>
            <li>
              <a href="#sportisti" onClick={idiNaSportove} className={naSportovima ? "aktivna-ruta" : ""}>
                Sportovi
              </a>
            </li>
            <li>
              <a href="#kontakt">Kontakt</a>
            </li>
            <li>
              <NavLink to="/vijesti" className={({ isActive }) => (isActive ? "aktivna-ruta" : "")}>
                Vijesti
              </NavLink>
            </li>

            {jeAdmin && (
              <li>
                <NavLink to="/admin" className={({ isActive }) => (isActive ? "aktivna-ruta" : "")}>
                  Admin
                </NavLink>
              </li>
            )}

            <li>
              <a href="#odjava" onClick={(e) => { e.preventDefault(); obradiOdjavu(); }} style={{ color: 'var(--boja-crvena)', fontWeight: '500' }}>
                Odjavi se
              </a>
            </li>
          </ul>
        </nav>
      )}
    </header>
  );
}