import { FaLocationDot } from "react-icons/fa6";
import { FiFacebook } from "react-icons/fi";
import { SlSocialLinkedin } from "react-icons/sl";
import { PiWhatsappLogo } from "react-icons/pi";
import { TbPhoneCall } from "react-icons/tb";
import { MdOutlineAttachEmail } from "react-icons/md";
import ReactWhatsapp from "react-whatsapp";
import { Link } from "react-router-dom";

const GetTouch = ({ contactInfo }) => {
    const { office_address, office_phone_one, office_phone_two, office_mail, facebook, linkedin, whatsapp_number, whatsapp_message } = contactInfo
    
    return (
        <div className="Get-Touch">
            {/* Get In Touch */}
            <div className="md:mb-10">
                <p className='px-2 py-2 bg-[#E8E8E880] border-l-4 md:mb-4 border-[#DA2128] w-24 md:w-28 text-xs'>Contact Us</p>
                <h2 className='text-lg md:text-4xl font-semibold md:mb-1 mt-2 md:mt-0'>Get In Touch With <span className="text-[#DA2128]">CDZ</span></h2>
            </div>

            {/*Corporate Office Address  */}
            <div className="flex border-b border-stone-300 py-3 md:py-6">
                <FaLocationDot className="text-[#DA2128] mt-2 text-4xl md:text-5xl" />
                <div className="ml-7 ">
                    <p className="text-base md:text-lg font-semibold">Corporate Office Address</p>
                    <p className="text-xs md:text-base">{office_address}</p>
                </div>
            </div>

            {/* Office Phone Number */}
            <div className="flex border-b border-stone-300 py-3 md:py-6">
                <TbPhoneCall className="text-[#DA2128] mt-2 text-2xl md:text-4xl" />
                <div className="ml-7">
                    <p className="text-base md:text-lg font-semibold">Office Phone Number</p>
                    <a href={`tell:${office_phone_one}`} className="text-xs md:text-base"> +{office_phone_one}</a> <br />
                    <a href={`tell:${office_phone_two}`} className="text-xs md:text-base"> +{office_phone_two}</a>
                </div>
            </div>

            {/* Email Address */}
            <div className="flex border-b border-stone-300 py-3 md:py-6">
                <MdOutlineAttachEmail className="text-[#DA2128] mt-2 text-2xl md:text-4xl" />
                <div className="ml-7 ">
                    <p className="text-base md:text-lg font-semibold">Email Address</p>
                    <a className="text-xs md:text-base" href={`mailto:${office_mail}`}>Email: {office_mail}</a>
                </div>
            </div>

            {/* Follow Us */}
            <div className="my-6">
                <p className="text-lg font-semibold">Follow Us</p>
                <div className="py-2 md:py-3 flex gap-2 text-4xl">
                    <Link to={facebook}>
                        <FiFacebook className="bg-[#EFEFEF] hover:bg-[#DA2128] hover:text-white p-2 rounded-full" />
                    </Link>

                    <Link to={linkedin} className="bg-[#EFEFEF] hover:bg-[#DA2128] hover:text-white p-2 rounded-full">
                        <SlSocialLinkedin  className="text-lg"/>
                    </Link>


                    {/* Whatsapp functionality  */}
                    {
                        whatsapp_number &&
                        <ReactWhatsapp
                            number={whatsapp_number}
                            message={whatsapp_message}>
                            <PiWhatsappLogo className="bg-[#EFEFEF]  hover:bg-[#DA2128] hover:text-white p-2 rounded-full" />
                        </ReactWhatsapp>
                    }
                </div>
            </div>
        </div>
    );
};

export default GetTouch;