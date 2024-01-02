import React, { createContext, useEffect, useState } from 'react';
// import { useParams } from 'react-router-dom';

export const ServiceContext = createContext(null)
const ServiceProvider = ({ children }) => {
    const [services, setServices] = useState([]);
    const [search, setSearch] = useState('');
    const [aboutBanner, setAboutBanner] = useState({})
    const [mission, setMission] = useState({});
    const [vision, setVision] = useState({})
    const [goal, setGoal] = useState({})
    const [quote, setQuote] = useState({})
    const [resources, setResources] = useState({})
    const [contact, setContact] = useState({})
    const [corporateOffice, SetCorporateOffice] = useState({})
    const [chattagramOffice, SetChattagramOffice] = useState({})
    const [statistic, setStatistic] = useState({})

    // const { title } = useParams();
    // console.log(title)

    // Load services data 
    useEffect(() => {
        fetch('http://127.0.0.1:8000/api/service')
            .then(res => res.json())
            .then(data => setServices(data?.service))
    }, [])


    // Load About Us Banner data
    useEffect(() => {
        fetch('http://127.0.0.1:8000/api/aboutUsBanner')
            .then(res => res.json())
            .then(data => setAboutBanner(data?.aboutUsBannerlData))
    }, [])

    // Load About Us Mission data 
    useEffect(() => {
        fetch('http://127.0.0.1:8000/api/companyMission')
            .then(res => res.json())
            .then(data => setMission(data?.missionData))
    }, [])

    //  Load About Us vision data
    useEffect(() => {
        fetch('http://127.0.0.1:8000/api/companyVision')
            .then(res => res.json())
            .then(data => setVision(data?.visionData))
    }, [])

    // Load About Us goal data
    useEffect(() => {
        fetch('http://127.0.0.1:8000/api/companyGoal')
            .then(res => res.json())
            .then(data => setGoal(data?.goalData))
    }, [])

    // Load Request Quote data
    useEffect(() => {
        fetch('http://127.0.0.1:8000/api/requestquote')
            .then(res => res.json())
            .then(data => setQuote(data?.requestquoteData))
    }, [])
    
    // Load Resources data
    useEffect(() => {
        fetch('http://127.0.0.1:8000/api/resource')
            .then(res => res.json())
            .then(data => setResources(data?.resourceData))
    }, [])
    
    // Load Contact Banner data
    useEffect(() => {
        fetch('http://127.0.0.1:8000/api/contactUsBanner')
            .then(res => res.json())
            .then(data => setContact(data?.bannerData))
    }, [])

    // Load Footer Corporate Office data
    useEffect(() => {
        fetch('http://127.0.0.1:8000/api/corporateAddress')
            .then(res => res.json())
            .then(data => SetCorporateOffice(data?.corporateOfficeData))
    }, [])

    // Load Footer Chattagram Office data 
    useEffect(()=>{
        fetch('http://127.0.0.1:8000/api/chattogramAddress')
        .then(res => res.json())
        .then(data=> SetChattagramOffice(data?.chattagramData))
    }, [])

    // Load Statistic data
    useEffect(() => {
        fetch('http://127.0.0.1:8000/api/CompanyStatistics')
            .then(res => res.json())
        .then(data=> setStatistic(data?.allStatistics))
    }, [])
    


    const Info = {
        services,
        search,
        setSearch,
        aboutBanner,
        mission,
        vision,
        goal,
        quote,
        resources,
        contact,
        corporateOffice,
        chattagramOffice,
        statistic
    }

    return (
        <ServiceContext.Provider value={Info}>
            {children}
        </ServiceContext.Provider>
    );
};

export default ServiceProvider;