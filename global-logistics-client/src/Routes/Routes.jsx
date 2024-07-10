import { Suspense, lazy } from "react";
import { createBrowserRouter, useLoaderData } from "react-router-dom";
import Blogs from "../Pages/Blogs/Blogs/Blogs";
import BlogDetails from "../Pages/Blogs/BlogDetails/BlogDetails";
import ThreeDotSpinner from "../Pages/Shared/ThreeDotSpinner/ThreeDotSpinner";
const Main = lazy(() => import("../Layout/Main"));
const Home = lazy(() => import("../Pages/Home/Home/Home"));
const AboutUs = lazy(() => import("../Pages/AboutUs/AboutUs/AboutUs"));
const Contact = lazy(() => import("../Pages/Contact/Contact/Contact"));
const RequestQuote = lazy(() =>
  import("../Pages/RequestQuote/RequestQuote/RequestQuote")
);
const FAQ = lazy(() => import("../Pages/FAQ/FAQ/FAQ"));
const Services = lazy(() => import("../Pages/Services/Services/Services"));
const Resources = lazy(() => import("../Pages/Resources/Resources/Resources"));
const CompanyProfile = lazy(() =>
  import("../Pages/Resources/CompanyProfile/CompanyProfile")
);
const CompanyBrochure = lazy(() =>
  import("../Pages/Resources/CompanyBrochure/CompanyBrochure")
);
const Excellence = lazy(() =>
  import("../Pages/Excellence/Excellence/Excellence")
);
const IorEorServices = lazy(() =>
  import("../Pages/Services/IorEorServices/IorEorServices")
);
const NotFound = lazy(() => import("../Pages/NotFound/NotFound"));

const ServiceLoader = async ({ params }) => {
  const response = await fetch(`https://backend.cdzlogistics.com/api/service/${params?.metaAuthor}`);
  if (!response.ok) {
    return { notFound: true };
  }
  const data = await response.json();
  return { data };
};

const ServicesWithLoader = () => {
  const { data, notFound } = useLoaderData();

  if (notFound) {
    return (
      <Suspense fallback={<div className="flex justify-center items-center"><ThreeDotSpinner /></div>}>
        <NotFound />
      </Suspense>
    );
  }
  return (
    <Suspense fallback={<div className="flex justify-center items-center"><ThreeDotSpinner /></div>}>
      <Services services={data.servicetitle} />
    </Suspense>
  );
};


export const router = createBrowserRouter([
  {
    path: "/",
    element: (
      <Suspense
        fallback={
          <div className="flex justify-center items-center">
            <ThreeDotSpinner />
          </div>
        }
      >
        <Main />
      </Suspense>
    ),
    children: [
      {
        path: "/",
        element: (
          <Suspense
            fallback={
              <div className="flex justify-center items-center">
                <ThreeDotSpinner />
              </div>
            }
          >
            <Home />
          </Suspense>
        ),
      },

      // about route
      {
        path: "/about-us",
        element: (
          <Suspense
            fallback={
              <div className="flex justify-center items-center">
                <ThreeDotSpinner />
              </div>
            }
          >
            <AboutUs />
          </Suspense>
        ),
      },
      {
        path: "/excellence",
        element: (
          <Suspense
            fallback={
              <div className="flex justify-center items-center">
                <ThreeDotSpinner />
              </div>
            }
          >
            <Excellence />
          </Suspense>
        ),
      },
      {
        path: "/request-quote",
        element: (
          <Suspense
            fallback={
              <div className="flex justify-center items-center">
                <ThreeDotSpinner />
              </div>
            }
          >
            <RequestQuote />
          </Suspense>
        ),
      },
      {
        path: "/faq",
        element: (
          <Suspense
            fallback={
              <div className="flex justify-center items-center">
                <ThreeDotSpinner />
              </div>
            }
          >
            <FAQ />
          </Suspense>
        ),
      },
      {
        path: "/resources",
        element: (
          <Suspense
            fallback={
              <div className="flex justify-center items-center">
                <ThreeDotSpinner />
              </div>
            }
          >
            <Resources />
          </Suspense>
        ),
        children: [
          {
            path: "/resources",
            element: (
              <Suspense
                fallback={
                  <div className="flex justify-center items-center">
                    <ThreeDotSpinner />
                  </div>
                }
              >
                <CompanyProfile />
              </Suspense>
            ),
          },
          {
            path: "/resources/brochure",
            element: (
              <Suspense
                fallback={
                  <div className="flex justify-center items-center">
                    <ThreeDotSpinner />
                  </div>
                }
              >
                <CompanyBrochure />
              </Suspense>
            ),
          },
        ],
      },

      // dynamic service route
      // {
      //   path: "/service/:metaAuthor",
      //   element: (
      //     <Suspense
      //       fallback={
      //         <div className="flex justify-center items-center">
      //           <ThreeDotSpinner />
      //         </div>
      //       }
      //     >
      //       <Services />
      //     </Suspense>
      //   ),
      //   loader: ({ params }) =>
      //     fetch(
      //       `https://backend.cdzlogistics.com/api/service/${params?.metaAuthor}`
      //     ),
      // },
      {
        path: "service/:metaAuthor",
        element: <ServicesWithLoader />,
        loader: ServiceLoader,
      },

      // added new code show ior and eor
      {
        path: "/service/ior-eor-solutions",
        element: (
          <Suspense
            fallback={
              <div className="flex justify-center items-center">
                <ThreeDotSpinner />
              </div>
            }
          >
            <IorEorServices />
          </Suspense>
        ),
      },

      // Blogs
      {
        path: "/blog",
        element: (
          <Suspense
            fallback={
              <div className="flex justify-center items-center">
                <ThreeDotSpinner />
              </div>
            }
          >
            <Blogs />
          </Suspense>
        ),
      },

      {
        path: "/blog/:blogId",
        element: (
          <Suspense
            fallback={
              <div className="flex justify-center items-center">
                <ThreeDotSpinner />
              </div>
            }
          >
            <BlogDetails />
          </Suspense>
        ),
      },

      // Contact
      {
        path: "/contact",
        element: (
          <Suspense
            fallback={
              <div className="flex justify-center items-center">
                <ThreeDotSpinner />
              </div>
            }
          >
            <Contact />
          </Suspense>
        ),
      },
      {
        path: "*",
        element: (
          <Suspense
            fallback={
              <div className="flex justify-center items-center">
                <ThreeDotSpinner />
              </div>
            }
          >
            <NotFound />
          </Suspense>
        ),
      },
    ],
  },
]);
