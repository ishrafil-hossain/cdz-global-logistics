import React, { useContext } from 'react';
import { FaGreaterThan } from "react-icons/fa6";
import { Link } from 'react-router-dom';
import { ServiceContext } from '../../../Provider/ServiceProvider';

const CommonButton = ({ name, path }) => {
    const { scrollToTop } = useContext(ServiceContext)

    return (
        <Link
            to={path}
            onClick={scrollToTop}
            className="bg-[#D80032] text-white hover:text-[#D80032] font-bold text-sm md:text-base px-2 md:px-6 py-2 transition ease-in-out delay-75 duration-300 hover:bg-white  flex items-center group">{name}
            <span className='ml-4'>|</span>
            <span className='bg-white group-hover:bg-[#D80032] p-1 rounded-full text-[#D80032] group-hover:text-white ml-5 transition ease-in-out delay-75 duration-300'>
                <FaGreaterThan size={10} />
            </span>
        </Link>
    );
};

export default CommonButton;