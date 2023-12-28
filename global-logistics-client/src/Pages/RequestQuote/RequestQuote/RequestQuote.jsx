import React from 'react';
import CommonBanner from '../../Shared/CommonBanner/CommonBanner'
import QuoteBanner from '../../../assets/images/request-quote/quoteBanner.png'
import Inquire from '../Inquire/Inquire';
import { useLoaderData } from 'react-router-dom';
// const quote = { title: "Request A Quote",sub_title:"new title", banner: QuoteBanner }
const RequestQuote = () => {
    const data = useLoaderData()
    const quote = data.requestquoteData
    return (
        <div>
            <CommonBanner name={quote} path="RequestQuoteBanner"></CommonBanner>
            <Inquire quote={quote}></Inquire>
        </div>
    );
};

export default RequestQuote;