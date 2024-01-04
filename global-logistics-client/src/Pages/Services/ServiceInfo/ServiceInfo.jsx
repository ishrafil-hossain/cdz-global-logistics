import React from 'react';
import { BsCheck } from "react-icons/bs";

const ServiceInfo = ({ info,marginClass }) => {
   
    return (
        <div className={`flex ${marginClass}`}>
            <div className='bg-[#FF2929] rounded-full w-5 h-5 flex items-center justify-center text-white font-bold mr-2'>
                <BsCheck size={20} />
            </div>
            <p className='text-sm'>{info?.service_includes}</p>
        </div>
    );
};

export default ServiceInfo;