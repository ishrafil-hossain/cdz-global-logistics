import React, { useState } from 'react';
import CommonBanner from '../../Shared/CommonBanner/CommonBanner';
import faqBanner from '../../../assets/images/faq/faq-banner.png'
import { NavLink, Outlet } from 'react-router-dom';
import './Resources.css';

const resources = { title: "Resources", banner: faqBanner }
const Resources = () => {
    const [profile, setProfile] = useState(true);
    const [brochure, setBrochure] = useState(false);

    const handleProfile = () => {
        setProfile(true)
        setBrochure(false)
    }

    const handleBrochure = () => {
        setBrochure(true)
        setProfile(false)
    }

    const pr = profile ? "active" : "inactive";
    const br = brochure ? "active" : "inactive";
    return (
        <div>
            <CommonBanner name={resources}></CommonBanner>
            <div className='grid grid-cols-1 md:grid-cols-3 gap-5 px-5 md:px-24 py-20'>
                <nav className='col-span-1 w-[70%] lg:w-[50%]'>
                    <p className='font-bold mb-2'>Resources</p>
                    <div className='border-2 border-black border-r-0 p-2'>
                        <NavLink
                            onClick={handleProfile}
                            to="/resources"
                            className={pr}
                        >Company Profile</NavLink>
                    </div>
                    <div className='border-2 border-black border-r-0 border-t-0 p-2'>
                        <NavLink
                            onClick={handleBrochure}
                            to="/resources/brochure"
                            className={br}
                        >Company Brochure</NavLink>
                    </div>
                </nav>

                <div className='col-span-2'>
                    <Outlet />
                </div>
            </div>
        </div>
    );
};

export default Resources;


// https://api.npoint.io/03263f8cd373019f4904

