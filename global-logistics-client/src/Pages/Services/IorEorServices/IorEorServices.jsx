import React from "react";
import CommonBanner from "../../Shared/CommonBanner/CommonBanner";
import IorEorService from "../IorEorService/IorEorService";
import { Helmet } from "react-helmet-async";

const name = {
  title: "IOR & EOR",
  // banner: "1715083002.jpg",
  banner: "1707328379.jpg",
};
// added new component for showing ior and eor banner and details
const IorEorServices = () => {
  return (
    <div>
      <Helmet>
        <title>IOR & EOR</title>
        <meta name="description" content="IOR & EOR description" />
        <link rel="canonical" href="https://cdzlogistics.com/ior-eor-service" />
      </Helmet>

      <CommonBanner name={name ? name : ""} path="service_banner" />
      <IorEorService />
    </div>
  );
};

export default IorEorServices;
