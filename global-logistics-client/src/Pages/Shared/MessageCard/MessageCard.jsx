import React from 'react';
import quote from '../../../assets/images/about-us/quote.png'

const MessageCard = ({ messageInfo, backgroundColor, textColor, path }) => {
    const { image, name, designation, message } = messageInfo
    // console.log(backgroundColor, 'background color')
    return (
        <div className={`bg-[${backgroundColor}] text-${textColor} p-5 md:p-8 lg:p-16`}>
            <div className=' flex justify-between'>
                <div className='flex items-center gap-3'>
                    {/* Authority Image  */}
                    <img className='w-10 lg:w-16 h-10 lg:h-16 rounded-full' src={`http://127.0.0.1:8000/storage/images/${path}/${image}`} alt="" />

                    {/* Authority Name and Designation */}
                    <div>
                        <h4 className='text-base md:text-xl font-extrabold'>{name}</h4>
                        <p className='text-sm md:text-base'>{designation}, CDZ Logistics</p>
                    </div>
                </div>

                {/* Quote image  */}
                <div className='bg-red-700 p-2 w-10 lg:w-16 h-10 lg:h-16 rounded-full flex items-center justify-center'>
                    <img src={quote} alt="" />
                </div>
            </div>

            {/* Authority Message  */}
            <p className='text-sm md:text-base text-justify italic mt-3 md:mt-6 lg:mt-10'>{message}</p>
        </div>
    );
};

export default MessageCard;