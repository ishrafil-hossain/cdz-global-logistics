import React from 'react';
import { Link, useLoaderData } from 'react-router-dom';

const CompanyBrochure = () => {
    const data = useLoaderData()
    const brochure = data.resourceData;
    // console.log(brochure)
    return (
        <div>
            <h4 className='text-xl font-bold mb-2'>{brochure?.company_brochure_title}</h4>
            <hr className='border border-black mb-5' />
            <p className='text-base text-justify'>{brochure?.company_brochure_description}</p>

            <Link to={`http://127.0.0.1:8000/storage/pdf/brochurepdf/${brochure?.company_brochure_pdf}`} without rel='noreferrer' target='_blank' className='text-[#DA2128]'>CDZ Global Logistics {brochure?.company_brochure_title} PDF</Link>
        </div>
    );
};

export default CompanyBrochure;