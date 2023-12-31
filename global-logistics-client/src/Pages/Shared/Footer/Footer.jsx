import { FaSquareFacebook, FaLinkedin, FaSquareWhatsapp } from "react-icons/fa6";
import logo from '../../../assets/images/logo.png'
import PartnersLogo from '../../../assets/images/Partners-Logo.png'
import { LiaGreaterThanSolid } from "react-icons/lia";
import { Link } from "react-router-dom";
import CommonButton from "../CommonButton/CommonButton";
import ReactWhatsapp from "react-whatsapp";
import { useEffect, useState } from "react";

const Footer = () => {
    const [corporateOffice, SetCorporateOffice] = useState({})
    const [chattagramOffice, SetChattagramOffice] = useState({})

    // Corporate Office 
    useEffect(() => {
        fetch('http://127.0.0.1:8000/api/corporateAddress')
            .then(res => res.json())
            .then(data => SetCorporateOffice(data.corporateOfficeData))
    }, [])

    // Chattagram Office 
    useEffect(()=>{
        fetch('http://127.0.0.1:8000/api/chattogramAddress')
        .then(res => res.json())
        .then(data=> SetChattagramOffice(data.chattagramData))
    }, [])
    
    return (
        <div className="px-5 md:px-20 py-5 md:pt-20 bg-[#232323] text-white">
            <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 md:gap-20 container mx-auto">

                {/* logo section  */}
                <div className="mb-7 md:mb-0">
                    <img className="mb-2 md:mb-10" src={logo} alt="" />
                    <h2 className="text-2xl md:text-4xl font-bold">Your Gateway Around The World</h2>
                    <p className="mt-3">Ensure Consistece, Compliance Trade Activities.</p>
                    <div className="flex items-center mt-5 md:mt-10">
                        <CommonButton name={'Get Quote'}></CommonButton>
                    </div>

                    {/* social contact section  */}
                    <div className="flex text-3xl mt-4 md:mt-10">
                        <Link to='https://www.facebook.com/cdzglobalbd'>
                            <FaSquareFacebook className="mr-5" />
                        </Link>
                        <Link to="https://www.linkedin.com/company/cdz-globalbd/">
                            <FaLinkedin className="mr-5" />
                        </Link>
                        <ReactWhatsapp
                            number='+880 1828632233'
                            message='Hello Dear Logistics group, I wanna talk to you'>
                            <FaSquareWhatsapp />
                        </ReactWhatsapp>
                    </div>
                </div>

                {/* corporate office section  */}
                <div className="md:mt-[104px] mb-7 md:mb-0">
                    <h4 className="text-xl font-semibold mb-1">Corporate Office</h4>
                    <hr className="w-[35%] mb-2 md:mb-4" />
                    <p>{corporateOffice?.location}</p>
                    <p className="my-1">Phone: {corporateOffice?.phone}</p>
                    <p>Mobile: {corporateOffice?.movile_one}</p>
                    <p className="my-1">Mobile: {corporateOffice?.movile_two}</p>
                    <p>Email: {corporateOffice?.email}</p>
                </div>

                {/* Chattagram office section  */}
                <div>
                    <div className="text-white mb-5 md:mb-14">
                        <p className="text-xs">Do you want to connect with us? Please mail</p>
                        <p>{chattagramOffice?.email}</p>
                        <hr className="w-[50%] mt-1" />
                    </div>
                    <h4 className="text-xl font-semibold mb-1">Chattagram Office</h4>
                    <hr className="w-[35%] mb-2 md:mb-4" />
                    <p>{chattagramOffice?.location}</p>
                    <p className="my-1">Phone: {chattagramOffice?.phone}</p>
                    <p>Mobile: {chattagramOffice?.movile_one}</p>
                    <p className="my-1">Mobile: {chattagramOffice?.movile_two}</p>
                    <p>Email: {chattagramOffice?.email}</p>
                    <div className="mt-3 md:mt-10">
                        <img src={PartnersLogo} alt="" />
                    </div>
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