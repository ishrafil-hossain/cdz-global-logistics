import React, { useContext } from 'react';
import ServiceInfo from '../ServiceInfo/ServiceInfo';
import IORObjective from '../../../assets/images/ior-objective-photo.png'
import { Link } from 'react-router-dom';
import { ServiceContext } from '../../../Provider/ServiceProvider';

const objectives = [
    {
        id: 1,
        service_includes: "Conducting a compliance assessment to determine import restrictions."
    },
    {
        id: 2,
        service_includes: "Taking responsibility for customs, tax, and other regulatory authorities."
    },
    {
        id: 3,
        service_includes: "Applying for the necessary import/export licenses or permits"
    },
    {
        id: 4,
        service_includes: "Complying with all necessary filing requirements for paying duties and taxes"
    },
    {
        id: 5,
        service_includes: "Simplifying the process of obtaining clearance for shipments."
    },
    {
        id: 6,
        service_includes: "Reducing the expenses of establishing legal entities in countries for clients."
    },
    {
        id: 7,
        service_includes: "Minimizing their exposure to corporate taxes."
    },
]

const IorEorService = () => {
    const { scrollToTop } = useContext(ServiceContext)

    return (
        <div className='container mx-auto'>
            <div className='px-5 md:px-24 my-5 md:my-10'>
                <div>
                    <div className='mb-5'>
                        <h2 className='text-lg md:text-3xl font-bold text-center md:px-40'>IOR/EOR Solutions</h2>
                        <hr className='w-[30%] mx-auto mt-4 border border-[#DA2128]' />
                    </div>

                    <div className='mb-5 md:mb-10 text-sm text-justify'>
                        <p className='mb-3'>We began to provide Importer of Record (IOR) and Exporter of Record (EOR) services to meet the needs and overcome the challenges of international traders by providing a unique source for trading support with its powerhouse of experiences and expertise to fulﬁl all their Import and Export requirements.</p>
                        <p className='mb-3'>At CDZ, we know the necessity of smooth export and import processes for our clients, which ensures their businesses to maintain the flow of the supply chain. Our logistics and regulatory team has expertise in reviewing your supply chain to improve customs clearance activities, identify potential risk areas, and optimize internal controls and procedures to optimize internal compliance in the most efficient way</p>
                      
                    </div>
                </div>
                <div>
                    <div className='mb-5'>
                        <h3 className='text-lg md:text-3xl font-bold text-center md:px-40'>Role of an Importer of Record</h3>
                        <hr className='w-[45%] mx-auto mt-4 border border-[#DA2128]' />
                    </div>

                    <div className='mb-5 md:mb-10 text-sm text-justify'>
                        <p className='mb-3'>As an IOR & EOR, CDZ plays an important role in controlling the import of banned substances and materials as well as in the payment of the correct customs duties - following the right tariff, and other fees to the government. As a result, IOR is accountable for importing and paying all related duties and fees on behalf of their clients.</p>

                        <p className=''>As an IOR & EOR, CDZ obtains the necessary documentation from the exporter to import and clear the goods in the destination country.</p>
                    </div>
                </div>

            </div>

            <div className='grid md:grid-cols-5 text-white'>
                <div className='relative col-start-3 bg-black col-span-3 py-7 pl-5 md:pl-20'>
                    <div className='absolute -left-[350px] hidden md:block'>
                        <img className='w-[400px]' src={IORObjective} alt="IOR/EOR Solutions Made Easy with CDZ Logistics" />
                    </div>
                    <h4 className='text-lg md:text-2xl font-semibold '>Key objectives of IOR/EOR Service</h4>
                    <hr className='w-[58%] border mt-1 mb-5 border-[#DA2128]' />
                    <p className='mb-5 md:w-3/4'>CDZ Global Logistics Ltd. assists companies that do not have a corporate presence in Bangladesh, via the use of CDZ entity.</p>
                    <div>
                        {
                            objectives?.map((service, index) => <ServiceInfo key={index} info={service} marginClass="mb-2">
                            </ServiceInfo>)
                        }
                    </div>
                    <Link to="/request-quote" onClick={scrollToTop}>
                        <button className="mt-7 bg-[#D80032] text-white hover:text-[#D80032] text-sm px-2 md:px-6 py-2 transition ease-in-out delay-75 duration-300 hover:bg-white  flex items-center group">Get Started</button>
                    </Link>
                </div>
            </div>
        </div>
    );
};

export default IorEorService;