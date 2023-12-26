import React from 'react';
import { BsCheck } from "react-icons/bs";

const CommonCard = ({ value , reverse}) => {
    const { img, name, about, info1, info2 } = value
    
    return (
        <div className="px-5 md:px-20 my-10 md:my-20">
            <div className={`grid grid-cols-1 md:grid-cols-2 items-center gap-10 `}>

                {/* img section*/}
                <img className='w-full' src={img} alt="" />

                {/* info section */}
                <div className={`${reverse}`}>
                    <h4 className='text-xl md:text-2xl font-bold text-[#FF2929] mt-1 md:mt-0'>{name}</h4>
                    <p className='text-base my-2 md:my-5'>{about}</p>
                    <div className="flex mb-3">
                        <div className='bg-[#FF2929] rounded-full w-5 h-5 flex items-center justify-center text-white font-bold mr-2'>
                            <BsCheck size={20} />
                        </div>
                        <p className='text-sm font-bold'>{info1}</p>
                    </div>
                    <div className="flex">
                        <div className='bg-[#FF2929] rounded-full w-5 h-5 flex items-center justify-center text-white font-bold mr-2'>
                            <BsCheck size={20} />
                        </div>
                        <p className='text-sm font-bold'>{info2}</p>
                    </div>
                </div>
            </div>
        </div>
    );
};

export default CommonCard;