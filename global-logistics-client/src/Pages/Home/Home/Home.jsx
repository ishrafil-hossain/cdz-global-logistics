import { Suspense, lazy } from "react";
const Banner = lazy(() => import("../Banner/Banner"));
const OurServices = lazy(() => import("../OurServices/OurServices"));
const WorkFlow = lazy(() => import("../WorkFlow/WorkFlow"));
const CompanyOverviews = lazy(() =>
  import("../CompanyOverviews/CompanyOverviews")
);
const Statistics = lazy(() => import("../Statistics/Statistics"));
import { Helmet } from "react-helmet-async";
import ThreeDotSpinner from "../../Shared/ThreeDotSpinner/ThreeDotSpinner";

const Home = () => {
  return (
    <div>
      <Helmet>
        <title>Leading Logistics Company in Bangladesh | CDZ Logistics</title>
        <meta
          name="description"
          content="Your trusted global logistics company in Bangladesh. From freight forwarding to supply chain management, we deliver efficiency and reliability."
        />
        <link rel="canonical" href="https://cdzlogistics.com/contact" />
      </Helmet>

      <Suspense
        fallback={
          <div className="flex justify-center items-center">
            <ThreeDotSpinner />
          </div>
        }
      >
        <Banner />
        <Suspense
          fallback={
            <div className="flex justify-center items-center">
              <ThreeDotSpinner />
            </div>
          }
        >
          <OurServices />
          <CompanyOverviews />
          <WorkFlow />
          <Statistics />
        </Suspense>
      </Suspense>

      {/* <Banner />
      <OurServices />
      <CompanyOverviews />
      <WorkFlow />
      <Statistics /> */}
    </div>
  );
};

export default Home;
