import React from 'react';
import bgOverview from '../../../assets/images/bg-company-overview.png'
import { Link } from 'react-router-dom';

const CompanyOverviews = () => {

    const scrollToTop = () => {
        window.scrollTo(0, 0)
    }

    return (
        <div style={{ backgroundImage: `url(${bgOverview})` }} className=" bg-no-repeat rounded-2xl bg-cover">
            <div className='bg-black/60'>
                <div className='grid grid-cols-1 md:grid-cols-2 md:gap-10 lg:gap-32 px-5 md:px-7 lg:px-20 mt-10 md:mt-20 py-5 md:py-16 items-center text-white container mx-auto'>

                    {/* video section  */}
                    <div className='video-section border-4 rounded shadow-inner'>
                        <video autoPlay muted loop playsInline src='/cdz_video.mp4' className=''>
                        </video>
                    </div>

                    {/* text section  */}
                    <div>
                        <h2 className='text-lg lg:text-3xl font-bold mt-10 md:mt-3'>We provide full range of global logistics solution</h2>
                        <p className='my-3 lg:my-7 lg:text-base'>CDZ Global Logistics Ltd. is one of the leading forwarder and logistics service providers in Bangladesh. At CDZ, we have a group of highly trained and skilled resources with trade expertise, knowledge, good management practice and operational excellence in the logistics & freight forwarding industry.</p>

                        <Link to="/request-quote" onClick={scrollToTop}>
                            <button className="bg-[#D80032] text-white hover:text-[#D80032] text-sm px-2 md:px-6 py-2 transition ease-in-out delay-75 duration-300 hover:bg-white  flex items-center group">Get Started</button>
                        </Link>
                    </div>
                </div>
            </div>

        </div>

    );
};

export default CompanyOverviews;