import { Route, Routes, Navigate } from "react-router-dom";
import Header from "./components/Header.jsx";
import Footer from "./components/Footer.jsx";
import Pocetna from "./pages/Pocetna.jsx";
import SportDetalj from "./pages/SportDetalj.jsx";
import SportistaDetalj from "./pages/SportistaDetalj.jsx";
import Vijesti from "./pages/Vijesti.jsx";
import Admin from "./pages/Admin.jsx";
import Login from "./pages/Login.jsx";
import ProtectedRoute from "./components/ProtectedRoute.jsx"; 
import AdminRoute from "./components/AdminRoute.jsx"; // 🌟 Uvezi novi AdminRoute čuvar

export default function App() {
  return (
    <>
      <Header />
      <main>
        <Routes>
          {/* Javna ruta */}
          <Route path="/login" element={<Login />} />

          {/* Rute za sve prijavljene */}
          <Route path="/" element={<ProtectedRoute><Pocetna /></ProtectedRoute>} />
          <Route path="/sport/:id" element={<ProtectedRoute><SportDetalj /></ProtectedRoute>} />
          <Route path="/sportista/:sportId/:sportistaId" element={<ProtectedRoute><SportistaDetalj /></ProtectedRoute>} />
          <Route path="/vijesti" element={<ProtectedRoute><Vijesti /></ProtectedRoute>} />

          {/* samo za admina */}
          <Route path="/admin" element={<AdminRoute><Admin /></AdminRoute>} />

          <Route path="*" element={<Navigate to="/" replace />} />
        </Routes>
      </main>
      <Footer />
    </>
  );
}