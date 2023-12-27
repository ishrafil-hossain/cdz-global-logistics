import React from 'react';
import bgMsg from '../../../assets/images/about-us/bg-msg.png'
import { IoIosPersonAdd } from "react-icons/io";
import { LuShip } from "react-icons/lu";

const Statistics = () => {
    return (
        <div>
            <div className='hidden md:block' style={{ backgroundImage: `url(${bgMsg})` }}>
                <div className='bg-black/80 text-white px-10 py-32  '>
                    <div className='px-40 text-5xl grid grid-cols-4 justify-between gap-10'>
                        <IoIosPersonAdd />
                        <LuShip />
                        <IoIosPersonAdd />
                        <LuShip />
                    </div>
                </div>
            </div>
        </div>
    );
};

export default Statistics;