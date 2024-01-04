import React from 'react';
import { Autoplay } from 'swiper/modules';
import { Swiper, SwiperSlide } from 'swiper/react';
import 'swiper/css';
import 'swiper/css/pagination';
import 'swiper/css/navigation';


const slides = [
    {
        name: 'An Easier Way to Buy Your Next Toyota',
        title: "Air Freight",
        img: "https://i.ibb.co/rMDhHKK/air-freight.png"
    },
    {
        name: 'CDZ Global Logistics Ltd. is one of BMW',
        title: "Road Freight",
        img: "https://i.ibb.co/30Q8J7H/read.png"
    },
    {
        name: 'An Easier Way to Buy Your Next Toyota',
        title: "Ocean Freight",
        img: "https://i.ibb.co/5BLqdFY/ocean.png"
    },
    {
        name: 'An Easier Way to Buy Your Next Toyota',
        title: "Air Freight",
        img: "https://i.ibb.co/rMDhHKK/air-freight.png"
    },
    {
        name: 'CDZ Global Logistics Ltd. is one of BMW',
        title: "Road Freight",
        img: "https://i.ibb.co/30Q8J7H/read.png"
    },
    {
        name: 'An Easier Way to Buy Your Next Toyota',
        title: "Ocean Freight",
        img: "https://i.ibb.co/5BLqdFY/ocean.png"
    }
]


const CompanyPhoto = () => {
    return (
        <div className='mx-20'>
            <Swiper
                slidesPerView={3}
                spaceBetween={10}
                autoplay={{
                    delay: 1500,
                    disableOnInteraction: false,
                }}
                loop={true}
                modules={[Autoplay]}>
                {
                    slides.map((slide) => (
                        <SwiperSlide key={slide.name} className=''>
                            <img src={slide.img} alt="" />
                        </SwiperSlide>
                    ))
                }
            </Swiper>
        </div>
    );
};

export default CompanyPhoto;