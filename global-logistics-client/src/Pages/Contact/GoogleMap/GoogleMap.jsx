import React from 'react';

const GoogleMap = () => {
    return (
        <div>
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3651.3375753979703!2d90.41003517375222!3d23.770990487988605!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3755c7788f2fcce7%3A0xf5096fb70261ba91!2sCDZ%20Global%20Logistics%20Ltd.!5e0!3m2!1sen!2sbd!4v1701753483271!5m2!1sen!2sbd" width="100%"
                height="400"
                style={{ border: "0" }}
                allowfullscreen="yes"
                loading="lazy" referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>
    );
};

export default GoogleMap;