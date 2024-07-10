import { useContext, useState } from "react";
import logo from "../../../assets/images/logo.png";
import { FaRectangleXmark } from "react-icons/fa6";
import { GiHamburgerMenu } from "react-icons/gi";
import { Link } from "react-router-dom";
import { ServiceContext } from "../../../Provider/ServiceProvider";

const Navbar = () => {
  const { services } = useContext(ServiceContext);
  const [open, setOpen] = useState(false);
  //   console.log(services);

  // added new code for remove ior and eor service
  const filteredServices = services.filter(
    (service) => service.title != "IOR & EOR"
  );
  // console.log(filteredServices)

  return (
    <nav className="flex items-center md:justify-between flex-wrap px-5 lg:px-20 py-4 md:py-2 container mx-auto">
      <div className="flex items-center">
        <div className="flex">
          {/* logo  */}
          <div className="text-white ms-2 md:ms-0 w-20 h-8 md:w-36 md:h-16 flex items-center">
            <Link to="/">
              <img src={logo} title="cdd_global_logistics_logo" alt="cdz_global_logistics_logo" />
            </Link>
          </div>

          {/* menu icon for mobile device  */}
          <div className="absolute right-0" onClick={() => setOpen(!open)}>
            {open ? (
              <FaRectangleXmark className="mr-2 h-8 w-10 md:hidden"></FaRectangleXmark>
            ) : (
              <GiHamburgerMenu className="mr-2 h-8 w-10 md:hidden"></GiHamburgerMenu>
            )}
          </div>
        </div>

        {/* nav list  */}
        <div
          className={`ml-10 text-base absolute right-0 ${
            open ? "top-24" : "-top-[500px]"
          } duration-1000 md:static`}
        >
          <div className="bg-[#99C3ED] md:bg-inherit p-8 md:p-0 relative z-10">
            <Link
              to="/"
              className="block md:inline-block mt-2 lg:mt-0 font-bold md:mr-5 lg:mr-10 border-b-2 border-transparent hover:border-[#DA2128D9]"
              onClick={() => setOpen(false)}
            >
              HOME
            </Link>

            {/* about us with dropdown  */}
            <span className="group">
              <button className="block md:inline-block mt-2 lg:mt-0 font-bold md:mr-5 lg:mr-10 text-start border-b-2 border-transparent hover:border-[#DA2128D9]">
                ABOUT US
                <div
                  className="absolute -ml-32 md:-ml-6 p-5 w-44 rounded-lg text-white hidden group-hover:block"
                  onClick={() => setOpen(false)}
                >
                  <Link
                    className="mt-2 p-1 block bg-[#DA2128D9] hover:bg-white hover:text-[#DA2128D9]"
                    to="/about-us"
                  >
                    About Us
                  </Link>

                  <Link
                    className="mt-2 p-1 block bg-[#DA2128D9] hover:bg-white hover:text-[#DA2128D9]"
                    to="/excellence"
                  >
                    Excellence at CDZ
                  </Link>

                  <Link
                    className="mt-2 p-1 block bg-[#DA2128D9] hover:bg-white hover:text-[#DA2128D9]"
                    to="/request-quote"
                  >
                    Request Quote
                  </Link>
                  <Link
                    className="mt-2 p-1 block bg-[#DA2128D9] hover:bg-white hover:text-[#DA2128D9]"
                    to="/faq"
                  >
                    F.A.Q.
                  </Link>
                  <Link
                    className="mt-2 p-1 block bg-[#DA2128D9] hover:bg-white hover:text-[#DA2128D9]"
                    to="/resources"
                  >
                    Resources
                  </Link>
                </div>
              </button>
            </span>

            {/* services with dropdown  */}
            <span className="group">
              <button className="block md:inline-block mt-2 lg:mt-0 font-bold md:mr-5 lg:mr-10 border-b-2 border-transparent hover:border-[#DA2128D9]">
                SERVICES
                <div className="absolute -ml-48 md:-ml-6 p-5 w-60 rounded-lg text-white text-md text-start hidden group-hover:block">

                   {/*  ior and eor service  */}
                   <Link
                    className="mt-2 p-1 block bg-[#DA2128D9] hover:bg-white hover:text-[#DA2128D9]"
                    to="service/ior-eor-solutions"
                    onClick={() => setOpen(false)}
                  >
                    IOR & EOR
                  </Link>

                  {/* All services without ior-eor  */}
                  {filteredServices?.map((service, index) => (
                    <Link
                      key={index}
                      className="mt-2 p-1 block bg-[#DA2128D9] hover:bg-white hover:text-[#DA2128D9]"
                      to={`/service/${service?.metaAuthor}`}
                      onClick={() => setOpen(false)}
                    >
                      {/* {service?.title} */}
                      {service?.title}
                    </Link>
                  ))}
                </div>
              </button>
            </span>

            {/* Blogs  */}
            <Link
              to="/blog"
              className="block md:inline-block mt-2 lg:mt-0 font-bold md:mr-5 lg:mr-10 border-b-2 border-transparent hover:border-[#DA2128D9]"
              onClick={() => setOpen(false)}
            >
              BLOG
            </Link>

            {/* Contact  */}
            <Link
              to="/contact"
              className="block md:inline-block mt-2 lg:mt-0 font-bold md:mr-5 border-b-2 border-transparent hover:border-[#DA2128D9]"
              onClick={() => setOpen(false)}
            >
              CONTACT
            </Link>
          </div>
        </div>
      </div>

      <div className="ml-20 md:ml-0 hidden md:inline">
        <Link to="/request-quote" className="flex items-center">
          <button className="bg-[#D80032] text-white hover:text-[#D80032] text-sm md:text-base px-2 md:px-6 py-2 transition ease-in-out hover:scale-105 hover:bg-white border-2 border-transparent hover:border-[#D80032] duration-300">
            GET A QUOTE
          </button>
        </Link>
      </div>
    </nav>
  );
};

export default Navbar;
