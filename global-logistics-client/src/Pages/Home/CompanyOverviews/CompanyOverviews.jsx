import React from 'react';
import bgOverview from '../../../assets/images/bg-company-overview.png'
import { BsBoxSeam, BsBoxes, BsDropbox } from "react-icons/bs";
import { FiCodesandbox } from "react-icons/fi";
import { RiXboxLine } from "react-icons/ri";

const CompanyOverviews = () => {

    return (
        <div style={{ backgroundImage: `url(${bgOverview})` }} className=" bg-no-repeat rounded-2xl bg-cover">
            <div className='bg-black/60'>
                <div className='grid grid-cols-1 md:grid-cols-2 md:gap-10 lg:gap-32 px-5 md:px-7 lg:px-20 mt-10 md:mt-20 py-5 md:py-16 items-center text-white container mx-auto'>
                    <div>
                        <div className='mb-5'>
                            <div className='flex items-center mb-5'>
                                <div className='bg-[#D80032] p-1.5 rounded-full mr-5'>
                                    <BsBoxSeam />
                                </div>
                                <p>Management, Warehousing & Distribution</p>
                            </div>
                            <div className='flex items-center mb-5'>
                                <div className='bg-[#D80032] p-1.5 rounded-full mr-5'>
                                    <BsDropbox />
                                </div>
                                <p>Supply Chain Technology & Customized Solution</p>
                            </div>
                            <div className='flex items-center mb-5'>
                                <div className='bg-[#D80032] p-1.5 rounded-full mr-5'>
                                    <FiCodesandbox />
                                </div>
                                <p>Supply Chain Technology & Customized Solution</p>
                            </div>
                            <div className='flex items-center mb-5'>
                                <div className='bg-[#D80032] p-1.5 rounded-full mr-5'>
                                    <BsBoxes />
                                </div>
                                <p>Supply Chain Technology & Customized Solution</p>
                            </div>
                            <div className='flex items-center mb-5'>
                                <div className='bg-[#D80032] p-1.5 rounded-full mr-5'>
                                    <RiXboxLine />
                                </div>
                                <p>Supply Chain Technology & Customized Solution</p>
                            </div>
                            <div className='flex items-center mb-5'>
                                <div className='bg-[#D80032] p-1.5 rounded-full mr-5'>
                                    <BsBoxSeam />
                                </div>
                                <p>Supply Chain Technology & Customized Solution</p>
                            </div>
                        </div>

                    </div>
                    <div>
                        <h2 className='text-lg lg:text-3xl font-bold mt-10 md:mt-3'>We provide full range of global logistics solution</h2>
                        <p className='my-3 lg:my-7 lg:text-base'>CDZ Global Logistics Ltd. is one of the leading forwarder and logistics service providers in Bangladesh. At CDZ, we have a group of highly trained and skilled resources with trade expertise, knowledge, good management practice and operational excellence in the logistics & freight forwarding industry.</p>
                        <button className="bg-[#D80032] text-white hover:text-[#D80032] text-sm px-2 md:px-6 py-2 transition ease-in-out delay-75 duration-300 hover:bg-white  flex items-center group">Get Started</button>
                    </div>
                </div>
            </div>

        </div>

    );
};

export default CompanyOverviews;