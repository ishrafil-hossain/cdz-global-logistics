import React from 'react';
import notFound from '../../assets/images/404.jpg'

const NotFound = () => {
    return (
        <div >
            <img className='w-full' src={notFound} alt="404 not found image" />
        </div>
    );
};

export default NotFound;