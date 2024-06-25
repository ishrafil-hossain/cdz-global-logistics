const CommonBanner = ({ name, path }) => {
  const { title, banner } = name || "";
  const imageUrl =
    path && banner
      ? `https://backend.cdzlogistics.com/images/${path}/${banner}`
      : "";

  if (!imageUrl) {
    return (
      <div className="flex justify-center items-center text-red-700 h-40 md:h-72">
        Something went wrong
      </div>
    );
  }

  return (
    <div className="relative">
      <div className="w-full h-40 md:h-72 bg-black/50 absolute"></div>
      <img
        className="w-full h-40 md:h-72 object-cover"
        src={imageUrl}
        height="auto"
        width="auto"
        title={`${title} image`}
        alt={`${title} image`}
        loading="lazy"
      />

      <div className="container mx-auto px-5 md:px-20">
        <h1 className="absolute transform -translate-y-1/2 top-1/2 text-lg md:text-4xl 2xl:text-5xl text-white md:mb-5 font-semibold">
          {title.replace(/-/g, " ")}
        </h1>
      </div>
    </div>
  );
};

export default CommonBanner;
