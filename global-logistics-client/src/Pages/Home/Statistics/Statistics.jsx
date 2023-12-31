import React, { useEffect, useState } from 'react';
import CountUp from 'react-countup';
import bgMsg from '../../../assets/images/about-us/bg-msg.png'
import { IoIosPersonAdd } from "react-icons/io";
import { LuShip } from "react-icons/lu";

const Statistics = () => {
    const [statistic, setStatistic] = useState({})
    useEffect(() => {
        fetch('http://127.0.0.1:8000/api/CompanyStatistics')
            .then(res => res.json())
        .then(data=> setStatistic(data.allStatistics))
    },[])
    return (
        <div className='' style={{ backgroundImage: `url(${bgMsg})` }}>
            <div className='bg-[#DA2128D9]/80 text-white'>
                <div className='px-12 py-10 container mx-auto'>
                    <div className='lg:px-32 grid grid-cols-1 md:grid-cols-4 text-center gap-10'>
                        <div>
                            <div className='flex justify-center text-6xl'>
                                <IoIosPersonAdd />
                            </div>
                            <p>Client Satisfaction</p>

                            <h2 className='text-5xl mt-2'><CountUp duration={6} start={0} end={statistic.client_satisfaction} enableScrollSpy={true}></CountUp>%</h2>
                        </div>
                        <div>
                            <div className='flex justify-center text-6xl'>
                                <LuShip />
                            </div>
                            <p>Number of Shipment</p>
                            <h2 className='text-5xl mt-2'><CountUp duration={6} start={0} end={statistic.successful_shipment} enableScrollSpy={true}></CountUp>+</h2>
                        </div>
                        <div>
                            <div className='flex justify-center text-6xl'>
                                <IoIosPersonAdd />
                            </div>
                            <p>Total Provider</p>
                            <h2 className='text-5xl mt-2'><CountUp duration={7} start={0} end={statistic.total_provider} enableScrollSpy={true}></CountUp>+</h2>
                        </div>
                        <div>
                            <div className='flex justify-center text-6xl'>
                                <LuShip />
                            </div>
                            <p>Years of Experinece</p>
                            <h2 className='text-5xl mt-2'><CountUp duration={10} start={0} end={statistic.company_experience} enableScrollSpy={true}></CountUp>+</h2>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    );
};

export default Statistics;