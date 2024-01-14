import { Link } from 'react-router-dom';
import axios from 'axios';
import CommonButton from "../../Shared/CommonButton/CommonButton";
import { useContext, useEffect, useState } from 'react';
import { Swiper, SwiperSlide } from 'swiper/react';

// Import Swiper styles
import 'swiper/css';
import 'swiper/css/navigation';
import 'swiper/css/pagination';
import 'swiper/css/autoplay';

// import required modules
import { Navigation, Pagination, Mousewheel, Keyboard, Autoplay } from 'swiper/modules';
import { ServiceContext } from '../../../Provider/ServiceProvider';


const Banner = () => {
    const { homeBanner} = useContext(ServiceContext)

    return (
        <div className='container mx-auto'>
            <Swiper
                loop={true}
                cssMode={true}
                navigation={false}
                pagination={false}
                mousewheel={true}
                keyboard={true}
                autoplay={true}
                modules={[Autoplay, Navigation, Pagination, Mousewheel, Keyboard]}
            >
                {
                    homeBanner.map((item) => (
                        <SwiperSlide key={item?.id} className='relative'>
                            <div className="w-full h-[250px] sm:h-[300px] md:h-[500px] bg-black absolute opacity-50"></div>
                            <div>
                                <img className="w-full h-[250px] sm:h-[300px] md:h-[500px]" src={`https://cdzadmin.constructionaidltd.com/images/${item?.banner}`} alt="" />
                            </div>
                            <div className='text-white absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 text-center container mx-auto'>
                                <h1 className='text-sm sm:text-lg md:text-6xl md:mb-5 font-extrabold'>{item?.title}</h1>

                                <div className='flex justify-center px-5 sm:px-10 md:px-0 mt-3'>
                                    <p className='text-xs md:text-base  2xl:text-lg break-all md:w-2/3'>{item?.sub_title}</p>
                                </div>
                                <Link to="/about-us" className="flex items-center justify-center mt-5 md:mt-10">
                                    <CommonButton name={'Read More'}></CommonButton>
                                </Link>
                            </div>
                        </SwiperSlide>
                    ))
                }
            </Swiper>
        </div>
    );
};

export default Banner;