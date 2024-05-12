import React from "react";

const CommonCard = ({ value, reverse, path }) => {
  const { title, short_des, image } = value ? value : "";

  return (
    <div className="px-5 md:px-20 my-10 md:my-20 container mx-auto">
      <div className={`grid grid-cols-1 md:grid-cols-2 gap-2 md:gap-10 `}>
        {/* img section*/}
        <img
          className="w-full"
          src={`https://backend.cdzlogistics.com/images/aboutus/${path}/${image}`}
          height="auto"
          width="auto"
          title={`${title} image`}
          alt={`${title} image`}
          loading="lazy"
        />

        {/* info section */}
        <div className={`${reverse}`}>
          <h3 className="text-xl md:text-2xl font-bold text-[#FF2929] mt-1 md:mt-0">
            {title}
          </h3>
          <hr className="w-20 h-1 my-4 bg-red-500 border-0 rounded"></hr>
          <p className="text-base my-2 md:my-5">{short_des}</p>
        </div>
      </div>
    </div>
  );
};

export default CommonCard;
