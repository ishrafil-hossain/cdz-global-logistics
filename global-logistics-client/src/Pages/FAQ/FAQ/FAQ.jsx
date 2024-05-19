import React, { useContext } from "react";
import CommonBanner from "../../Shared/CommonBanner/CommonBanner";
import Question from "../Question/Question";
import HelpCenter from "../HelpCenter/HelpCenter";
import { ServiceContext } from "../../../Provider/ServiceProvider";
import { Helmet } from "react-helmet-async";

const FAQ = () => {
  const { faq, contact } = useContext(ServiceContext);

  return (
    <div>
      <Helmet>
        <title>F.A.Q | CDZ Logistics</title>
        <meta name="description" content="F.A.Q description" />
        <link rel="canonical" href="https://cdzlogistics.com/faq" />
      </Helmet>

      <CommonBanner name={faq} path="faqsBanner"></CommonBanner>
      <Question></Question>
      <HelpCenter contact={contact}></HelpCenter>
    </div>
  );
};

export default FAQ;
