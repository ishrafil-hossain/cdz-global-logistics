import { Link } from 'react-router-dom';
import homeBanner from '../../../assets/images/home-banner.png';
import CommonButton from "../../Shared/CommonButton/CommonButton";
import { useEffect, useState } from 'react';

const Banner = () => {
    const [banner, setBanner] = useState('');
    useEffect(() => {
        fetch('http://127.0.0.1:8000/api/home')
            .then(res => res.json())
            .then(data => setBanner(data.allData))
    }, [])
    // console.log(banner.title)
    return (
        <div className="relative">
            <div className="w-full h-[250px] sm:h-[300px] md:h-[500px] bg-black absolute opacity-50"></div>
            <div className=''>
                <img className="w-full h-[250px] sm:h-[300px] md:h-[500px]" src={`http://127.0.0.1:8000/storage/images/${banner?.banner}`} alt="Home Banner" />
            </div>

            <div className='text-white absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 text-center container mx-auto'>
                <h2 className='text-sm sm:text-lg md:text-5xl md:mb-5 font-extrabold'>{banner?.title}</h2>

                <div className='flex justify-center'>
                    <p className='text-xs md:text-base 2xl:text-lg break-all w-1/2'>{banner?.sub_title}</p>
                </div>
                <Link to="/about-us" className="flex items-center justify-center mt-5 md:mt-10">
                    <CommonButton name={'Read More'}></CommonButton>
                </Link>
            </div>
        </div>
    );
};

export default Banner;