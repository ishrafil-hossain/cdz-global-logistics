import { FaLocationDot } from "react-icons/fa6";
import { FiPhoneCall } from "react-icons/fi";
import CommonButton from "../../Shared/CommonButton/CommonButton";

const Address = () => {
    return (
        <div className="grid grid-cols-1 md:grid-cols-2 items-center gap-5 md:gap-0 bg-white md:w-[800px] mx-auto p-4 rounded-lg">
            <div className="flex justify-around">
                <div className="my-auto pr-2 md:pr-0 items-center">
                    <div className='flex items-center'>
                        <FiPhoneCall></FiPhoneCall>
                        <h3 className='sm:text-sm text-md md:text-lg font-semibold ms-2'>Call Center</h3>
                    </div>
                    <h4>24/7 Support</h4>
                    <p className="text-xs">+880 2 48810837</p>
                    <p className="text-xs">+880 1730-345181</p>
                </div>
                <p className="border-r-2 border-black"></p>

                <div className="ps-2 md:ps-0">
                    <div className='flex items-center'>
                        <FaLocationDot></FaLocationDot>
                        <h3 className='sm:text-sm text-md md:text-lg font-semibold ms-2'>Our Location</h3>
                    </div>
                    <h4 className="font-sm">Corporate Office</h4>
                    <p className="text-xs">Loma Centre, 204-B (5th Floor) </p>
                    <p className="text-xs">Tejgaon Gulshan Link Road,Dhaka</p>
                </div>
            </div>
            <div className="flex justify-around">
                <div>
                    <h4>Chattogram Office</h4>
                    <p className="text-xs">LomaDare-E-Shahidi (3rd Floor) </p>
                    <p className="text-xs">69, Agrabad Commercial Area </p>
                    <p className="text-xs">Double Mooring, Chattogram</p>
                </div>
                <CommonButton></CommonButton>
            </div>
        </div>
    );
};

export default Address;