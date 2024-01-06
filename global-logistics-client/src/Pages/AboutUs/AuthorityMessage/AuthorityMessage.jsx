import React, { useEffect, useState } from 'react';
import bgMsg from '../../../assets/images/about-us/bg-msg.png'
import quote from '../../../assets/images/about-us/quote.png'
import axios from 'axios';

const AuthorityMessage = () => {
    const [chairman, setChairman] = useState({});
    const [director, setDirector] = useState({});

    useEffect(() => {
        const fetchData = async () => {
            try {
                const response = await axios.get('http://127.0.0.1:8000/api/chairmanMessage');
                setChairman(response.data?.ChairmanData);
            } catch (error) {
                console.error('Error fetching data:', error.message);
            }
        };
        fetchData();
    }, []);

    useEffect(() => {
        const fetchData = async () => {
            try {
                const response = await axios.get('http://127.0.0.1:8000/api/authorityMessage');
                setDirector(response.data?.AuthorityData);
            } catch (error) {
                console.error('Error fetching data:', error.message);
            }
        };
        fetchData();
    }, []);

    return (
        <div className='relative mt-5 md:mt-20'>
            <div className='container mx-auto'>
                {/* Authority Title  */}
                <div className="ms-5 md:ms-0 text-center">
                    <div className="flex justify-center">
                        <span className='px-5 py-1 md:mt-0 mb-2 md:mb-8 bg-[#E8E8E880] border-l-4  border-[#FF2929] text-xs md:text-sm font-bold'>Message</span>
                    </div>
                    <h1 className="text-lg md:text-3xl font-semibold mb-4 md:mb-0">Message From Leadership</h1>
                </div>

                {/* Authority Body  */}
                <div className=' md:px-20 grid grid-cols-1 md:grid-cols-2  md:relative md:-bottom-10'>

                    {/* Managing Director Section  */}
                    <div className="bg-[#C6C6C6] text-black p-5 md:p-8 lg:p-16">
                        <div className=' flex justify-between'>
                            <div className='flex items-center gap-3'>
                                {/* Managing Image  */}
                                <img className='w-10 lg:w-16 h-10 lg:h-16 rounded-full' src={`http://127.0.0.1:8000/storage/images/md/${director?.image}`} alt="" />

                                {/* Managing Name and Designation */}
                                <div>
                                    <h4 className='text-base md:text-xl font-extrabold'>{director?.name}</h4>
                                    <p className='text-sm md:text-base'>{director?.designation}, CDZ Logistics</p>
                                </div>
                            </div>

                            {/* Quote image  */}
                            <div className='bg-red-700 p-2 w-10 lg:w-16 h-10 lg:h-16 rounded-full flex items-center justify-center'>
                                <img src={quote} alt="" />
                            </div>
                        </div>

                        {/* Authority Message  */}
                        <p className='text-sm md:text-base text-justify italic mt-3 md:mt-6 lg:mt-10'>{director?.message}</p>
                    </div>

                    {/* Chairman Section  */}
                    <div className="bg-[#DA2128] text-white p-5 md:p-8 lg:p-16">
                        <div className=' flex justify-between'>
                            <div className='flex items-center gap-3'>
                                {/* Chairman Image  */}
                                <img className='w-10 lg:w-16 h-10 lg:h-16 rounded-full' src={`http://127.0.0.1:8000/storage/images/chair/${chairman?.image}`} alt="" />

                                {/* Chairman Name and Designation */}
                                <div>
                                    <h4 className='text-base md:text-xl font-extrabold'>{chairman?.name}</h4>
                                    <p className='text-sm md:text-base'>{chairman?.designation}, CDZ Logistics</p>
                                </div>
                            </div>

                            {/* Quote image  */}
                            <div className='bg-red-700 p-2 w-10 lg:w-16 h-10 lg:h-16 rounded-full flex items-center justify-center'>
                                <img src={quote} alt="" />
                            </div>
                        </div>

                        {/* Authority Message  */}
                        <p className='text-sm md:text-base text-justify italic mt-3 md:mt-6 lg:mt-10'>{chairman?.message}</p>
                    </div>
                </div>
            </div>

            <div className='hidden md:block' style={{ backgroundImage: `url(${bgMsg})` }}>
                <div className='bg-black/50 text-white px-10 py-32'>
                </div>
            </div>
        </div>
    );
};

export default AuthorityMessage;