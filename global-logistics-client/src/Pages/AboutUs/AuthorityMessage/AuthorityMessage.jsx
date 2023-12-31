import React, { useEffect, useState } from 'react';
import bgMsg from '../../../assets/images/about-us/bg-msg.png'
import MessageCard from '../../Shared/MessageCard/MessageCard';
import Director from '../../../assets/images/about-us/director.png'
import Chairman from '../../../assets/images/about-us/chairman.png'

const AuthorityMessage = () => {
    const [chairman, setChairman] = useState({});
    const [director, setDirector] = useState({});

    useEffect(() => {
        fetch('http://127.0.0.1:8000/api/chairmanMessage')
            .then(res => res.json())
            .then(data => setChairman(data.ChairmanData))
    }, [])

    useEffect(() => {
        fetch('http://127.0.0.1:8000/api/authorityMessage')
            .then(res => res.json())
            .then(data => setDirector(data.AuthorityData))
    }, [])

    return (
        <div className='relative mt-5 md:mt-20'>
            <div className='container mx-auto'>
                {/* Authority Title  */}
                <div className="ms-5 md:ms-0 text-center">
                    <div className="flex justify-center">
                        <span className='px-5 py-1 md:mt-0 mb-2 md:mb-8 bg-[#E8E8E880] border-l-4  border-[#FF2929] text-xs md:text-sm font-bold'>Message</span>
                    </div>
                    <h1 className="text-lg md:text-3xl font-semibold mb-4 md:mb-0">Message From Leadership</h1>
                </div>

                {/* Authority Body  */}
                <div className=' md:px-20 grid grid-cols-1 md:grid-cols-2  md:relative md:-bottom-10'>
                    {/* <MessageCard messageInfo={chairman} backgroundColor="black" textColor='black' path="managing"></MessageCard> */}
                    
                    <MessageCard messageInfo={chairman} backgroundColor="#eeeeee" textColor='black' path="managing"></MessageCard>

                    <MessageCard messageInfo={director} backgroundColor="#DA2128" textColor='white' path="chairman"></MessageCard>
                </div>
            </div>

            <div className='hidden md:block' style={{ backgroundImage: `url(${bgMsg})` }}>
                <div className='bg-black/50 text-white px-10 py-32'>
                </div>
            </div>
        </div>
    );
};

export default AuthorityMessage;