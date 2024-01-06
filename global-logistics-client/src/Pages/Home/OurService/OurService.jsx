import bg from '../../../assets/images/services/air-freight.png'
import { NavLink } from "react-router-dom";
const OurService = (props) => {
    const { icon,image, title,short_description,hover_description } = props.service
    // console.log(props.service)
    const scrollToTop = () => {
        window.scrollTo(0, 0)
    }

    return (
        <div className='mx-4 md:mx-0'>
            <div style={{ backgroundImage: `url(http://127.0.0.1:8000/storage/images/service_image/${image})` }} className=" bg-no-repeat rounded-2xl bg-cover">
                <div className=" bg-black/60 bg-gradient-to-b hover:bg-black/70 text-white h-[335px] px-5 rounded-2xl relative group">

                    {/* top left icon with background design  */}
                    <div className="w-[46px] h-[70px] bg-white flex items-center justify-center rounded-bl-3xl absolute top-0 group-hover:opacity-0 transition ease-in-out duration-500">
                        <div className="bg-[#DA2128] w-9 h-9 flex items-center justify-center rounded-full">
                            <img loading='lazy' className="w-6 h-6" src={`http://127.0.0.1:8000/storage/images/icon/${icon}`} alt="" />
                        </div>
                    </div>

                    {/* before hover text  */}
                    <div className="group-hover:opacity-0 transition ease-in-out duration-500 absolute top-44  2xl:top-36 left-3 right-2">
                        <p className='text-xs 2xl:text-base'>FEATURED STORIES</p>
                        <h2 className='text-lg md:text-xl 2xl:text-3xl font-bold mb-3'>{title}</h2>
                        <p className='text-xs xl:text-sm 2xl:text-lg'>{short_description?.slice(0, 123)}...</p>
                    </div>

                    {/* after hover text  */}
                    <div className="opacity-0 group-hover:opacity-100 transition ease-in-out duration-500 absolute bottom-10 left-3 right-2">
                        <p className='text-sm 2xl:text-base'>{hover_description?.slice(0, 195)}...</p>
                        
                        <div className="mt-4 md:mt-6" onClick={scrollToTop}>
                            <NavLink to={`service/${title}`}>
                                <button className="bg-[#D80032] text-white hover:text-[#D80032] text-sm px-2 md:px-6 py-2 transition ease-in-out delay-75 duration-300 hover:bg-white  flex items-center group">Read More</button>
                            </NavLink>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    );
};

export default OurService;