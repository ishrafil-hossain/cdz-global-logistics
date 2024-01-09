import React from 'react';
import { Link, useLoaderData } from 'react-router-dom';
import productivity from '../../../assets/images/services/productivity.png'
import ServiceInfo from '../ServiceInfo/ServiceInfo';

const ServiceDetails = ({ services }) => {
    const { main_title, short_description, hover_description } = services
    const serviceInfo = services?.parent_servicemodel;
    const scrollToTop = () => {
        window.scrollTo(0, 0)
    }

    return (
        <div className='mt-5 md:mt-10 container mx-auto'>
            {/* service title  */}
            <div className='mb-5 md:mb-20 px-5 md:px-24'>
                <h2 className='text-lg md:text-3xl font-bold text-center md:px-40'>{main_title}</h2>
                <hr className='w-[50%] mx-auto mt-4 border border-[#DA2128]' />
            </div>

            {/* service body  */}
            <div className='grid grid-cols-1 lg:grid-cols-2 gap-5 md:gap-10'>
                {/* service info section  */}
                <div className='px-5 md:px-20 2xl:px-0'>
                    <div className='mb-5 md:mb-10 text-sm text-justify'>
                        <p className='mb-3'>{short_description}</p>
                        <p className=''>{hover_description}</p>
                    </div>

                    <div className=''>
                        <h2 className='text-lg font-semibold mb-2 md:mb-5'>Service Includes</h2>
                        <div className='grid grid-cols-1 md:grid-cols-2 gap-5'>
                            {
                                serviceInfo?.map((info, index) => <ServiceInfo key={index} info={info}>
                                </ServiceInfo>)
                            }
                        </div>
                        <Link to="/request-quote" onClick={scrollToTop}>
                            <button className="bg-[#D80032] text-white hover:text-[#D80032] text-sm mt-5 px-2 md:px-6 py-2 transition ease-in-out delay-75 duration-300 hover:bg-white hover:border-2 hover:border-[#D80032]  flex items-center group">Get Quote</button>
                        </Link>
                    </div>
                </div>

                {/* image section  */}
                {/* <div className='md:h-2/3'>
                    <img className='w-full h-full' src={`http://127.0.0.1:8000/storage/images/service_image/${services.image}`} alt="" />
                </div> */}
                <div className='h-[500px]'>
                    <img className='w-full h-full' src={`http://127.0.0.1:8000/storage/images/service_image/${services.image}`} alt="" />
                </div>
            </div>
        </div>
    );
};

export default ServiceDetails;