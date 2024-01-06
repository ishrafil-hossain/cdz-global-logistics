import { Link } from 'react-router-dom';
import axios from 'axios';
import CommonButton from "../../Shared/CommonButton/CommonButton";
import { useEffect, useState } from 'react';
import { Swiper, SwiperSlide } from 'swiper/react';

// Import Swiper styles
import 'swiper/css';
import 'swiper/css/navigation';
import 'swiper/css/pagination';
import 'swiper/css/autoplay';

// import required modules
import { Navigation, Pagination, Mousewheel, Keyboard, Autoplay } from 'swiper/modules';


const Banner = () => {
    const [banner, setBanner] = useState([]);
    
    useEffect(() => {
        const fetchData = async () => {
            try {
                const response = await axios.get('http://127.0.0.1:8000/api/home');
                setBanner(response.data?.allData);
            } catch (error) {
                console.error('Error fetching data:', error.message);
            }
        };
        fetchData();
    }, []);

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
                    banner.map((item) => (
                        <SwiperSlide key={item?.id} className='relative'>
                            <div className="w-full h-[250px] sm:h-[300px] md:h-[500px] bg-black absolute opacity-50"></div>
                            <div>
                                <img className="w-full h-[250px] sm:h-[300px] md:h-[500px]" src={`http://127.0.0.1:8000/storage/images/${item?.banner}`} alt="" />
                            </div>
                            <div className='text-white absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 text-center container mx-auto'>
                                <h2 className='text-sm sm:text-lg md:text-5xl md:mb-5 font-extrabold'>{item?.title}</h2>

                                <div className='flex justify-center'>
                                    <p className='text-xs md:text-base 2xl:text-lg break-all w-1/2'>{item?.sub_title}</p>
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