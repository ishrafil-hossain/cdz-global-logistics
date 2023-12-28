
const CommonBanner = ({name, path}) => {
    console.log(path, 'from common banner')
    const { title, sub_title, banner } = name;
    return (
        <div>
            <div className="w-full h-[136px] md:h-[240px] bg-black absolute top-[96px] md:top-[120px] lg:top-[120px] opacity-40">
            </div>
            <div className=''>
                <img className="w-full h-[136px] md:h-[240px]" src={`http://127.0.0.1:8000/storage/images/${path}/${banner}`} alt="" />
            </div>

            <div className='text-white absolute top-32 md:top-44 left-5 md:left-24'>
                <h2 className='text-lg md:text-4xl 2xl:text-5xl md:mb-5 font-semibold'>{title}</h2>
                <p className='text-xs md:text-base 2xl:text-lg w-[60%]'>{sub_title}</p>
            </div>
        </div>
    );
};

export default CommonBanner;