import GetTouch from "../GetTouch/GetTouch";
import CommonBanner from "../../Shared/CommonBanner/CommonBanner";
import GoogleMap from "../GoogleMap/GoogleMap";
import { useContext } from "react";
import { ServiceContext } from "../../../Provider/ServiceProvider";
import { Helmet } from "react-helmet-async";

const Contact = () => {
  const { contact } = useContext(ServiceContext);

  return (
    <div>
      <Helmet>
        <title>Contact | CDZ Logistics</title>
        <meta name="description" content="Contact description" />
        <link rel="canonical" href="https://cdzlogistics.com/contact" />
      </Helmet>
      <CommonBanner name={contact} path="contactBanner"></CommonBanner>
      <div className="px-5 md:px-24 py-10 md:py-16 grid grid-cols-1 md:grid-cols-2 gap-5 md:gap-16 items-center container mx-auto">
        <GetTouch contactInfo={contact || ""}></GetTouch>
        <GoogleMap></GoogleMap>
      </div>
    </div>
  );
};

export default Contact;
