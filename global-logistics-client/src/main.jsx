import React from "react";
import ReactDOM from "react-dom/client";
import "./index.css";
import { RouterProvider } from "react-router-dom";
import { router } from "./Routes/Routes";
import ServiceProvider from "./Provider/ServiceProvider";
import { HelmetProvider } from "react-helmet-async";

ReactDOM.createRoot(document.getElementById("root")).render(
  <React.StrictMode>
    <HelmetProvider>
      <ServiceProvider>
        <RouterProvider router={router}></RouterProvider>
      </ServiceProvider>
    </HelmetProvider>
  </React.StrictMode>
);
