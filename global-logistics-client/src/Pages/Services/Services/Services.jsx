import { Suspense, lazy } from "react";
const CommonBanner = lazy(() =>
  import("../../Shared/CommonBanner/CommonBanner")
);
import { useLoaderData } from "react-router-dom";
import ServiceDetails from "../ServiceDetails/ServiceDetails";
import { Helmet } from "react-helmet-async";
import ThreeDotSpinner from "../../Shared/ThreeDotSpinner/ThreeDotSpinner";

const Services = () => {
  const data = useLoaderData();
  const services = data?.servicetitle;
  // console.log(services, "services");

  return (
    <div>
      <Helmet>
        <title>{services?.pageTitle || "CDZ service"}</title>
        <meta
          name="description"
          content={`${services?.metaDescription || "service meta description"}`}
        />
        <link
          rel="canonical"
          href={`https://cdzlogistics.com/service/${
            services?.title || "air-freight"
          }`}
        />
      </Helmet>

      <Suspense
        fallback={
          <div className="flex justify-center items-center">
            <ThreeDotSpinner />
          </div>
        }
      >
        <CommonBanner
          name={services ? services : ""}
          path="service_banner"
        ></CommonBanner>
        <ServiceDetails services={services ? services : ""}></ServiceDetails>
      </Suspense>

      {/* <Suspense
        fallback={
          <div className="flex justify-center items-center">
            <ThreeDotSpinner />
          </div>
        }
      >
        <ServiceDetails services={services ? services : ""}></ServiceDetails>
      </Suspense> */}
    </div>
  );
};

export default Services;
