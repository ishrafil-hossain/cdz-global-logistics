import { NavLink } from "react-router-dom";
import { ServiceContext } from "../../../Provider/ServiceProvider";
import { useContext } from "react";

const OurService = (props) => {
  const {
    icon,
    image,
    title,
    short_description,
    hover_description,
    metaAuthor,
  } = props?.service;

  const { scrollToTop } = useContext(ServiceContext);

  return (
    <div className="mx-4 md:mx-0">
      <div
        style={{
          backgroundImage: `url(https://backend.cdzlogistics.com/images/service_image/${image})`,
        }}
        className=" bg-no-repeat rounded-2xl bg-cover"
        loading="lazy"
      >
        <div className=" bg-black/60 bg-gradient-to-b hover:bg-black/70 text-white h-[200px] md:h-[335px] px-5 rounded-2xl relative group">
          {/* top left icon with background design  */}
          <div className="w-[46px] h-[70px] bg-white flex items-center justify-center rounded-bl-3xl absolute top-0 group-hover:opacity-0 transition ease-in-out duration-500">
            <div className="bg-[#DA2128] w-9 h-9 flex items-center justify-center rounded-full">
              <img
                className="w-6 h-6"
                src={`https://backend.cdzlogistics.com/images/icon/${icon}`}
                title={`${title} icon`}
                alt={`${title} icon`}
                loading="lazy"
              />
            </div>
          </div>

          {/* before hover text  */}
          <div className="group-hover:opacity-0 transition ease-in-out duration-500 absolute top-20 md:top-44 2xl:top-36 left-3 right-2">
            <h2 className="text-lg md:text-xl 2xl:text-3xl font-bold mb-3">
              {title}
            </h2>
            <p className="text-xs xl:text-sm 2xl:text-lg">
              {short_description?.slice(0, 123)}...
            </p>
          </div>

          {/* after hover text  */}
          <div className="opacity-0 group-hover:opacity-100 transition ease-in-out duration-500 absolute bottom-5 md:bottom-10 left-3 right-2">
            <p className="text-sm 2xl:text-base">
              {hover_description?.slice(0, 195)}...
            </p>

            <div className="mt-4 md:mt-6">
              <button className="bg-[#D80032] text-white hover:text-[#D80032] text-sm px-2 md:px-6 py-2 transition ease-in-out delay-75 duration-300 hover:bg-white  flex items-center group">
                {" "}
                <NavLink to={`service/${metaAuthor}`} onClick={scrollToTop}>
                  Read More{" "}
                </NavLink>
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  );
};

export default OurService;
