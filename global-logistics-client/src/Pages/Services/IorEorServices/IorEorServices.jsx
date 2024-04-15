import React from "react";
import CommonBanner from "../../Shared/CommonBanner/CommonBanner";
import IorEorService from "../IorEorService/IorEorService";

const name = {
  title: "IOR & EOR",
  banner: "1707328379.jpg",
};
// added new component for showing ior and eor banner and details 
const IorEorServices = () => {
  return (
    <div>
      <CommonBanner  name={name ? name : ""} path="service_banner"/>
      <IorEorService />
    </div>
  );
};

export default IorEorServices;
