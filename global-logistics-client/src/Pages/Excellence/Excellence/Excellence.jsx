import React, { useContext } from "react";
import CommonBanner from "../../Shared/CommonBanner/CommonBanner";
import { ServiceContext } from "../../../Provider/ServiceProvider";
import ExcellenceList from "../ExcellenceList/ExcellenceList";
import { Helmet } from "react-helmet-async";

const Excellence = () => {
  const { excellence } = useContext(ServiceContext);
  const {
    info_one,
    info_two,
    info_three,
    info_four,
    info_five,
    info_six,
    info_seven,
    info_eight,
    info_nine,
    info_ten,
  } = excellence || "";

  return (
    <div>
      <Helmet>
        <title>Excellence at CDZ | CDZ Logistics</title>
        <meta name="description" content="Excellence at CDZ description" />
        <link rel="canonical" href="https://cdzlogistics.com/excellence" />
      </Helmet>

      <CommonBanner name={excellence} path="excellenceBanner"></CommonBanner>
      <div className="px-5 md:px-20 my-5 md:my-12 container mx-auto">
        <h1 className="text-lg md:text-3xl text-center font-semibold">
          {excellence?.banner_title}
        </h1>
        <hr className="w-[30%] mx-auto mt-2 mb-5 md:mb-8 border border-[#899500]" />
        <div className="">
          <div className="relative flex justify-center">
            <img
              className="w-32 md:w-60 lg:w-80 h-32 md:h-60 lg:h-80"
              src={`https://backend.cdzlogistics.com/images/excellenceTopimage/${excellence?.top_image}`}
              alt="Excellence Image"
            />
            <div className="absolute transform left-1/2 -translate-x-1/2 -bottom-3 md:-bottom-4 w-12 md:w-24 h-2 md:h-2 bg-[rgb(195,195,195)] shadow-[0px_0px_2px_4px_rgba(195,195,195)] md:shadow-[0px_0px_5px_8px_rgba(195,195,195)] rounded-[300px/30px]"></div>
          </div>

          <div className="-mt-4 md:-mt-10 border-2 border-[#899500] rounded-xl px-5 pt-10 md:pt-20 pb-2 md:pb-5">
            <h2 className="text-sm md:text-xl font-semibold text-green-700 mb-2">
              {excellence?.main_title}
            </h2>
            <ExcellenceList infoList={info_one} />
            <ExcellenceList infoList={info_two} />
            <ExcellenceList infoList={info_three} />
            <ExcellenceList infoList={info_four} />
            <ExcellenceList infoList={info_five} />
            <ExcellenceList infoList={info_six} />
            <ExcellenceList infoList={info_seven} />
            {info_eight && <ExcellenceList infoList={info_eight} />}
            {info_nine && <ExcellenceList infoList={info_nine} />}
            {info_ten && <ExcellenceList infoList={info_ten} />}
          </div>
        </div>
      </div>
    </div>
  );
};

export default Excellence;
