import React from 'react';
import CommonBanner from '../../Shared/CommonBanner/CommonBanner'
import aboutBanner from '../../../assets/images/about-us/about-banner.png'
import AuthorityMessage from '../AuthorityMessage/AuthorityMessage';
import Activities from '../Activities/Activities';
import CommonCard from '../../Shared/CommonCard/CommonCard';
import ourMission from '../../../assets/images/about-us/our-mission.png'

const about = { serviceName: "About Us", banner: aboutBanner }

const mission = {
    img: ourMission,
    name: 'Our Mission',
    about: 'Our mission is to provide a range of quality services of the highest international standards through trained professionals aided by appropriate tools to achieve CUSTOMER satisfaction.',
    info1: 'Provide highest international standard services.',
    info2: 'Achieve customer satisfaction added by appropriate tools.'
}


const AboutUs = () => {
    return (
        <div>
            <CommonBanner name={about}></CommonBanner>
            <Activities></Activities>
            <CommonCard value={mission} reverse="order-first md:order-last"></CommonCard>
            <CommonCard value={mission} reverse="order-first md:order-first"></CommonCard>
            <CommonCard value={mission} reverse="order-first md:order-last"></CommonCard>
            <AuthorityMessage></AuthorityMessage>
        </div>
    );
};

export default AboutUs;