
const CommonBanner = ({ name, path }) => {
    const { title, banner } = name || '';
    const imageUrl = path && banner
        ? `https://cdzadmin.constructionaidltd.com/images/${path}/${banner}`
        : 'Please wait';

    if (!imageUrl) {
        return 'Please wait';
    }

    return (
        <div className='bg-no-repeat bg-center' style={{ backgroundImage: `url(${imageUrl})` }}>
            <div className='bg-black/50 text-white'>
                <div className="px-5 md:px-20 py-14 container mx-auto">
                    <h2 className='text-lg md:text-4xl 2xl:text-5xl md:mb-5 font-semibold'>{title}</h2>
                </div>
            </div>
        </div>
    );
};

export default CommonBanner;