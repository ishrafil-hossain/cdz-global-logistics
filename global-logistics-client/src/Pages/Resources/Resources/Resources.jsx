import React, { useContext, useState } from 'react';
import CommonBanner from '../../Shared/CommonBanner/CommonBanner';
import { Link, NavLink, Outlet } from 'react-router-dom';
import './Resources.css';
import { ServiceContext } from '../../../Provider/ServiceProvider';

const Resources = () => {
    const { resources } = useContext(ServiceContext)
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
            <CommonBanner name={resources} path="ResourceBanner"></CommonBanner>
            <div className='grid grid-cols-1 md:grid-cols-3 gap-5 px-5 md:px-24 py-20 container mx-auto'>
                <nav className='col-span-1 w-[70%] lg:w-[50%]'>
                    <p className='font-bold mb-2'>Resources</p>
                    <div  className={`${profile ? "border-[#DA2128] border-y-2 border-s-8 text-[#DA2128]" : 'border-t-2 border-black text-black'} p-2 duration-300`}>
                        <Link
                            onClick={handleProfile}
                            to="/resources"
                           
                        >Company Profile</Link>
                    </div>
                    <div  className={`${brochure ? "border-[#DA2128] border-y-2 border-s-8 text-[#DA2128]" : 'border-b-2 border-black text-black'} p-2 duration-300`}>
                        <Link
                            onClick={handleBrochure}
                            to="/resources/brochure"
                        >Company Brochure</Link>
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

