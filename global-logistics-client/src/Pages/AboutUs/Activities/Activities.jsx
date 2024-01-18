import React, { useContext } from 'react';
import { BsCheck } from "react-icons/bs";
import { ServiceContext } from '../../../Provider/ServiceProvider';

const Activities = () => {
    const { activities } = useContext(ServiceContext)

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
                <p className='text-base mt-3 mb-3 text-justify'>{activities?.short_des?.slice(0, 513)}</p>

                <p className='text-base mt-3 mb-10 text-justify'>{activities?.short_des?.slice(513, 764)}</p>

            </div>

            {/* list of Activities  */}
            <div className='grid grid-cols-1 md:grid-cols-2 gap-5'>
                {/* info-1  */}
                <div className='flex'>
                    <div className='bg-[#FF2929] rounded-full w-5 h-5 flex items-center justify-center text-white font-bold mr-2'>
                        <BsCheck size={20} />
                    </div>
                    <p className='text-sm font-bold'>{activities?.info_one}</p>
                </div>
                {/* info-2  */}
                <div className='flex'>
                    <div className='bg-[#FF2929] rounded-full w-5 h-5 flex items-center justify-center text-white font-bold mr-2'>
                        <BsCheck size={20} />
                    </div>
                    <p className='text-sm font-bold'>{activities?.info_two}</p>
                </div>
                {/* info-3  */}
                <div className='flex'>
                    <div className='bg-[#FF2929] rounded-full w-5 h-5 flex items-center justify-center text-white font-bold mr-2'>
                        <BsCheck size={20} />
                    </div>
                    <p className='text-sm font-bold'>{activities?.info_three}</p>
                </div>
                {/* info-4  */}
                <div className='flex'>
                    <div className='bg-[#FF2929] rounded-full w-5 h-5 flex items-center justify-center text-white font-bold mr-2'>
                        <BsCheck size={20} />
                    </div>
                    <p className='text-sm font-bold'>{activities?.info_four}</p>
                </div>
                {/* info-5  */}
                <div className='flex'>
                    <div className='bg-[#FF2929] rounded-full w-5 h-5 flex items-center justify-center text-white font-bold mr-2'>
                        <BsCheck size={20} />
                    </div>
                    <p className='text-sm font-bold'>{activities?.info_five}</p>
                </div>
                {/* info-6  */}
                <div className='flex'>
                    <div className='bg-[#FF2929] rounded-full w-5 h-5 flex items-center justify-center text-white font-bold mr-2'>
                        <BsCheck size={20} />
                    </div>
                    <p className='text-sm font-bold'>{activities?.info_six}</p>
                </div>

                {/* info-7  */}
                <div className='flex'>
                    <div className='bg-[#FF2929] rounded-full w-5 h-5 flex items-center justify-center text-white font-bold mr-2'>
                        <BsCheck size={20} />
                    </div>
                    <p className='text-sm font-bold'>{activities?.info_seven}</p>
                </div>
            </div>
        </div>
    );
};

export default Activities;