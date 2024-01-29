import React, { createContext, useEffect, useState } from 'react';
import axios from 'axios';

export const ServiceContext = createContext(null)
const ServiceProvider = ({ children }) => {
    const [homeBanner, setHomeBanner] = useState([]);
    const [services, setServices] = useState([]);
    const [search, setSearch] = useState('');
    const [aboutBanner, setAboutBanner] = useState({})
    const [activities, setActivities] = useState({})
    const [mission, setMission] = useState({});
    const [vision, setVision] = useState({})
    const [goal, setGoal] = useState({})
    const [chairman, setChairman] = useState({});
    const [director, setDirector] = useState({});
    const [excellence, setExcellence] = useState({});
    const [quote, setQuote] = useState({});
    const [faq, setFaq] = useState({});
    const [resources, setResources] = useState({})
    const [contact, setContact] = useState({})
    const [corporateOffice, SetCorporateOffice] = useState({})
    const [chattagramOffice, SetChattagramOffice] = useState({})
    const [statistic, setStatistic] = useState({})
    const [loading, setLoading] = useState(true)


    // Load Home Banner data 
    useEffect(() => {
        const fetchData = async () => {
            try {
                const response = await axios.get('https://cdzadmin.constructionaidltd.com/api/home');
                setHomeBanner(response.data?.allData);
            } catch (error) {
                console.error('Error fetching data:', error.message);
            }
        };
        fetchData();
    }, []);

    // Load services data 
    useEffect(() => {
        const fetchData = async () => {
            try {
                const response = await axios.get('https://cdzadmin.constructionaidltd.com/api/service');
                setServices(response.data?.service);
                setLoading(false)
            } catch (error) {
                console.error('Error fetching data:', error.message);
                // setLoading(false)
            }
        };
        fetchData();
    }, []);


    // Load About Us Banner data
    useEffect(() => {
        const fetchData = async () => {
            try {
                const response = await axios.get('https://cdzadmin.constructionaidltd.com/api/aboutUsBanner');
                setAboutBanner(response.data?.aboutUsBannerlData);
            } catch (error) {
                console.error('Error fetching data:', error.message);
            }
        };
        fetchData();
    }, []);

    // Load About Us Activities Data 
    useEffect(() => {
        const fetchData = async () => {
            try {
                const response = await axios.get('https://cdzadmin.constructionaidltd.com/api/companyActivities');
                setActivities(response.data?.ActivitieslData);
            } catch (error) {
                console.error('Error fetching data:', error.message);
            }
        };
        fetchData();
    }, []);

    // Load About Us Mission data
    useEffect(() => {
        const fetchData = async () => {
            try {
                const response = await axios.get('https://cdzadmin.constructionaidltd.com/api/companyMission');
                setMission(response.data?.missionData);
            } catch (error) {
                console.error('Error fetching data:', error.message);
            }
        };
        fetchData();
    }, []);

    //  Load About Us vision data
    useEffect(() => {
        const fetchData = async () => {
            try {
                const response = await axios.get('https://cdzadmin.constructionaidltd.com/api/companyVision');
                setVision(response.data?.visionData);
            } catch (error) {
                console.error('Error fetching data:', error.message);
            }
        };
        fetchData();
    }, []);

    // Load About Us goal data
    useEffect(() => {
        const fetchData = async () => {
            try {
                const response = await axios.get('https://cdzadmin.constructionaidltd.com/api/companyGoal');
                setGoal(response.data?.goalData);
            } catch (error) {
                console.error('Error fetching data:', error.message);
            }
        };
        fetchData();
    }, []);

    // Load Chairman Message data 
    useEffect(() => {
        const fetchData = async () => {
            try {
                const response = await axios.get('https://cdzadmin.constructionaidltd.com/api/chairmanMessage');
                setChairman(response.data?.ChairmanData);
            } catch (error) {
                console.error('Error fetching data:', error.message);
            }
        };
        fetchData();
    }, []);

    // Load Director Message data 
    useEffect(() => {
        const fetchData = async () => {
            try {
                const response = await axios.get('https://cdzadmin.constructionaidltd.com/api/authorityMessage');
                setDirector(response.data?.AuthorityData);
            } catch (error) {
                console.error('Error fetching data:', error.message);
            }
        };
        fetchData();
    }, []);

    // Load Request Quote data
    useEffect(() => {
        const fetchData = async () => {
            try {
                const response = await axios.get('https://cdzadmin.constructionaidltd.com/api/requestquote');
                setQuote(response.data?.requestquoteData);
            } catch (error) {
                console.error('Error fetching data:', error.message);
            }
        };
        fetchData();
    }, []);


    // Load Excellence data
    useEffect(() => {
        const fetchData = async () => {
            try {
                const response = await axios.get('https://cdzadmin.constructionaidltd.com/api/excellenceCdz');
                setExcellence(response.data?.excellenceData);
            } catch (error) {
                console.error('Error fetching data:', error.message);
            }
        };
        fetchData();
    }, []);

    // Load FAQ Data 
    useEffect(() => {
        const fetchData = async () => {
            try {
                const response = await axios.get('https://cdzadmin.constructionaidltd.com/api/faqs');
                setFaq(response.data?.faqsData);
            } catch (error) {
                console.error('Error fetching data:', error.message);
            }
        };
        fetchData();
    }, []);

    // Load Resources data
    useEffect(() => {
        const fetchData = async () => {
            try {
                const response = await axios.get('https://cdzadmin.constructionaidltd.com/api/resource');
                setResources(response.data?.resourceData);
            } catch (error) {
                console.error('Error fetching data:', error.message);
            }
        };
        fetchData();
    }, []);

    // Load Contact Banner data
    useEffect(() => {
        const fetchData = async () => {
            try {
                const response = await axios.get('https://cdzadmin.constructionaidltd.com/api/contactUsBanner');
                setContact(response.data?.bannerData);
            } catch (error) {
                console.error('Error fetching data:', error.message);
            }
        };
        fetchData();
    }, []);

    // Load Footer Corporate Office data
    useEffect(() => {
        const fetchData = async () => {
            try {
                const response = await axios.get('https://cdzadmin.constructionaidltd.com/api/corporateAddress');
                SetCorporateOffice(response.data?.corporateOfficeData);
            } catch (error) {
                console.error('Error fetching data:', error.message);
            }
        };
        fetchData();
    }, []);

    // Load Footer Chattagram Office data
    useEffect(() => {
        const fetchData = async () => {
            try {
                const response = await axios.get('https://cdzadmin.constructionaidltd.com/api/chattogramAddress');
                SetChattagramOffice(response.data?.chattagramData);
            } catch (error) {
                console.error('Error fetching data:', error.message);
            }
        };
        fetchData();
    }, []);

    // Load Statistic data
    useEffect(() => {
        const fetchData = async () => {
            try {
                const response = await axios.get('https://cdzadmin.constructionaidltd.com/api/CompanyStatistics');
                setStatistic(response.data?.allStatistics);
                setLoading(false)
            } catch (error) {
                console.error('Error fetching data:', error.message);
            }
        };
        fetchData();
    }, []);


    const Info = {
        homeBanner,
        services,
        search,
        setSearch,
        aboutBanner,
        activities,
        mission,
        vision,
        goal,
        chairman,
        director,
        excellence,
        quote,
        faq,
        resources,
        contact,
        corporateOffice,
        chattagramOffice,
        statistic,
        setLoading,
        loading,

    }

    return (
        <ServiceContext.Provider value={Info}>
            {children}
        </ServiceContext.Provider>
    );
};

export default ServiceProvider;