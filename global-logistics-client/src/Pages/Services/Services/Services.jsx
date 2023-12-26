import React from 'react';
import CommonBanner from '../../Shared/CommonBanner/CommonBanner';
import { useLoaderData } from 'react-router-dom';
import ServiceDetails from '../ServiceDetails/ServiceDetails';

const Services = () => {
    const services = useLoaderData()
    return (
        <div>
            <CommonBanner name={services}></CommonBanner>
            <ServiceDetails></ServiceDetails>
        </div>
    );
};

export default Services;