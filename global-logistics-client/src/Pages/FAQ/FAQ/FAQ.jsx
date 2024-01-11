import React, { useContext } from 'react';
import CommonBanner from '../../Shared/CommonBanner/CommonBanner'
import Question from '../Question/Question';
import HelpCenter from '../HelpCenter/HelpCenter';
import { ServiceContext } from '../../../Provider/ServiceProvider';

const FAQ = () => {
    const {faq, contact} = useContext(ServiceContext)

    return (
        <div>
            <CommonBanner name={faq} path="faqsBanner"></CommonBanner>
            <Question></Question>
            <HelpCenter contact={contact}></HelpCenter>
        </div>
    );
};

export default FAQ;