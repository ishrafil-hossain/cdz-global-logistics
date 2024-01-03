import { Link } from "react-router-dom";
import OurService from "../OurService/OurService";
import { useContext } from "react";
import { ServiceContext } from "../../../Provider/ServiceProvider";

import { Autoplay, Navigation } from 'swiper/modules';
import { Swiper, SwiperSlide } from 'swiper/react';
import 'swiper/css';
import 'swiper/css/pagination';
import 'swiper/css/navigation';


const OurServices = () => {
    const { search, services } = useContext(ServiceContext)
    const scrollToTop = () => {
        window.scrollTo(0, 0)
    }

    return (
        <div className="mb-5 md:px-20 pt-10 md:pt-20 container mx-auto">
            <div id="our-services" className="pb-7 md:pb-12 ms-5 md:ms-0 text-center">
                <div className="flex justify-center">
                    <span className='px-5 py-1 mt-3 md:mt-0 mb-2 md:mb-8 bg-[#E8E8E880] border-l-4  border-red-500 text-xs md:text-sm font-bold'>What We Do</span>
                </div>
                <h1 className="text-lg md:text-4xl font-semibold mb-2 md:mb-4">Complete Cargo & Logistics Solutions Services</h1>
                <Link to="/request-quote" onClick={scrollToTop}>Are you grab the services? <span className="text-lg text-red-500 font-bold">Get Quote</span></Link>

            </div>

            <Swiper
                slidesPerView={3}
                spaceBetween={100}
                autoplay={{
                    delay: 1000,
                    disableOnInteraction: false,
                }}
                loop={true}
                navigation={true}
                modules={[Autoplay, Navigation]}
                className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 md:gap-20 px-5 md:px-0">
                {
                    services
                        ?.filter((item) => {
                            return search.toLocaleLowerCase() === '' ? item : item.title.toLocaleLowerCase().includes(search)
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
                        return search.toLocaleLowerCase() === '' ? item : item.title.toLocaleLowerCase().includes(search);
                    }).length === 0 && (
                        <p className=" text-red-500 text-lg text-center">Your targeted service is not found</p>
                    )
                }
            </Swiper>
        </div>
    );
};

export default OurServices;