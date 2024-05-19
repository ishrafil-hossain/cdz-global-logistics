import React, { useContext } from "react";
import CommonBanner from "../../Shared/CommonBanner/CommonBanner";
import AuthorityMessage from "../AuthorityMessage/AuthorityMessage";
import Activities from "../Activities/Activities";
import CommonCard from "../../Shared/CommonCard/CommonCard";
import { ServiceContext } from "../../../Provider/ServiceProvider";
import CompanyPhoto from "../CompanyPhoto/CompanyPhoto";
import { Helmet } from "react-helmet-async";

const AboutUs = () => {
  const { aboutBanner, mission, vision, goal } = useContext(ServiceContext);

  return (
    <div>
      <Helmet>
        <title>About US | CDZ Logistics</title>
        <meta name="description" content="About-us description" />
        <link rel="canonical" href="https://cdzlogistics.com/about-us" />
      </Helmet>

      <CommonBanner name={aboutBanner} path="aboutusBanner"></CommonBanner>
      <Activities></Activities>
      <CommonCard
        value={mission}
        path="mission"
        reverse="order-first md:order-last"
      ></CommonCard>
      <CommonCard
        value={vision}
        path="vision"
        reverse="order-first md:order-first"
      ></CommonCard>
      <CommonCard
        value={goal}
        path="goal"
        reverse="order-first md:order-last"
      ></CommonCard>
      <CompanyPhoto></CompanyPhoto>
      <AuthorityMessage></AuthorityMessage>
    </div>
  );
};

export default AboutUs;
