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
  let metaTitle;
  let metaDescription;
  if (services.length > 0) {
    iorService = services.filter((service) => service.title === "IOR & EOR");
    name = {
      title: iorService[0]?.title,
      banner: iorService[0]?.banner,
    };
    metaTitle = iorService[0]?.pageTitle;
    metaDescription = iorService[0]?.metaDescription;

  }
  // console.log(iorService[0], "from ior-eor page");
  // const name = { title, banner } = iorService[0];
  // console.log(title, banner, "from ior-eor page");
  // console.log("title:", iorService[0].title, "Banner:", iorService[0].banner);

  return (
    <div>
      <Helmet>
        <title>{metaTitle || "IOR/EOR Solutions Made Easy with CDZ Logistics"}</title>
        <meta name="description" content={`${metaDescription || "CDZ Logistics: Expert Importer and Exporter of Record services for smooth global trade. Trust us for IOR/EOR solutions and records management. "}`} />
        <link rel="canonical" href="https://cdzlogistics.com/service/ior-eor-solutions" />
      </Helmet>

      <CommonBanner name={name ? name : ""} path="service_banner" />
      <IorEorService />
    </div>
  );
};

export default IorEorServices;
