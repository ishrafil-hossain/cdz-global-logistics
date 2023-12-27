import React from 'react';
import { Link } from 'react-router-dom';

const CompanyBrochure = () => {
    return (
        <div>
            <h4 className='text-xl font-bold mb-2'>Company Brochure</h4>
            <hr className='border border-black mb-5' />
            <p className='text-base text-justify'>CDZ Global Logistics Ltd. is a growing provider of freight forwarding and logistics services in Bangladesh. Since its humble beginning in 2014, it quickly became one of the most well-known companies in the country. It is geared to meet and overcome unforeseen future needs and challenges with its powerhouse of experiences and expertise. We are providing air freight, ocean freight, warehousing & other solutions to the international shipping community.</p>

            <p className='text-base my-5 text-justify'>CDZ Global Logistics Ltd. is a visionary company with state-of-the-art solutions and services. Our loyalty to our clients and relationships with different buyers, local vendors & suppliers helped us advance the company and attain a reputation.</p>

            <Link to='https://drive.google.com/file/d/1E4mmDngDTmWRCEBX6V5YBfLLzNmle5cR/view?usp=drive_link' without rel='noreferrer' target='_blank' className='text-[#DA2128]'>CDZ_Global_Logistics_Brochure.PDF</Link>
        </div>
    );
};

export default CompanyBrochure;