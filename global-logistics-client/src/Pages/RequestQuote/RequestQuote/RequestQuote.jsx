import React, { useContext } from "react";
import CommonBanner from "../../Shared/CommonBanner/CommonBanner";
import Inquire from "../Inquire/Inquire";
import { ServiceContext } from "../../../Provider/ServiceProvider";
import { Helmet } from "react-helmet-async";

const RequestQuote = () => {
  const { quote } = useContext(ServiceContext);

  return (
    <div>
      <Helmet>
        <title>Request Quote | CDZ Logistics</title>
        <meta name="description" content="Request Quote	 description" />
        <link rel="canonical" href="https://cdzlogistics.com/request-quote" />
      </Helmet>

      <CommonBanner name={quote} path="RequestQuoteBanner"></CommonBanner>
      <Inquire quote={quote}></Inquire>
    </div>
  );
};

export default RequestQuote;
