import React from 'react';
import { useLoaderData } from 'react-router-dom';
import productivity from '../../../assets/images/services/productivity.png'
import ServiceInfo from '../ServiceInfo/ServiceInfo';

const ServiceDetails = () => {
    const data = useLoaderData()
    const services = data.services
    // console.log(data)

    return (
        <div className='px-5 md:px-24 my-5 md:my-10'>
            {/* service title  */}
            <div className='mb-5 md:mb-20'>
                <h2 className='text-lg md:text-3xl font-bold text-center md:px-40'>{data.serviceName} service boasting faster operations</h2>
                <hr className='w-[50%] mx-auto mt-4 border border-[#DA2128]' />
            </div>

            {/* service body  */}
            <div className='grid grid-cols-1 lg:grid-cols-2 gap-5 md:gap-10 items-center'>
                {/* service info section  */}
                <div className=''>
                    <p className='text-sm text-justify mb-5 md:mb-10'>{data.serviceInfo}</p>

                    <div className='mb-5 md:mb-10'>
                        <h2 className='text-lg font-semibold mb-2 md:mb-5'>Service Includes</h2>
                        <div className='grid grid-cols-1 md:grid-cols-2 gap-5'>
                            {
                                services.map((service, index) => <ServiceInfo key={index} service={service}>
                                </ServiceInfo>)
                            }
                        </div>
                    </div>

                    <p className='text-sm text-justify'>{data.serviceInfo}</p>
                </div>

                {/* image section  */}
                <div className=''>
                    <img className='w-full' src={productivity} alt="" />
                </div>
            </div>
        </div>
    );
};

export default ServiceDetails;