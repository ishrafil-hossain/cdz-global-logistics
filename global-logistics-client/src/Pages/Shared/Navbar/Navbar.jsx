import { useEffect, useState } from 'react';
import logo from '../../../assets/images/logo.png'
import { FaRectangleXmark } from 'react-icons/fa6';
import { GiHamburgerMenu } from 'react-icons/gi';
import { Link } from 'react-router-dom';

const Navbar = () => {
    const [open, setOpen] = useState(false);
    const [services, setServices] = useState([])

    useEffect(() => {
        fetch('http://127.0.0.1:8000/api/service')
            .then(res => res.json())
            .then(data => setServices(data.service))
    }, [])

    return (
        <nav className="flex items-center md:justify-between flex-wrap px-5 md:px-20 py-4 md:py-2 container mx-auto">
            <div className='flex items-center'>
                <div className='flex'>
                    {/* logo  */}
                    <div className="text-white ms-2 md:ms-0 w-20 h-8 md:w-36 md:h-16">
                        <img src={logo} alt="" />
                    </div>

                    {/* menu icon for mobile device  */}
                    <div
                        className='absolute right-0'
                        onClick={() => setOpen(!open)}>
                        {
                            open ? <FaRectangleXmark className='mr-2 h-8 w-10 md:hidden'></FaRectangleXmark>
                                : <GiHamburgerMenu className='mr-2 h-8 w-10 md:hidden'></GiHamburgerMenu>
                        }
                    </div>
                </div>

                {/* nav list  */}
                <div className={`ml-10 text-base absolute right-0 ${open ? 'top-24' : '-top-[500px]'} duration-1000 md:static`}>
                    <div className='bg-[#99C3ED] md:bg-inherit p-8 md:p-0 relative z-10'>

                        <Link
                            to="/"
                            className="block md:inline-block mt-2 lg:mt-0 font-bold md:mr-5 lg:mr-14"
                            onClick={() => setOpen(false)}>
                            HOME
                        </Link>

                        {/* about us with dropdown  */}
                        <span className='group'>
                            <button className="block md:inline-block mt-2 lg:mt-0 font-bold md:mr-5 lg:mr-14 text-start">ABOUT US
                                <div className="absolute -ml-32 md:ml-0 p-5 w-44 rounded-lg shadow-lg text-white bg-[#31373F] hidden group-hover:block" onClick={() => setOpen(false)}>
                                    <Link className='mt-2 block hover:border-b-2 hover:border-red-700 hover:text-gray-400' to="/about-us" >About Us</Link>
                                    <Link className='mt-2 block hover:border-b-2 hover:border-red-700 hover:text-gray-400' to="/request-quote" >Request Quote</Link>
                                    <Link className='mt-2 block hover:border-b-2 hover:border-red-700 hover:text-gray-400' to="/faq" >F.A.Q.</Link>
                                    <Link className='mt-2 block hover:border-b-2 hover:border-red-700 hover:text-gray-400' to="/resources/" >Resources</Link>
                                </div>
                            </button>
                        </span>

                        {/* services with dropdown  */}
                        <span className='group'>
                            <button className='block md:inline-block mt-2 lg:mt-0 font-bold md:mr-5 lg:mr-14'>SERVICES
                                <div className="absolute -ml-48 md:ml-0 p-5 w-60 rounded-lg shadow-lg text-white text-md bg-[#31373F] text-start hidden group-hover:block">
                                    {
                                        services?.map((service, index) => <Link key={index}
                                            className='mb-3 block hover:border-b-2 text-sm hover:border-red-700 hover:text-gray-400'
                                            to={`/service/${service?.title}`}
                                            onClick={() => setOpen(false)}
                                        >{service?.title}
                                        </Link>)
                                    }
                                </div>
                            </button>
                        </span>

                        <Link
                            to="/contact"
                            className="block md:inline-block mt-2 lg:mt-0 font-bold md:mr-5"
                            onClick={() => setOpen(false)}>
                            CONTACT
                        </Link>
                    </div>
                </div>
            </div>

            <div className='ml-20 md:ml-0 hidden md:inline'>
                <Link to='/request-quote' className="flex items-center">
                    <button className="bg-[#D80032] text-white hover:text-[#D80032] text-sm md:text-base px-2 md:px-6 py-2 transition ease-in-out hover:scale-105 hover:bg-white hover:border-2 border-[#D80032] duration-300">GET A QUOTE</button>
                </Link>
            </div>

        </nav>
    );
};

export default Navbar;