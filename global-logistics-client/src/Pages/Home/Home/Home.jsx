import Banner from "../Banner/Banner";
import OurServices from "../OurServices/OurServices";
import WorkFlow from "../WorkFlow/WorkFlow";
import CompanyOverviews from "../CompanyOverviews/CompanyOverviews";
import Statistics from "../Statistics/Statistics";
const Home = () => {

    return (
        <div>
            <Banner></Banner>
            <OurServices></OurServices>
            <CompanyOverviews></CompanyOverviews>
            <WorkFlow></WorkFlow>
            <Statistics></Statistics>
        </div>
    );
};

export default Home;