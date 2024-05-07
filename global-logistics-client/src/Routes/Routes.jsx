import { Suspense, lazy } from "react";
import { createBrowserRouter } from "react-router-dom";
// import Main from "../Layout/Main";
// import Home from "../Pages/Home/Home/Home";
const Main = lazy(() => import("../Layout/Main"));
const Home = lazy(() => import("../Pages/Home/Home/Home"));
import AboutUs from "../Pages/AboutUs/AboutUs/AboutUs";
import Contact from "../Pages/Contact/Contact/Contact";
import NotFound from "../Pages/NotFound/NotFound";
import RequestQuote from "../Pages/RequestQuote/RequestQuote/RequestQuote";
import FAQ from "../Pages/FAQ/FAQ/FAQ";
import Services from "../Pages/Services/Services/Services";
import Resources from "../Pages/Resources/Resources/Resources";
import CompanyProfile from "../Pages/Resources/CompanyProfile/CompanyProfile";
import CompanyBrochure from "../Pages/Resources/CompanyBrochure/CompanyBrochure.JSX";
import Excellence from "../Pages/Excellence/Excellence/Excellence";
import IorEorService from "../Pages/Services/IorEorService/IorEorService";
import IorEorServices from "../Pages/Services/IorEorServices/IorEorServices";

export const router = createBrowserRouter([
  {
    path: "/",
    element: (
      <Suspense fallback={<div>loading...from suspense Home</div>}>
        <Main />
      </Suspense>
    ),
    children: [
      {
        path: "/",
        element: (
          <Suspense fallback={<div>loading...from suspense Home</div>}>
            <Home />
          </Suspense>
        ),
      },

      // about route
      {
        path: "/about-us",
        element: <AboutUs></AboutUs>,
      },
      {
        path: "/excellence",
        element: <Excellence></Excellence>,
      },
      {
        path: "/request-quote",
        element: <RequestQuote></RequestQuote>,
      },
      {
        path: "/faq",
        element: <FAQ></FAQ>,
      },
      {
        path: "/resources",
        element: <Resources></Resources>,
        children: [
          {
            path: "/resources",
            element: <CompanyProfile></CompanyProfile>,
          },
          {
            path: "/resources/brochure",
            element: <CompanyBrochure></CompanyBrochure>,
          },
        ],
      },

      // dynamic service route
      {
        path: "/service/:title",
        element: <Services></Services>,
        loader: ({ params }) =>
          fetch(`http://127.0.0.1:8000/api/service/${params.title}`),
      },

      // added new code show ior and eor
      {
        path: "/ior-eor-service",
        element: <IorEorServices />,
      },

      {
        path: "/contact",
        element: <Contact></Contact>,
      },
      {
        path: "*",
        element: <NotFound></NotFound>,
      },
    ],
  },
]);
