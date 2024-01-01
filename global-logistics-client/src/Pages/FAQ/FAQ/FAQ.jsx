import React, { useEffect, useState } from 'react';
import CommonBanner from '../../Shared/CommonBanner/CommonBanner'
import faqBanner from '../../../assets/images/faq/faq-banner.png'
import Question from '../Question/Question';
import HelpCenter from '../HelpCenter/HelpCenter';
// const about = { title: "FAQ", banner: faqBanner }

const FAQ = () => {
    const [faq, setFaq] = useState({});
    useEffect(() => {
        fetch('http://127.0.0.1:8000/api/faqs')
            .then(res => res.json())
            .then(data => setFaq(data?.faqsData))
    }, [])
    return (
        <div>
            <CommonBanner name={faq} path="faqsBanner"></CommonBanner>
            <Question></Question>
            <HelpCenter></HelpCenter>
        </div>
    );
};

export default FAQ;