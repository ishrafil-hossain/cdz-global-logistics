import warehouse from '../../../assets/images/work-flow/warehouse.png'
import destinationPort from '../../../assets/images/work-flow/destination_port.png'
import customClearance from '../../../assets/images/work-flow/custom_clearance.png'
import cdzWarehouse from '../../../assets/images/work-flow/cdz_warehouse.png'
import customerDoor from '../../../assets/images/work-flow/customer_door.png'
import arrow from '../../../assets/images/work-flow/arrow.png'
import './WorkFlow.css'
import curve from '../../../assets/images/work-flow/curve-line.svg'

const WorkFlow = () => {
    return (
        <div className="mb-5 px-5 md:px-20 py-5 md:py-20 text-xs md:text-lg relative container mx-auto">

            {/*Start Work Flow Title section */}
            <div className="pb-7 md:pb-12 ms-5 md:ms-0 text-center">
                <div className="flex justify-center">
                    <span className='px-5 py-1 mt-3 md:mt-0 mb-2 md:mb-8 bg-[#E8E8E880] border-l-4  border-red-500 text-xs md:text-sm font-bold'>How We Care</span>
                </div>
                <h4 className="text-lg md:text-4xl font-semibold mb-2 md:mb-4">CDZ Logistics Work Flow</h4>
            </div>
            {/*End Work Flow Title section */}

            {/* Start Work Flow Section  */}
            <div className='bg-no-repeat bg-center bg-contain'>
                <div className='grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-10 justify-center items-center relative'>

                    <div className='curve absolute bottom-20 w-full left-[54px] -z-10 hidden lg:block'>
                        <img className='w-screen' src={curve}  title='animation curve image' alt="animation curve image" loading="lazy"/>
                        <div className='curve-box'></div>
                    </div>

                    {/* 1. Global Supplier  */}
                    <div className='mx-auto relative h-48 bg-gradient-to-r from-white from-50%'>
                        <img className='h-[140px]' src={warehouse}  title='global supplier image' alt="global supplier image" loading="lazy"/>
                        <span className='w-10 h-10 absolute top-2 bg-white p-1 rounded-full flex items-center justify-center shadow-lg shadow-gray-500 text-red-500 font-bold'>1</span>
                        <div className='flex justify-between items-center relative'>
                            <p className='text-sm mt-3 ml-4 md:ml-0 whitespace-nowrap'>Global Supplier</p>
                            <img className='mt-3 absolute -right-10 hidden lg:block' src={arrow} title='arrow image of global supplier' alt="arrow image of global supplier" />
                        </div>
                        <hr className="w-20 h-1 my-4 bg-red-500 border-0 rounded ml-7 md:ml-2"></hr>
                    </div>

                    {/* 2. Destination Port */}
                    <div className='mx-auto relative h-48'>
                        <img className='h-[140px]' src={destinationPort}  title='Destination Port image' alt="Destination Port image" loading="lazy"/>
                        <span className='w-10 h-10 absolute top-2 bg-white p-1 rounded-full flex items-center justify-center shadow-lg shadow-gray-500 text-red-500 font-bold'>2</span>
                        <div className='flex justify-between items-center relative'>
                            <p className='text-sm mt-3 ml-7 whitespace-nowrap'>Destination Port</p>
                            <img className='mt-3 absolute -right-12 hidden lg:block' src={arrow}  title='arrow image of Destination Port' alt="arrow image of Destination Port" loading="lazy"/>
                        </div>
                        <hr className="w-20 h-1 my-4 bg-red-500 border-0 rounded mx-auto"></hr>
                    </div>

                    {/* 3. Custom Clearance */}
                    <div className='mx-auto relative h-48'>
                        <img className='h-[140px]' src={customClearance}  title='Custom Clearance image' alt="Custom Clearance image" loading="lazy"/>
                        <span className='w-10 h-10 absolute top-2 bg-white p-1 rounded-full flex items-center justify-center shadow-lg shadow-gray-500 text-red-500 font-bold ml-4 md:ml-0'>3</span>
                        <div className='flex justify-between items-center relative'>
                            <p className='text-sm mt-3 ml-7 whitespace-nowrap'>Customs Clearance</p>
                            <img className='mt-3 absolute -right-10 hidden lg:block' src={arrow} title='arrow image of customs clearance' alt="arrow image of customs clearance" loading="lazy"/>
                        </div>
                        <hr className="w-20 h-1 my-4 bg-red-500 border-0 rounded mx-auto"></hr>
                    </div>

                    {/* 4. CDZ Warehouse */}
                    <div className='mx-auto relative h-48'>
                        <img className='h-[140px]' src={cdzWarehouse}  title='CDZ Warehouse image' alt="CDZ Warehouse image" loading="lazy"/>
                        <span className='w-10 h-10 absolute top-2 bg-white p-1 rounded-full flex items-center justify-center shadow-lg shadow-gray-500 text-red-500 font-bold'>4</span>
                        <div className='flex justify-between items-center relative'>
                            <p className='text-sm mt-3 ml-7 whitespace-nowrap'>CDZ Warehouse</p>
                            <img className='mt-3 absolute -right-10 hidden lg:block' src={arrow} title='arrow image of CDZ Warehouse' alt="arrow image of CDZ Warehouse" loading="lazy"/>
                        </div>
                        <hr className="w-20 h-1 my-4 bg-red-500 border-0 rounded mx-auto"></hr>
                    </div>

                    {/* 5. Delivery At Your Doorstep */}
                    <div className='mx-auto relative h-48'>
                        <img className='h-[140px] md:ml-3' src={customerDoor}  title='Delivery At Your Doorstep image' alt="Delivery At Your Doorstep image" loading="lazy"/>
                        <span className='w-10 h-10 absolute top-2 bg-white p-1 rounded-full flex items-center justify-center shadow-lg shadow-gray-500 text-red-500 font-bold'>5</span>
                        <div>
                            <p className='text-sm mt-3 text-center whitespace-nowrap'>Delivery at Your Doorstep</p>
                        </div>
                        <hr className="w-20 h-1 my-4 bg-red-500 border-0 rounded mx-auto"></hr>
                    </div>
                </div>
            </div>
            {/* End Work Flow Section  */}
        </div>
    );
};

export default WorkFlow;