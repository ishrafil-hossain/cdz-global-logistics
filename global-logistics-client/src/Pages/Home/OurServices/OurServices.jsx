import OurService from "../OurService/OurService";
import { useContext } from "react";
import { ServiceContext } from "../../../Provider/ServiceProvider";
import { RotatingLines } from 'react-loader-spinner'

import { Autoplay,Navigation } from 'swiper/modules';
import { Swiper, SwiperSlide } from 'swiper/react';
import 'swiper/css';

import { AiOutlineArrowLeft, AiOutlineArrowRight } from "react-icons/ai";


const OurServices = () => {
    const { search, services, loading } = useContext(ServiceContext)
    console.log(services)

    return (
        <div className="mb-5 md:px-20 pt-10 md:pt-20 container mx-auto">
            <div id="our-services" className="pb-7 md:pb-12 ms-5 md:ms-0 text-center">
                <div className="flex justify-center">
                    <span className='px-5 py-1 mt-3 md:mt-0 mb-2 md:mb-8 bg-[#E8E8E880] border-l-4  border-red-500 text-xs md:text-sm font-bold'>What We Do</span>
                </div>
                <h1 className="text-lg md:text-4xl font-semibold mb-2 md:mb-4">Complete Logistics Solution</h1>

                {
                    loading && <div className="flex justify-center mt-2 md:mt-10">
                        <RotatingLines
                            visible={true}
                            height="80"
                            width="80"
                            color="#FF0000"
                            strokeWidth="5"
                            animationDuration="0.75"
                            ariaLabel="rotating-lines-loading"
                            wrapperStyle={{}}
                            wrapperClass=""/>
                    </div>
                }
            </div>

            <div className="relative">
                <button
                    className='absolute !left-5 md:!-left-14 swiper-button-prev !text-[#DA2128] rounded-full !text-7xl p-1'
                >
                    <AiOutlineArrowLeft />
                </button>
                <button
                    className='absolute !right-5 md:!-right-14 swiper-button-next !text-[#DA2128] rounded-full !text-7xl p-1'
                >
                    <AiOutlineArrowRight />
                </button>

                <div>
                    <Swiper
                        loop={true}
                        slidesPerView={3}
                        spaceBetween={80}
                        autoplay={{
                            delay: 3000,
                            disableOnInteraction: false,
                        }}
                        breakpoints={{
                            0: {
                                slidesPerView: 1,
                            },
                            668: {
                                slidesPerView: 2,
                            },
                            1024: {
                                slidesPerView: 3,
                            },
                        }}
                        pagination={true}
                        navigation={{
                            nextEl: '.swiper-button-next',
                            prevEl: '.swiper-button-prev',
                        }}
                        modules={[Navigation, Autoplay]}
                        className="mySwiper"
                    >
                        {
                            services
                                ?.filter((item) => {
                                    return search.toLocaleLowerCase() === '' ? item : item.title.toLocaleLowerCase().includes(search.toLocaleLowerCase())
                                }).
                                map((service, index) => (
                                    <SwiperSlide key={index}>
                                        <OurService
                                            service={service}
                                        ></OurService>
                                    </SwiperSlide>
                                ))
                        }
                        {
                            services && services.length > 0 && services.filter((item) => {
                                return search.toLocaleLowerCase() === '' ? item : item.title.toLocaleLowerCase().includes(search.toLocaleLowerCase());
                            }).length === 0 && (
                                <p className=" text-red-500 text-lg text-center">Your targeted service is not found. Try again</p>
                            )
                        }
                    </Swiper>
                </div>
            </div>
        </div>
    );
};

export default OurServices;