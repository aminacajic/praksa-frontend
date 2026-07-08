import { Navigate } from "react-router-dom";

export default function AdminRoute({ children }) {
  const token = localStorage.getItem("auth_token");
  const uloga = localStorage.getItem("user_role");

  if (!token) {
    return <Navigate to="/login" replace />;
  }

  if (uloga !== "admin") {
    return <Navigate to="/" replace />;
  }

  return children;
}