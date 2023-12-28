import React from 'react';
import { BsCheck } from "react-icons/bs";

const ServiceInfo = ({ service }) => {
   
    return (
        <div className='flex'>
            <div className='bg-[#FF2929] rounded-full w-5 h-5 flex items-center justify-center text-white font-bold mr-2'>
                <BsCheck size={20} />
            </div>
            <p className='text-sm'>{service?.service_includes}</p>
        </div>
    );
};

export default ServiceInfo;