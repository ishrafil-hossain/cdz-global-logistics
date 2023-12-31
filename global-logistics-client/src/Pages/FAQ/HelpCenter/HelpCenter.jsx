import React from 'react';
import bgMsg from '../../../assets/images/about-us/bg-msg.png'
import { FiPhone } from "react-icons/fi";

const HelpCenter = () => {
    return (
        <div style={{ backgroundImage: `url(${bgMsg})` }}>
            <div className='bg-[#D80032]/60 text-white'>
                <div className='px-5 md:px-24 py-5 md:py-16 grid grid-cols-1 md:grid-cols-2 gap-5 items-center container mx-auto'>
                    <div>
                        <h4 className='text-2xl font-bold'>How can we help you?</h4>
                        <p className='text-sm my-5'>Get questions? We are here to answer you.</p>
                        <button className="bg-[#D80032] text-white hover:text-[#D80032] text-sm px-2 md:px-6 py-2 border border-white transition ease-in-out delay-75 duration-300 hover:bg-white  flex items-center"><FiPhone className='mr-2' /> Call Now</button>
                    </div>
                    <div className='bg-black/70 p-5'>
                        <p className='text-sm text-[#D80032]'>We are careful</p>
                        <h4 className='text-xl font-bold mb-5'>CDZ Global Logistics</h4>
                        <p className='text-sm'>CDZ Global Logistics Ltd. is a growing provider of freight forwarding and logistics services in Bangladesh. Since its humble beginning in 2014, it quickly became one of the most well-known companies in the country.</p>
                    </div>
                </div>
            </div>
        </div>
    );
};

export default HelpCenter;