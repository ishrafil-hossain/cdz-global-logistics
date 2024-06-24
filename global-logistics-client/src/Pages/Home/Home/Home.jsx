import Banner from "../Banner/Banner";
import OurServices from "../OurServices/OurServices";
import WorkFlow from "../WorkFlow/WorkFlow";
import CompanyOverviews from "../CompanyOverviews/CompanyOverviews";
import Statistics from "../Statistics/Statistics";
import { Helmet } from "react-helmet-async";
const Home = () => {
  return (
    <div>
      <Helmet>
        <title>Leading Logistics Company in Bangladesh | CDZ Logistics</title>
        <meta
          name="description"
          content="Your trusted global logistics company in Bangladesh. From freight forwarding to supply chain management, we deliver efficiency and reliability."
        />
        <link rel="canonical" href="https://cdzlogistics.com/contact" />
      </Helmet>
      
      <Banner></Banner>
      <OurServices></OurServices>
      <CompanyOverviews></CompanyOverviews>
      <WorkFlow></WorkFlow>
      <Statistics></Statistics>
    </div>
  );
};

export default Home;
