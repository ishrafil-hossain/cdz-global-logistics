
const CommonBanner = ({ name, path }) => {
    const { title, banner } = name || '';
    const imageUrl = path && banner
        ? `https://cdzadmin.constructionaidltd.com/images/${path}/${banner}`
        : 'Please wait';

    if (!imageUrl) {
        return 'Please wait';
    }

    return (

        <div className='relative'>
            <div className="w-full h-40 md:h-60 bg-black/50 absolute"></div>

            <img className="w-full h-40 md:h-60" src={imageUrl} alt="" />

            <div className="container mx-auto px-20">
                <h2 className='absolute transform -translate-y-1/2 top-1/2 text-lg md:text-4xl 2xl:text-5xl text-white md:mb-5 font-semibold'>{title}</h2>
            </div>
        </div>
    );
};

export default CommonBanner;



{/* <div className='relative bg-no-repeat bg-center h-60' style={{ backgroundImage: `url(${imageUrl})` }}>
<div className='absolute w-full h-full bg-black/50'></div>
<div className="absolute w-full text-white">
    <div className="px-5 md:px-20 py-[90px]  container mx-auto">
        <h2 className='text-lg md:text-4xl 2xl:text-5xl md:mb-5 font-semibold'>{title}</h2>
    </div>
</div>
</div> */}