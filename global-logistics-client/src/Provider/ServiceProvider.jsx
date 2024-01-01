import React, { createContext, useEffect, useState } from 'react';

export const ServiceContext = createContext(null)
const ServiceProvider = ({ children }) => {
    const [services, setServices] = useState([]);
    const [search, setSearch] = useState('');

    useEffect(() => {
        fetch('http://127.0.0.1:8000/api/service')
            .then(res => res.json())
            .then(data => setServices(data.service))
    }, [])

    const Info = {
        services,
        search,
        setSearch
    }

    console.log('from provider', services)

    return (
        <ServiceContext.Provider value={Info}>
            {children}
        </ServiceContext.Provider>
    );
};

export default ServiceProvider;