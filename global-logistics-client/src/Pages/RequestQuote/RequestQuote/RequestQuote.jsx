import React, { useContext } from 'react';
import CommonBanner from '../../Shared/CommonBanner/CommonBanner'
import Inquire from '../Inquire/Inquire';
import { ServiceContext } from '../../../Provider/ServiceProvider';

const RequestQuote = () => {
    const { quote } = useContext(ServiceContext)

    return (
        <div>
            <CommonBanner name={quote} path="RequestQuoteBanner"></CommonBanner>
            <Inquire quote={quote}></Inquire>
        </div>
    );
};

export default RequestQuote;