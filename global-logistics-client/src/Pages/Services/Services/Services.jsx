import { Suspense, lazy } from "react";
const CommonBanner = lazy(() =>
  import("../../Shared/CommonBanner/CommonBanner")
);
import ServiceDetails from "../ServiceDetails/ServiceDetails";
import { Helmet } from "react-helmet-async";
import ThreeDotSpinner from "../../Shared/ThreeDotSpinner/ThreeDotSpinner";

const Services = ({ services }) => {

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
            services?.metaAuthor || "air-freight"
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
      </Suspense>
      {services && <ServiceDetails services={services}></ServiceDetails>}
    </div>
  );
};

export default Services;
