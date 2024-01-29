import React from 'react';
import { FaRegHandPointRight } from "react-icons/fa6";

const ExcellenceList = ({ infoList }) => {
    return (
        <div className='flex mb-5'>
            <div>
                <FaRegHandPointRight className='text-[#D4824E] text-xl' />
            </div>
            <p className='text-xs md:text-base ml-3'>{infoList}</p>
        </div>
    );
};

export default ExcellenceList;