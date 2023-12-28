import React, { useEffect, useState } from 'react';
import CommonBanner from '../../Shared/CommonBanner/CommonBanner'
import AuthorityMessage from '../AuthorityMessage/AuthorityMessage';
import Activities from '../Activities/Activities';
import CommonCard from '../../Shared/CommonCard/CommonCard';
import ourMission from '../../../assets/images/about-us/our-mission.png'
import { useLoaderData } from 'react-router-dom';


const mission = {
    img: ourMission,
    name: 'Our Mission',
    about: 'Our mission is to provide a range of quality services of the highest international standards through trained professionals aided by appropriate tools to achieve CUSTOMER satisfaction.',
    info1: 'Provide highest international standard services.',
    info2: 'Achieve customer satisfaction added by appropriate tools.'
}

const AboutUs = () => {
    const data = useLoaderData()
    const mission = data.missionData
    console.log(mission)

    const [aboutBanner, setAboutBanner] = useState({})
    const [vision, setVision] = useState({})
    const [goal, setGoal] = useState({})
    useEffect(() => {
        fetch('http://127.0.0.1:8000/api/aboutUsBanner')
            .then(res => res.json())
            .then(data => setAboutBanner(data.aboutUsBannerlData))
    }, [])

   
    // vision 
    useEffect(() => {
        fetch('http://127.0.0.1:8000/api/companyVision')
            .then(res => res.json())
            .then(data => setVision(data.visionData))
    }, [])

    // goal 
    useEffect(() => {
        fetch('http://127.0.0.1:8000/api/companyGoal')
            .then(res => res.json())
            .then(data => setGoal(data.goalData))
    }, [])
   
    return (
        <div className='container mx-auto'>
            <CommonBanner name={aboutBanner} path="aboutusBanner"></CommonBanner>
            <Activities></Activities>
            <CommonCard value={mission} path="mission" reverse="order-first md:order-last"></CommonCard>
            <CommonCard value={vision} path="vision" reverse="order-first md:order-first"></CommonCard>
            <CommonCard value={goal} path="goal" reverse="order-first md:order-last"></CommonCard>
            <AuthorityMessage></AuthorityMessage>
        </div>
    );
};

export default AboutUs;