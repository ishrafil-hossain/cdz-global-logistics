import React from 'react';
import CommonBanner from '../../Shared/CommonBanner/CommonBanner';
import { useLoaderData, useParams } from 'react-router-dom';
import ServiceDetails from '../ServiceDetails/ServiceDetails';
import IorEorService from '../IorEorService/IorEorService';

const Services = () => {
    const data = useLoaderData()
    const services = data?.servicetitle
    
    const { title } = useParams();
    return (
        <div>
            <CommonBanner name={services ? services : ''} path="service_banner"></CommonBanner>
            {
                title === 'IOR & EOR' ? <IorEorService></IorEorService> :
                    <ServiceDetails services ={services ? services : ''}></ServiceDetails>
            }


        </div>
    );
};

export default Services;