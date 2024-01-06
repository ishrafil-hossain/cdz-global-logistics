import axios from 'axios';
import React, { useEffect, useState } from 'react';
import { BsCheck } from "react-icons/bs";

const activities = [
    {
        id: 1,
        icon: BsCheck,
        desc: 'Licensed freight forwarder – air, ocean & road freight.'
    },
    {
        id: 2,
        icon: BsCheck,
        desc: 'Licensed IOR/EOR service provider.'
    },
    {
        id: 3,
        icon: BsCheck,
        desc: 'Licensed customs broker - in all major ports in Bangladesh.'
    },
    {
        id: 4,
        icon: BsCheck,
        desc: 'Supply chain management, warehousing and distribution.'
    },
    {
        id: 5,
        icon: BsCheck,
        desc: 'Licensed BTRC vendor - for handling radio, telecommunication and networking equipment.'
    },
    {
        id: 6,
        icon: BsCheck,
        desc: 'Project logistics - planning, feasibility studies, route survey & tariff consultancy etc'
    },
]

const Activities = () => {
    const [activities, setActivities] = useState({})
   
    useEffect(() => {
        const fetchData = async () => {
            try {
                const response = await axios.get('http://127.0.0.1:8000/api/companyActivities');
                setActivities(response.data?.ActivitieslData);
            } catch (error) {
                console.error('Error fetching data:', error.message);
            }
        };
        fetchData();
    }, []);

    // console.log(activities)

    return (
        <div className="px-5 md:px-20 my-5 md:my-12 container mx-auto">

            {/* Activities Title  */}
            <div className="pb-5 md:pb-12 ms-5 md:ms-0 text-center">
                <div className="flex justify-center">
                    <span className='px-5 py-1 md:mt-0 mb-2 md:mb-8 bg-[#E8E8E880] border-l-4  border-[#FF2929] text-xs md:text-sm font-bold'>What We Do</span>
                </div>
                <h1 className="text-lg md:text-3xl font-semibold md:mb-4"><span className="text-[#FF2929]">CDZ</span> Activities</h1>
            </div>

            {/* Activities body  */}
            <div>
                <h4 className='text-base md:text-xl font-bold'>COMPANY ACTIVITIES </h4>
                <p className='text-base mt-3 mb-6 text-justify'>{activities?.short_des}</p>

            </div>

            {/* list of Activities  */}
            <div className='grid grid-cols-1 md:grid-cols-2 gap-5'>
                {/* {
                    activities.map((item, index) => <div key={index}>
                        <div className='flex'>
                            <div className='bg-[#FF2929] rounded-full w-5 h-5 flex items-center justify-center text-white font-bold mr-2'>
                                <item.icon size={20}></item.icon>
                            </div>
                            <p className='text-sm font-bold'>{item.desc}</p>
                        </div>
                    </div>)
                } */}


                {/* info-1  */}
                <div className='flex'>
                    <div className='bg-[#FF2929] rounded-full w-5 h-5 flex items-center justify-center text-white font-bold mr-2'>
                        <BsCheck size={20} />
                    </div>
                    <p className='text-sm font-bold'>{activities.info_one}</p>
                </div>
                {/* info-2  */}
                <div className='flex'>
                    <div className='bg-[#FF2929] rounded-full w-5 h-5 flex items-center justify-center text-white font-bold mr-2'>
                        <BsCheck size={20} />
                    </div>
                    <p className='text-sm font-bold'>{activities.info_two}</p>
                </div>
                {/* info-3  */}
                <div className='flex'>
                    <div className='bg-[#FF2929] rounded-full w-5 h-5 flex items-center justify-center text-white font-bold mr-2'>
                        <BsCheck size={20} />
                    </div>
                    <p className='text-sm font-bold'>{activities.info_three}</p>
                </div>
                {/* info-4  */}
                <div className='flex'>
                    <div className='bg-[#FF2929] rounded-full w-5 h-5 flex items-center justify-center text-white font-bold mr-2'>
                        <BsCheck size={20} />
                    </div>
                    <p className='text-sm font-bold'>{activities.info_four}</p>
                </div>
                {/* info-5  */}
                <div className='flex'>
                    <div className='bg-[#FF2929] rounded-full w-5 h-5 flex items-center justify-center text-white font-bold mr-2'>
                        <BsCheck size={20} />
                    </div>
                    <p className='text-sm font-bold'>{activities.info_five}</p>
                </div>
                {/* info-6  */}
                <div className='flex'>
                    <div className='bg-[#FF2929] rounded-full w-5 h-5 flex items-center justify-center text-white font-bold mr-2'>
                        <BsCheck size={20} />
                    </div>
                    <p className='text-sm font-bold'>{activities.info_six}</p>
                </div>
            </div>
        </div>
    );
};

export default Activities;