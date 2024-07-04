import React, { useContext } from 'react';
import CountUp from 'react-countup';
import bgMsg from '../../../assets/images/about-us/bg-msg.png'
import { IoIosPersonAdd, IoIosCube } from "react-icons/io";
import { HiMiniSquare3Stack3D } from "react-icons/hi2";
import { BsFillCalendarFill } from 'react-icons/bs';
import { ServiceContext } from '../../../Provider/ServiceProvider';

const Statistics = () => {
    const { statistic, loading } = useContext(ServiceContext)
    

    return (
        <div className='' style={{ backgroundImage: `url(${bgMsg})` }} loading="lazy">
            <div className='bg-[#DA2128D9]/80 text-white'>
                <div className='px-12 py-10 container mx-auto'>
                    <div className='lg:px-32 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 text-center gap-10'>
                        
                    {/* Client Satisfaction */}
                        <div>
                            <div className='flex justify-center text-6xl'>
                                <IoIosPersonAdd />
                            </div>
                            <p className='whitespace-nowrap'>Client Satisfaction</p>
                            <div className='text-5xl mt-2'>
                                <CountUp
                                    start={0}
                                    end={statistic?.client_satisfaction || 0}
                                    duration={6}
                                    enableScrollSpy={true}
                                    scrollSpyOnce={true}>
                                </CountUp><span>%</span>
                            </div>
                        </div>

                        {/* Number of Shipment */}
                        <div>
                            <div className='flex justify-center text-6xl'>
                                <IoIosCube />
                            </div>
                            <p className='whitespace-nowrap'>Number of Shipment</p>
                            <div className='text-5xl mt-2'>
                                <CountUp
                                    start={0}
                                    end={statistic?.successful_shipment || 0}
                                    duration={6}
                                    enableScrollSpy={true}
                                    scrollSpyOnce={true}>
                                </CountUp><span>+</span>
                            </div>
                        </div>

                        {/* Total Provider */}
                        <div>
                            <div className='flex justify-center text-6xl text-white'>
                                <HiMiniSquare3Stack3D />
                            </div>
                            <p className='whitespace-nowrap'>Total Provider</p>
                            <div className='text-5xl mt-2'>
                                <CountUp
                                    start={0}
                                    end={statistic?.total_provider || 0} enableScrollSpy={true}
                                    duration={7}
                                    scrollSpyOnce={true}>
                                </CountUp><span>+</span>
                            </div>
                        </div>

                        {/* Years of Experinece */}
                        <div>
                            <div className='flex justify-center text-6xl'>
                                <BsFillCalendarFill />
                            </div>
                            <p className='whitespace-nowrap'>Years of Experinece</p>
                            <div className='text-5xl mt-2'>
                                <CountUp
                                    start={0}
                                    end={statistic?.company_experience || 0}
                                    enableScrollSpy={true}
                                    duration={10}
                                    scrollSpyOnce={true}>
                                </CountUp><span>+</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    );
};

export default Statistics;