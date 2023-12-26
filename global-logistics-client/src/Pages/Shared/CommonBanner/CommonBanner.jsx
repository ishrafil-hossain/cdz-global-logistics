
const CommonBanner = (props) => {
    const { serviceName, banner } = props.name;
    return (
        <div>
            <div className="w-full h-[136px] md:h-[240px] bg-black absolute top-[96px] md:top-[120px] lg:top-[120px] opacity-40">
            </div>
            <div className=''>
                <img className="w-full h-[136px] md:h-[240px]" src={banner} alt="" />
            </div>

            <div className='text-white absolute top-32 md:top-44 left-5 md:left-24'>
                <h2 className='text-lg md:text-4xl 2xl:text-5xl md:mb-5 font-semibold'>{serviceName}</h2>
                <p className='text-xs md:text-base 2xl:text-lg'>For all enquires, please contact with us on below address. <br /> We are new generation full service logistics company</p>
            </div>
        </div>
    );
};

export default CommonBanner;