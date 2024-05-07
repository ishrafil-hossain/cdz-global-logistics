import React from "react";
import CommonBanner from "../../Shared/CommonBanner/CommonBanner";
import { useLoaderData, useParams } from "react-router-dom";
import ServiceDetails from "../ServiceDetails/ServiceDetails";
import { Helmet } from "react-helmet-async";
// import IorEorService from '../IorEorService/IorEorService';

const Services = () => {
  const data = useLoaderData();
  const services = data?.servicetitle;
  // console.log(services, "services");

  // const { title } = useParams();
  return (
    <div>
      <Helmet>
        <title>{services?.title}</title>
        <meta name="description" content={`${services?.short_description}`} />
        <link
          rel="canonical"
          href={`https://cdzlogistics.com/service/${services?.title}`}
        />
      </Helmet>

      <CommonBanner
        name={services ? services : ""}
        path="service_banner"
      ></CommonBanner>

      {/* added new code  */}
      {/* showing ior and eor in new component that's why comment out this code  */}
      {/* {
                title === 'IOR & EOR' ? <IorEorService></IorEorService> :
                    <ServiceDetails services ={services ? services : ''}></ServiceDetails>
            } */}
      <ServiceDetails services={services ? services : ""}></ServiceDetails>
    </div>
  );
};

export default Services;
