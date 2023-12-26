import bg from '../../../assets/images/services/air-freight.png'
import { NavLink } from "react-router-dom";
const OurService = (props) => {
    const { icon, serviceName, id } = props.service
    // console.log(props.service)
    const scrollToTop = () => {
        window.scrollTo(0, 0)
    }

    return (
        <div>
            <div style={{ backgroundImage: `url(${bg})` }} className=" bg-no-repeat rounded-2xl bg-cover">
                <div className=" bg-black/60 bg-gradient-to-b hover:bg-black/70 text-white h-[335px] px-5 rounded-2xl relative group">
                    <div className="w-[46px] h-[70px] bg-white flex items-center justify-center rounded-bl-3xl absolute top-0 group-hover:opacity-0 transition ease-in-out duration-500">
                        <div className="bg-[#DA2128] w-9 h-9 flex items-center justify-center rounded-full">
                            <img className="w-6 h-6" src={icon} alt="" />
                        </div>
                    </div>
                    <div className="group-hover:opacity-0 transition ease-in-out duration-500 absolute top-44  2xl:top-36 left-3 right-2">
                        <p className='text-xs 2xl:text-base'>FEATURED STORIES</p>
                        <h2 className='text-lg md:text-xl 2xl:text-3xl font-bold mb-3'>{serviceName}</h2>
                        <p className='text-xs xl:text-sm 2xl:text-lg'>We help transport your load anyplace on the planet, making your business run easily regardless of where products</p>
                    </div>
                    <div className="opacity-0 group-hover:opacity-100 transition ease-in-out duration-500 absolute top-14 lg:top-8 xl:top-12 left-3 right-2">
                        <p className='text-sm 2xl:text-base'>We help transport your load anyplace on the planet, making your business run too easy regardless of where products Make your business run easy regardless where products</p>
                        <p className='text-sm 2xl:text-base mt-4'>We help transport your load anyplace on the planet, making your business too run easy regardless</p>
                        <div className="mt-4 md:mt-6" onClick={scrollToTop}>
                            <NavLink to={`service/${id}`}>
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