import React from 'react';
import { FaFacebookF, FaLinkedinIn, FaWhatsapp } from 'react-icons/fa6';

const TopHeader = () => {
    return (
        <div className='bg-[#DA2128] flex justify-between px-2 md:pl-28 lg:pl-48 lg:pr-20'>
            <div className="py-2 flex items-center md:text-xl">
                <FaFacebookF className='mr-2 md:mr-10 text-white' />
                <FaLinkedinIn className='mr-2 md:mr-10 text-white' />
                <FaWhatsapp color="white" />
            </div>

            {/* search bar  */}
            <div className='flex items-center'>
                <p className='text-white text-xs md:text-base '>Since | 2014</p>
                <div className="relative md:ml-10">
                    <input
                        type="text"
                        placeholder="Search..."
                        className="text-xs md:text-base pl-10 md:pr-4 py-2 focus:outline-none w-24 md:w-64 bg-[#DA2128] text-white placeholder-white"
                    />
                    <div className="absolute inset-y-0 left-0 pl-4 md:pl-3 flex items-center pointer-events-none">
                        <svg
                            className="h-4 sm:h-5 w-4 sm:w-5 text-white"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                            xmlns="http://www.w3.org/2000/svg"
                        >
                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M21 21l-4.35-4.35" />
                            <circle cx="10.5" cy="10.5" r="7.5" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    );
};

export default TopHeader;