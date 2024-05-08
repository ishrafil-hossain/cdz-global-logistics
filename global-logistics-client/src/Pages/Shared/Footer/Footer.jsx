import { FaSquareFacebook, FaLinkedin, FaSquareWhatsapp } from "react-icons/fa6";
import logo from '../../../assets/images/footer-logo.png'
import PartnersLogo from '../../../assets/images/Partners-Logo.png'
import { Link } from "react-router-dom";
import CommonButton from "../CommonButton/CommonButton";
import ReactWhatsapp from "react-whatsapp";
import { useContext } from "react";
import { ServiceContext } from "../../../Provider/ServiceProvider";

const Footer = () => {
    const { corporateOffice, chattagramOffice, contact } = useContext(ServiceContext)
    const { facebook, linkedin, whatsapp_number, whatsapp_message } = contact ? contact : ''

    const scrollToTop = () => {
        window.scrollTo(0, 0)
    }

    return (
        <div className="px-5 md:px-20 py-5 md:pt-20 bg-[#232323] text-white">
            <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 md:gap-20 container mx-auto">

                {/* logo section  */}
                <div className="mb-7 md:mb-0">
                    <Link to="/" onClick={scrollToTop}>
                        <img className="mb-2 md:mb-10 w-[129px] h-[54px]" src={logo} title="footer logo" alt="cdd_global_logistics_footer_logo"/>
                    </Link>
                    <h5 className="text-2xl md:text-4xl font-bold">Your Gateway Around The World</h5>
                    <p className="mt-3">Ensure Consistency & Compliance Trade Activities.</p>
                    <div className="flex items-center mt-5 md:mt-10">
                        <CommonButton name={'Get Quote'} path="/request-quote"></CommonButton>
                    </div>

                    {/* social contact section  */}
                    <div className="flex text-3xl mt-4 md:mt-10">
                        <Link to={facebook}>
                            <FaSquareFacebook className="mr-5 hover:text-[#DA2128]" />
                        </Link>
                        <Link to={linkedin}>
                            <FaLinkedin className="mr-5 hover:text-[#DA2128]" />
                        </Link>
                        <ReactWhatsapp
                            number={whatsapp_number ? whatsapp_number : ''}
                            message={whatsapp_message ? whatsapp_message : ''}>
                            <FaSquareWhatsapp className="hover:text-[#DA2128]"/>
                        </ReactWhatsapp>
                    </div>
                </div>

                {/* corporate office section  */}
                <div className="md:mt-[104px] mb-7 md:mb-0 ">
                    <h6 className="text-xl font-semibold mb-1">Corporate Office</h6>
                    <hr className="w-[35%] mb-2 md:mb-4" />
                    {corporateOffice &&
                        <div className="text-sm">
                            <p>{corporateOffice?.location}</p>
                            <a href={`tell:${corporateOffice?.phone}`} className="my-1"> {corporateOffice?.phone}</a> <br />
                            <a href={`tell:${corporateOffice?.phone_two}`} className="my-1">{corporateOffice?.phone_two}</a> <br />
                            <a href={`tell:${corporateOffice?.movile_one}`}>{corporateOffice?.movile_one}</a> <br />
                            <a href={`tell:${corporateOffice?.movile_two}`} className="my-1"> {corporateOffice?.movile_two}</a> <br />
                            <a href={`mailto:${corporateOffice?.email}`}>Email: {corporateOffice?.email}</a>
                        </div>
                    }
                </div>

                {/* Chattogram office section  */}
                <div>
                    <div className="text-white mb-5 md:mb-14">
                        <p className="text-xs">Do you want to connect with us? Please mail</p>
                        <hr className="w-[50%] mt-1" />
                        {corporateOffice &&
                            <a href={`mailto:${corporateOffice?.email}`}>Email: {corporateOffice?.email}</a>
                        }
                    </div>
                    <h6 className="text-xl font-semibold mb-1">Chattogram Office</h6>
                    <hr className="w-[35%] mb-2 md:mb-4" />
                    {chattagramOffice &&
                        <div className="text-sm">
                            <p>{chattagramOffice?.location}</p>
                            <a href={`tell:${chattagramOffice?.phone}`} className="my-2"> {chattagramOffice?.phone}</a>
                            <a href={`tell:${chattagramOffice?.phone_two}`} className="my-2">{chattagramOffice?.phone_two}</a>
                            <a href={`tell:${chattagramOffice?.movile_one}`}>{chattagramOffice?.movile_one}</a>
                            <a href={`tell:${chattagramOffice?.movile_two}`} className="my-2"> {chattagramOffice?.movile_two}</a>
                            <a href={`mailto:${chattagramOffice?.email}`}>Email: {chattagramOffice?.email}</a>
                            <div className="mt-3 md:mt-10">
                                <img src={PartnersLogo} title="cdz partners logo" alt="cdz_partner_logo"/>
                            </div>
                        </div>
                    }
                </div>
            </div>

            {/* copy write and develop section  */}
            <div className="md:flex justify-between mt-5 md:mt-10 container mx-auto">
                <p className="md:mr-28 text-xs"> &copy; 2022 CDZ Global Logistics Ltd. All rights reserved.</p>
                <Link to="https://flytesolutions.com" className="hover:text-[#DA2128] text-xs">Developed By - Flyte Solutions Ltd.</Link>
            </div>
        </div>
    );
};

export default Footer;