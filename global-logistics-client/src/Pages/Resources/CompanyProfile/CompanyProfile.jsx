import React from 'react';
import { Link, useLoaderData } from 'react-router-dom';

const CompanyProfile = () => {
    const data = useLoaderData()
    const profile = data.resourceData
    // console.log(profile)
    return (
        <div>
            <h4 className='text-xl font-bold mb-2'>{profile?.company_profile_title}</h4>
            <hr className='border border-black mb-5'/>
            <p className='text-base text-justify'>{profile?.company_profile_description}</p>

            <Link to={`http://127.0.0.1:8000/storage/pdf/brochurepdf/${profile?.company_profile_pdf}`} without rel='noreferrer' target='_blank' className='text-[#DA2128]'>CDZ Global Logistics {profile?.company_profile_title} PDF</Link>
        </div>
    );
};

export default CompanyProfile;