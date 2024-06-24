import { Suspense, lazy } from "react";
const CommonBanner = lazy(() =>
  import("../../Shared/CommonBanner/CommonBanner")
);
// import CommonBanner from "../../Shared/CommonBanner/CommonBanner";
import { useLoaderData } from "react-router-dom";
import ServiceDetails from "../ServiceDetails/ServiceDetails";
import { Helmet } from "react-helmet-async";
import ThreeDotSpinner from "../../Shared/ThreeDotSpinner/ThreeDotSpinner";
// import IorEorService from '../IorEorService/IorEorService';

const Services = () => {
  const data = useLoaderData();
  const services = data?.servicetitle;
  // console.log(services, "services");

  // const { title } = useParams();
  return (
    <div>
      <Helmet>
        <title>{services?.title} | CDZ Logistics</title>
        <meta name="description" content={`${services?.short_description}`} />
        <link
          rel="canonical"
          href={`https://cdzlogistics.com/service/${services?.title}`}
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

      {/* added new code-> go to Routes file  */}
      {/* showing ior and eor in new component that's why comment out this code  */}
      {/* {
                title === 'IOR & EOR' ? <IorEorService></IorEorService> :
                    <ServiceDetails services ={services ? services : ''}></ServiceDetails>
            } */}
      <Suspense
        fallback={
          <div className="flex justify-center items-center">
            <ThreeDotSpinner />
          </div>
        }
      >
        <ServiceDetails services={services ? services : ""}></ServiceDetails>
      </Suspense>
    </div>
  );
};

export default Services;
