import React from 'react';
import { Autoplay } from 'swiper/modules';
import { Swiper, SwiperSlide } from 'swiper/react';
import 'swiper/css';
import 'swiper/css/pagination';
import 'swiper/css/navigation';
import './CompanyPhoto.css'
import photo1 from '../../../assets/images/cdz-photo-gallery/photo-1.jpg'
import photo2 from '../../../assets/images/cdz-photo-gallery/photo-2.jpg'
import photo3 from '../../../assets/images/cdz-photo-gallery/photo-3.jpg'
import photo4 from '../../../assets/images/cdz-photo-gallery/photo-4.jpg'
import photo5 from '../../../assets/images/cdz-photo-gallery/photo-5.jpg'
import photo6 from '../../../assets/images/cdz-photo-gallery/photo-6.jpg'
import photo7 from '../../../assets/images/cdz-photo-gallery/photo-7.jpg'

const CompanyPhoto = () => {
    return (
        <div className='mx-20 photo-gallery'>
            <Swiper
                slidesPerView={3}
                spaceBetween={10}
                autoplay={{
                    delay: 1500,
                    disableOnInteraction: false,
                }}
                loop={true}
                modules={[Autoplay]}>
                {/* {
                    slides.map((slide) => (
                        <SwiperSlide key={slide.name} className=''>
                            <img src={slide.img} alt="" />
                        </SwiperSlide>
                    ))
                } */}
                <SwiperSlide  className='w-[361px] h-[240px]'>
                    <img src={photo1} alt="" />
                </SwiperSlide>
                <SwiperSlide  className='w-[361px] h-[240px]'>
                    <img src={photo2} alt="" />
                </SwiperSlide>
                <SwiperSlide  className='w-[361px] h-[240px]'>
                    <img src={photo3} alt="" />
                </SwiperSlide>
                <SwiperSlide  className='w-[361px] h-[240px]'>
                    <img src={photo4} alt="" />
                </SwiperSlide>
                <SwiperSlide  className='w-[361px] h-[240px]'>
                    <img src={photo5} alt="" />
                </SwiperSlide>
                <SwiperSlide  className='w-[361px] h-[240px]'>
                    <img src={photo6} alt="" />
                </SwiperSlide>
                <SwiperSlide  className='w-[361px] h-[240px]'>
                    <img src={photo7} alt="" />
                </SwiperSlide>
                
            </Swiper>
        </div>
    );
};

export default CompanyPhoto;