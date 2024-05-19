import React, { useContext } from "react";
import CommonBanner from "../../Shared/CommonBanner/CommonBanner";
import IorEorService from "../IorEorService/IorEorService";
import { Helmet } from "react-helmet-async";
import { ServiceContext } from "../../../Provider/ServiceProvider";

// const name = {
//   title: "IOR & EOR",
//   banner: "1707328379.jpg",
// };
// added new component for showing banner and details of ior-eor service
const IorEorServices = () => {
  const { services } = useContext(ServiceContext);

  let iorService;
  let name;
  if (services.length > 0) {
    iorService = services.filter((service) => service.title === "IOR & EOR");
    name = {
      title: iorService[0]?.title,
      banner: iorService[0]?.banner,
    };
  }
  // console.log(iorService[0], "from ior-eor page");
  // const name = { title, banner } = iorService[0];
  // console.log(title, banner, "from ior-eor page");
  // console.log("title:", iorService[0].title, "Banner:", iorService[0].banner);

  return (
    <div>
      <Helmet>
        <title>IOR & EOR | CDZ Logistics</title>
        <meta name="description" content="IOR & EOR description" />
        <link rel="canonical" href="https://cdzlogistics.com/ior-eor-service" />
      </Helmet>

      <CommonBanner name={name ? name : ""} path="service_banner" />
      <IorEorService />
    </div>
  );
};

export default IorEorServices;
