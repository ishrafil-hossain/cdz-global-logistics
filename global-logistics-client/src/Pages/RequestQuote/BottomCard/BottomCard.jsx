import React from 'react';
import { GoArrowUpRight } from "react-icons/go";
import red from '../../../assets/images/request-quote/red.png'
import white from '../../../assets/images/request-quote/white.png'

const BottomCard = ({ img, name }) => {
    
    return (
        <div className='relative'>
            <img src={img} alt="bottom image" />
            <div className='text-white w-40 absolute left-3 bottom-8 z-10'>
                <h4>{name}</h4>
                <p className='text-[8px]'>With the cargo business blasting, financier firms are bouncing from.</p>
            </div>
            <div className='w-[153px] h-[123px] bg-black opacity-40 absolute top-1 left-1 rounded-lg'>
            </div>
            <div className='absolute left-36 bottom-2'>
                <div className='relative'>
                    <GoArrowUpRight className='absolute top-1 left-0.5 z-10 text-white' />
                </div>
                <div className='relative'>
                    <img className='absolute top-0.5 left-0.5' src={red} alt="red image" />
                </div>
                <img className='' src={white} alt="white image" />
            </div>
        </div>
    );
};

export default BottomCard;