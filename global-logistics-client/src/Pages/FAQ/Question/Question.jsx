import React from 'react';
import FAQAccordion from '../FAQAccordion/FAQAccordion';
import accordion from '../../../assets/images/faq/accordion.png'

const Question = () => {
    return (
        <div className=''>
            <div className='px-5 md:px-24 md:mt-24 container mx-auto'>
                <p className='px-2 py-1 mt-2 md:mt-0 bg-[#E8E8E880] border-l-4 md:mb-4 border-red-500 w-24 md:w-28 text-xs '>Contact Us</p>
                <h2 className='text-lg md:text-3xl font-semibold md:mb-1 mt-2 md:mt-0'><span className="text-red-500">Frequently</span> Asked Questions</h2>
                <p className='text-justify pt-10'>Leverage agile frameworks to provide a robust synopsis for <br /> strategy foster collaborative thinking to further the overall <br /> value proposition. Organically grow the holistic world view <br /> of disruptive.</p>
            </div>

            {/* accordion  */}
            <div className='mt-5 bg-[#F3F3F3] '>
                <div className='grid grid-cols-1 md:grid-cols-2 gap-5 items-center md:gap-10 md:px-20 container mx-auto py-5'>
                    <FAQAccordion></FAQAccordion>
                    <div>
                        <img src={accordion} alt="" />
                    </div>
                </div>

            </div>
        </div>
    );
};

export default Question;