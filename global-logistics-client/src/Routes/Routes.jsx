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
        loader: () => fetch('https://api.npoint.io/5b0d9866154777831bd2')
      },

      // about route 
      {
        path: '/about-us',
        element: <AboutUs></AboutUs>
      },
      {
        path: '/request-quote',
        element: <RequestQuote></RequestQuote>
      },
      {
        path: '/faq',
        element: <FAQ></FAQ>
      },
      {
        path: '/resources/',
        element: <Resources></Resources>,
        children: [
          {
            path: '/resources/',
            element: <CompanyProfile></CompanyProfile>
          },
          {
            path: '/resources/brochure',
            element: <CompanyBrochure></CompanyBrochure>
          }
        ]
      },
     

      // dynamic service route 
      {
        path: '/service/:id',
        element: <Services></Services>,
        loader: ({ params }) => fetch(`https://api.npoint.io/5b0d9866154777831bd2/${params.id}`)
      },
     
      {
        path: '/contact',
        element: <Contact></Contact>
      },
      {
        path: '*',
        element: <NotFound></NotFound>
      }
    ]
  },

])