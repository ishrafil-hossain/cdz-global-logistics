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
    const { homeBanner } = useContext(ServiceContext)

    return (
        <div className='mx-auto'>
            <Swiper
                loop={true}
                cssMode={true}
                navigation={false}
                pagination={false}
                mousewheel={true}
                keyboard={true}
                autoplay={
                    {
                        delay: 2500,
                        pauseOnMouseEnter: true
                    }
                }
                modules={[Autoplay, Navigation, Pagination, Mousewheel, Keyboard]}
            >
                {
                    homeBanner.map((item) => (
                        <SwiperSlide key={item?.id}>
                            <div className="w-full h-[250px] sm:h-[300px] md:h-[500px] bg-black absolute opacity-50"></div>
                            <div>
                                <img className="w-full h-[250px] sm:h-[300px] md:h-[500px]" src={`https://cdzadmin.constructionaidltd.com/images/${item?.banner}`} alt="" />
                            </div>

                            <div className='container mx-auto relative'>
                                <div className='absolute bottom-10 md:bottom-28 left-5 md:left-20 md:space-y-8'>
                                    <div className='text-white md:flex items-center gap-10 lg:gap-24'>
                                        <div className='md:space-y-5'>
                                            <h1 className='text-sm sm:text-lg md:text-6xl font-extrabold'>{item?.title.slice(0, 4)}</h1>
                                            <h1 className='text-sm sm:text-lg md:text-6xl font-extrabold'>{item?.title.slice(5, 10)}</h1>
                                            <h1 className='text-sm sm:text-lg md:text-6xl font-extrabold'>{item?.title.slice(11, 20)}</h1>
                                        </div>

                                        <div className='mt-3'>
                                            <p className='text-xs text-justify md:text-lg  w-[90%] md:w-[70%]'>{item?.sub_title}</p>
                                        </div>
                                    </div>
                                    <div className="inline-block mt-5">
                                        <CommonButton name={'Read More'} path={'/about-us'}></CommonButton>
                                    </div>
                                </div>
                            </div>

                        </SwiperSlide>
                    ))
                }
            </Swiper>
        </div>
    );
};

export default Banner;