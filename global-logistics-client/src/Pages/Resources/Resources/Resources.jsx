import React from 'react';
import CommonBanner from '../../Shared/CommonBanner/CommonBanner';
import faqBanner from '../../../assets/images/faq/faq-banner.png'
import { Link, Outlet } from 'react-router-dom';

const resources = { serviceName: "Resources", banner: faqBanner }
const Resources = () => {
    return (
        <div>
            <CommonBanner name={resources}></CommonBanner>
            <div className='grid grid-cols-3 px-24 py-20'>
                <div className='col-span-1 w-[50%]'>
                    <p className='font-bold mb-2'>Resources</p>
                    <div className='border-2 border-black border-r-0 p-2'>
                        <Link to="/resources" >Company Profile</Link>
                    </div>
                    <div className='border-2 border-black border-r-0 border-t-0 p-2'>
                        <Link to="/resources/brochure" >Company Brochure</Link>
                    </div>
                </div>

                <div className='col-span-2'>
                    <Outlet />
                </div>
            </div>
        </div>
    );
};

export default Resources;


// https://api.npoint.io/03263f8cd373019f4904

