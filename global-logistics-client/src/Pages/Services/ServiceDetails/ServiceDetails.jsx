import React, { useContext } from "react";
import { Link } from "react-router-dom";
import ServiceInfo from "../ServiceInfo/ServiceInfo";
import { ServiceContext } from "../../../Provider/ServiceProvider";

const ServiceDetails = ({ services }) => {
  const { main_title, sub_title, service_list_title, image, title } = services;
  const serviceInfo = services?.parent_servicemodel;
  const { scrollToTop } = useContext(ServiceContext);
  
  let imgAltText = "";
  function setAltText(action) {
    switch (action) {
      case "Air Freight":
        imgAltText = "air freight solutions for smooth shipping worldwide";
        break;
      case "Ocean Freight":
        imgAltText = "Premier Ocean Freight Forwarder Solutions";
        break;
      case "Warehousing & Distribution":
        imgAltText = "Smart Solutions for Warehouse Management System";
        break;
      case "Road Freight":
        imgAltText = "Premium Road Freight Services";
        break;
      case "Customs Brokerage":
        imgAltText = "Customs Clearance Solution";
        break;
      case "Project Logistics":
        imgAltText = "Mastering Logistics Project Management Solutions";
        break;
      default:
        console.log("Service image");
    }
  }
  setAltText(title);

  return (
    <div className="mt-5 md:mt-10 container mx-auto">
      {/* service title  */}
      <div className="mb-5 md:mb-20 px-5 md:px-24">
        <h2 className="text-base md:text-xl lg:text-2xl font-bold text-center lg:whitespace-nowrap">
          {main_title}
        </h2>
        <hr className="w-[50%] mx-auto mt-4 border border-[#DA2128]" />
      </div>

      {/* service body  */}
      <div className="grid grid-cols-1 lg:grid-cols-2 gap-5 md:gap-10">
        {/* service info section  */}
        <div className="px-5 md:px-0 ml-0 md:ml-20">
          <div className="mb-5 md:mb-10 text-sm text-justify">
            <p className="mb-3">{sub_title}</p>
          </div>

          <div>
            <h3 className="text-base font-semibold mb-2 md:mb-5">
              {service_list_title}
            </h3>

            <div className="grid grid-cols-1 md:grid-cols-2 gap-5">
              {serviceInfo?.map((info, index) => (
                <ServiceInfo key={index} info={info}></ServiceInfo>
              ))}
            </div>

            <button className="bg-[#D80032] text-white hover:text-[#D80032] text-sm mt-5 px-2 md:px-6 py-2 mb-3 md:mb-10 transition ease-in-out delay-75 duration-300 border-2 border-transparent  hover:bg-white hover:border-[#D80032]  flex items-center group">
              {" "}
              <Link to="/request-quote" onClick={scrollToTop}>
                Get Quote{" "}
              </Link>
            </button>
          </div>
        </div>

        {/* image section  */}
        {/* <div
          className="h-[400px] lg:h-[500px]"
          style={{
            backgroundImage: `url('https://backend.cdzlogistics.com/images/service_image/${image}')`,
            backgroundSize: "cover",
            backgroundPosition: "center",
            backgroundRepeat: "no-repeat",
          }}
        ></div> */}
        <div className="h-[200px] sm:h-[400px] lg:h-[500px]">
          <img
            src={`https://backend.cdzlogistics.com/images/service_image/${image}`}
            alt={`${imgAltText}`}
            className="w-full h-full object-cover object-top"
          />
        </div>
      </div>
    </div>
  );
};

export default ServiceDetails;
