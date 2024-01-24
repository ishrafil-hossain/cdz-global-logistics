import React, { useContext } from 'react';
import bgMsg from '../../../assets/images/about-us/bg-msg.png'
import quote from '../../../assets/images/about-us/quote.png'
import { ServiceContext } from '../../../Provider/ServiceProvider';

const AuthorityMessage = () => {
    const { director, chairman } = useContext(ServiceContext)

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
                <div className=' md:px-20 grid grid-cols-1 md:grid-cols-2  md:relative md:-bottom-32 md:-mt-20'>

                    {/* Chairman Section  */}
                    <div className="bg-[#DA2128] text-white p-5 md:p-8 lg:p-16">
                        <div className='flex justify-between'>
                            <div className='xl:flex items-center gap-3'>
                                {/* Chairman Image  */}
                                <img className='w-10 lg:w-16 h-10 lg:h-16 rounded-full' src={`https://cdzadmin.constructionaidltd.com/images/chair/${chairman?.image}`} alt="chairman image" />

                                {/* Chairman Name and Designation */}
                                <div className='mt-2 xl:mt-0'>
                                    <h4 className='text-base md:text-xl font-extrabold'>{chairman?.name}</h4>
                                    <p className='text-sm md:text-base'>{chairman?.designation}</p>
                                    <p className='text-sm'>CDZ Global Logistics Ltd.</p>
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

                    {/* Managing Director Section  */}
                    <div className="bg-[#E8E9EB] text-black p-5 md:p-8 lg:p-16">
                        <div className=' flex justify-between'>
                            <div className='xl:flex items-center gap-3'>
                                {/* Managing Image  */}
                                <img className='w-10 lg:w-16 h-10 lg:h-16 rounded-full' src={`https://cdzadmin.constructionaidltd.com/images/md/${director?.image}`} alt="managing director image" />

                                {/* Managing Name and Designation */}
                                <div className='mt-2 xl:mt-0'>
                                    <h4 className='text-base md:text-xl font-extrabold'>{director?.name}</h4>
                                    <p className='text-sm md:text-base'>{director?.designation}</p>
                                    <p className='text-sm'>CDZ Global Logistics Ltd.</p>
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