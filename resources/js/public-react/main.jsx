
import React from "react";
import { createRoot } from "react-dom/client";

import "./styles/public-react.css";
import "./styles/immersive-home.css";

import Home from "./pages/Home";
import About from "./pages/About";

const pathname = window.location.pathname.toLowerCase();

const Page =
  pathname === "/about" ||
  pathname.includes("preview-about")
    ? About
    : Home;

const rootElement = document.getElementById("react-root");

if (rootElement) {
  createRoot(rootElement).render(
    <React.StrictMode>
      <Page />
    </React.StrictMode>
  );
}
