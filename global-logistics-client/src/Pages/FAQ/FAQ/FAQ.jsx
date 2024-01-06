import React, { useEffect, useState } from 'react';
import CommonBanner from '../../Shared/CommonBanner/CommonBanner'
import Question from '../Question/Question';
import HelpCenter from '../HelpCenter/HelpCenter';
import axios from 'axios';

const FAQ = () => {
    const [faq, setFaq] = useState({});
    
    useEffect(() => {
        const fetchData = async () => {
            try {
                const response = await axios.get('http://127.0.0.1:8000/api/faqs');
                setFaq(response.data?.faqsData);
            } catch (error) {
                console.error('Error fetching data:', error.message);
            }
        };
        fetchData();
    }, []);

    return (
        <div>
            <CommonBanner name={faq} path="faqsBanner"></CommonBanner>
            <Question></Question>
            <HelpCenter></HelpCenter>
        </div>
    );
};

export default FAQ;