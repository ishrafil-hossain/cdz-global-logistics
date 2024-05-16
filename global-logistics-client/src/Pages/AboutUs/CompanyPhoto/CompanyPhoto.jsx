import React, { useEffect, useState } from "react";
import { Autoplay } from "swiper/modules";
import { Swiper, SwiperSlide } from "swiper/react";
import "swiper/css";
import "swiper/css/pagination";
import "swiper/css/navigation";
import "./CompanyPhoto.css";
import photo1 from "../../../assets/images/cdz-photo-gallery/photo-1.jpg";
import photo2 from "../../../assets/images/cdz-photo-gallery/photo-2.jpg";
import photo3 from "../../../assets/images/cdz-photo-gallery/photo-3.jpg";
import photo4 from "../../../assets/images/cdz-photo-gallery/photo-4.jpg";
import photo5 from "../../../assets/images/cdz-photo-gallery/photo-5.jpg";
import photo6 from "../../../assets/images/cdz-photo-gallery/photo-6.jpg";
import photo7 from "../../../assets/images/cdz-photo-gallery/photo-7.jpg";

const CompanyPhoto = () => {
  const [slidesPerView, setSlidesPerView] = useState(3);

  const handleResize = () => {
    // Adjust slidesPerView based on window width
    if (window.innerWidth <= 600) {
      setSlidesPerView(1);
    } else if (window.innerWidth <= 1024) {
      setSlidesPerView(2);
    } else {
      setSlidesPerView(3);
    }
  };

  // Add event listener for window resize
  useEffect(() => {
    window.addEventListener("resize", handleResize);
    handleResize(); // Call the function once to set initial value
    return () => {
      window.removeEventListener("resize", handleResize);
    };
  }, []);
  return (
    <div className="px-5 md:px-20 photo-gallery container mx-auto">
      <Swiper
        slidesPerView={slidesPerView}
        spaceBetween={10}
        autoplay={{
          delay: 1500,
          disableOnInteraction: false,
        }}
        loop={true}
        modules={[Autoplay]}
      >
        <SwiperSlide className="w-[361px] h-[240px]">
          <img
            src={photo1}
            title="Company overview image-1"
            alt="Company overview image-1"
          />
        </SwiperSlide>
        <SwiperSlide className="w-[361px] h-[240px]">
          <img
            src={photo2}
            title="Company overview image-2"
            alt="Company overview image-2"
          />
        </SwiperSlide>
        <SwiperSlide className="w-[361px] h-[240px]">
          <img
            src={photo3}
            title="Company overview image-3"
            alt="Company overview image-3"
          />
        </SwiperSlide>
        <SwiperSlide className="w-[361px] h-[240px]">
          <img
            src={photo4}
            title="Company overview image-4"
            alt="Company overview image-4"
          />
        </SwiperSlide>
        <SwiperSlide className="w-[361px] h-[240px]">
          <img
            src={photo5}
            title="Company overview image-5"
            alt="Company overview image-5"
          />
        </SwiperSlide>
        <SwiperSlide className="w-[361px] h-[240px]">
          <img
            src={photo6}
            title="Company overview image-6"
            alt="Company overview image-6"
          />
        </SwiperSlide>
        <SwiperSlide className="w-[361px] h-[240px]">
          <img
            src={photo7}
            title="Company overview image-7"
            alt="Company overview image-7"
          />
        </SwiperSlide>
      </Swiper>
    </div>
  );
};

export default CompanyPhoto;
