import React from 'react';
import CommonBanner from '../../Shared/CommonBanner/CommonBanner'
import faqBanner from '../../../assets/images/faq/faq-banner.png'
import Question from '../Question/Question';
import HelpCenter from '../HelpCenter/HelpCenter';
const about = { serviceName: "FAQ", banner: faqBanner }

const FAQ = () => {
    return (
        <div>
            <CommonBanner name={about}></CommonBanner>
            <Question></Question>
            <HelpCenter></HelpCenter>
        </div>
    );
};

export default FAQ;