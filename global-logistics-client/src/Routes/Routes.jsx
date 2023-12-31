import { createBrowserRouter } from "react-router-dom";
import Main from "../Layout/Main";
import Home from "../Pages/Home/Home/Home";
import AboutUs from "../Pages/AboutUs/AboutUs/AboutUs";
import Contact from "../Pages/Contact/Contact/Contact";
import NotFound from "../Pages/NotFound/NotFound";
import RequestQuote from "../Pages/RequestQuote/RequestQuote/RequestQuote";
import FAQ from "../Pages/FAQ/FAQ/FAQ";
import ServiceDetails from "../Pages/Services/ServiceDetails/ServiceDetails";
import Services from "../Pages/Services/Services/Services";
import Resources from "../Pages/Resources/Resources/Resources";
import CompanyProfile from "../Pages/Resources/CompanyProfile/CompanyProfile";
import CompanyBrochure from "../Pages/Resources/CompanyBrochure/CompanyBrochure.JSX";


export const router = createBrowserRouter([
  {
    path: '/',
    element: <Main></Main>,
    children: [
      {
        path: '/',
        element: <Home></Home>,
        loader: () => fetch('http://127.0.0.1:8000/api/service')
      },

      // about route 
      {
        path: '/about-us',
        element: <AboutUs></AboutUs>,
        loader: () => fetch('http://127.0.0.1:8000/api/companyMission')
      },
      {
        path: '/request-quote',
        element: <RequestQuote></RequestQuote>,
        loader: () => fetch('http://127.0.0.1:8000/api/requestquote')
      },
      {
        path: '/faq',
        element: <FAQ></FAQ>
      },
      {
        path: '/resources',
        element: <Resources></Resources>,
        loader: () => fetch('http://127.0.0.1:8000/api/resource'),
        children: [
          {
            path: '/resources',
            element: <CompanyProfile></CompanyProfile>,
            loader: () => fetch('http://127.0.0.1:8000/api/resource')
          },
          {
            path: '/resources/brochure',
            element: <CompanyBrochure></CompanyBrochure>,
            loader: () => fetch('http://127.0.0.1:8000/api/resource')
          }
        ]
      },


      // dynamic service route 
      {
        path: '/service/:title',
        element: <Services></Services>,
        loader: ({ params }) => fetch(`http://127.0.0.1:8000/api/service/${params.title}`)
      },

      {
        path: '/contact',
        element: <Contact></Contact>,
        loader: () => fetch('http://127.0.0.1:8000/api/contactUsBanner')
      },
      {
        path: '*',
        element: <NotFound></NotFound>
      }
    ]
  },

])