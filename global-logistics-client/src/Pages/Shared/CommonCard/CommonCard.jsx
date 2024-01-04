import React from 'react';
import { BsCheck } from "react-icons/bs";

const CommonCard = ({ value , reverse, path}) => {
    const { title, short_des, info_one, info_two, image } = value ? value : ''
    
    return (
        <div className="px-5 md:px-20 my-10 md:my-20 container mx-auto">
            <div className={`grid grid-cols-1 md:grid-cols-2 gap-10 `}>

                {/* img section*/}
                <img className='w-full' src={`http://127.0.0.1:8000/storage/images/aboutus/${path}/${image}`} alt="" />

                {/* info section */}
                <div className={`${reverse}`}>
                    <h4 className='text-xl md:text-2xl font-bold text-[#FF2929] mt-1 md:mt-0'>{title}</h4>
                    <hr class="w-20 h-1 my-4 bg-red-500 border-0 rounded"></hr>
                    <p className='text-base my-2 md:my-5'>{short_des}</p>
                    {/* <div className="flex mb-3">
                        <div className='bg-[#FF2929] rounded-full w-5 h-5 flex items-center justify-center text-white font-bold mr-2'>
                            <BsCheck size={20} />
                        </div>
                        <p className='text-sm font-bold'>{info_one}</p>
                    </div>
                    <div className="flex">
                        <div className='bg-[#FF2929] rounded-full w-5 h-5 flex items-center justify-center text-white font-bold mr-2'>
                            <BsCheck size={20} />
                        </div>
                        <p className='text-sm font-bold'>{info_two}</p>
                    </div> */}
                </div>
            </div>
        </div>
    );
};

export default CommonCard;