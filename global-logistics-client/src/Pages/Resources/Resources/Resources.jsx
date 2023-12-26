import React from 'react';
import CommonBanner from '../../Shared/CommonBanner/CommonBanner';
import faqBanner from '../../../assets/images/faq/faq-banner.png'

const resources = { serviceName: "Resources", banner: faqBanner }
const Resources = () => {
    return (
        <div>
             <CommonBanner name={resources}></CommonBanner>
        </div>
    );
};

export default Resources;