import React from 'react';
import CommonBanner from '../../Shared/CommonBanner/CommonBanner';
import { useLoaderData } from 'react-router-dom';
import ServiceDetails from '../ServiceDetails/ServiceDetails';

const Services = () => {
    const data = useLoaderData()
    const services = data.servicetitle
    // console.log(services)
    return (
        <div>
            <CommonBanner name={services} path="service_banner"></CommonBanner>
            <ServiceDetails></ServiceDetails>
        </div>
    );
};

export default Services;