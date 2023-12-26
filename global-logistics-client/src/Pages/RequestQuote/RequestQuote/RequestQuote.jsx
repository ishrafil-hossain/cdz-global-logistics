import React from 'react';
import CommonBanner from '../../Shared/CommonBanner/CommonBanner'
import QuoteBanner from '../../../assets/images/request-quote/quoteBanner.png'
import Inquire from '../Inquire/Inquire';
const quote = { serviceName: "Request A Quote", banner: QuoteBanner }
const RequestQuote = () => {
    return (
        <div>
            <CommonBanner name={quote}></CommonBanner>
            <Inquire></Inquire>
        </div>
    );
};

export default RequestQuote;