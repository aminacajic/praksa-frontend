import { useRef, useState } from "react";
import FormGroup from "../components/FormGroup.jsx";

export default function Login() {
  const emailRef = useRef();
  const passwordRef = useRef();
  
  const [greska, setGreska] = useState(""); 
  const [ucitavanje, setUcitavanje] = useState(false);

  async function obradiSubmit(e) {
  e.preventDefault();
  setGreska("");
  setUcitavanje(true);

  const podaci = {
    email: emailRef.current.value.trim(),
    password: passwordRef.current.value,
  };

  try {
    const ruterOdgovor = await fetch("http://127.0.0.1:8003/api/login", {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
        "Accept": "application/json",
      },
      body: JSON.stringify(podaci),
    });

    const rezultat = await ruterOdgovor.json();

    if (!ruterOdgovor.ok) {
      throw new Error(rezultat.message || "Neuspješna prijava");
    }

    localStorage.setItem("auth_token", rezultat.access_token);
    localStorage.setItem("user_role", rezultat.user.role);

    window.location.href = "/"; 
    
  } catch (err) {
    setGreska(err.message);
  } finally {
    setUcitavanje(false);
  }
}

  return (
    <div className="login-kontejner">
      <div className="login-kartica">
        <h2>Prijava</h2>
        
        {greska && (
          <div style={{ color: "var(--boja-crvena)", marginBottom: "15px", textAlign: "center", fontSize: "14px" }}>
            {greska}
          </div>
        )}
        
        <form onSubmit={obradiSubmit}>
          <FormGroup label="Email adresa:" htmlFor="login-email">
            <input
              type="email"
              id="login-email"
              ref={emailRef}
              className="login-input"
              required
              placeholder="npr. admin@sport.ba"
              disabled={ucitavanje}
            />
          </FormGroup>

          <FormGroup label="Lozinka:" htmlFor="login-password">
            <input
              type="password"
              id="login-password"
              ref={passwordRef}
              className="login-input"
              required
              placeholder="••••••••"
              disabled={ucitavanje}
            />
          </FormGroup>

          <button type="submit" className="btn-login" disabled={ucitavanje}>
            {ucitavanje ? "Prijava u toku..." : "Prijavi se"}
          </button>
        </form>
      </div>
    </div>
  );
}