import React, { useContext, useState } from 'react';
import bgInquire from '../../../assets/images/request-quote/bg-inquire.png'
import { ToastContainer, toast } from 'react-toastify';
import 'react-toastify/dist/ReactToastify.css';
import { ThreeDots } from 'react-loader-spinner'
import { ServiceContext } from '../../../Provider/ServiceProvider';

const Inquire = ({ quote }) => {
    const [loader, setLoader] = useState(false)
    const { services } = useContext(ServiceContext)

    const handleSubmit = async (event) => {
        setLoader(true)
        event.preventDefault();

        const formData = new FormData(event.target);
        try {
            const response = await fetch('https://cdzadmin.constructionaidltd.com/api/mail', {
                method: 'POST',
                body: formData,
            });
            if (response.ok) {
                // Handle success
                toast.success('Mail sent successfully'); // Show toast
                setLoader(false)
                event.target.reset();
            } else {
                // Handle error
                console.error('Error sending mail', response.statusText);
                toast.error('Error sending mail'); // Show error toast
                setLoader(false)
                event.target.reset();
            }
        } catch (error) {
            console.error('Error:', error);
            toast.error('Error: ' + error.message);
            setLoader(false)
            event.target.reset();
        }
    };

    return (
        <div className='md:px-24 mt-5 md:mt-20 container mx-auto'>

            {/* Inquire Title  */}
            <div className='px-5 md:px-0 mb-2 md:mb-10'>
                <p className='text-xl font-bold mb-2 md:mb-5'>Do you need support?</p>
                {/* <h4 className='text-xl md:text-4xl text-[#DA2128] font-extrabold mt-2 md:mt-5'>{quote.phone} </h4> */}
                <a href={`tell:${quote?.phone}`} className="text-xl md:text-4xl text-[#DA2128] font-bold"> {quote?.phone}</a>
                <p className='text-xs md:text-base md:mt-3'>Or write to us: <a href={`mailto:${quote?.email}`}>Email: {quote?.email}</a></p>
                
            </div>

            {/* Inquire Body  */}
            <div className='grid md:grid-cols-3 md:gap-10 bg-[#F3F3F3] p-5 md:p-10'>

                {/* Inquire Text section */}
                <div className='col-span-1 bg-no-repeat bg-left-bottom mb-2 md:mb-0 bg-hidden' style={{ backgroundImage: `url(${bgInquire})` }}>
                    <h2 className='text-lg md:text-2xl font-semibold md:mb-1 mt-2 md:mt-0'><span className="text-[#DA2128]">Inquire</span> now for grabbing faster services</h2>
                </div>

                {/* Inquire Form Section */}
                <div className='col-span-2'>
                    <form onSubmit={handleSubmit}>
                        <div className="grid md:grid-cols-2 gap-x-10 md:gap-y-5">
                            {/* Name  */}
                            <div className=" border-gray-500 py-2">
                                <label className="block uppercase tracking-wide text-gray-700 text-xs font-bold mb-2">
                                    Name <span className='text-[#D80032]'>*</span>
                                </label>
                                <input
                                    className="appearance-none bg-transparent border border-black w-full text-gray-700 mr-3 p-2" type="text"
                                    placeholder="Enter your name"
                                    name='name'
                                    aria-label="name" required />
                            </div>

                            {/* E-mail  */}
                            <div className=" border-gray-500 py-2">
                                <label className="block uppercase tracking-wide text-gray-700 text-xs font-bold mb-2">
                                    E-mail <span className='text-[#D80032]'>*</span>
                                </label>
                                <input
                                    className="appearance-none bg-transparent border border-black w-full text-gray-700 mr-3 p-2"
                                    type="email"
                                    placeholder="Enter your email"
                                    name='email'
                                    aria-label="email" required />
                            </div>

                            {/* Phone  */}
                            <div className=" border-gray-500 py-2">
                                <label className="block uppercase tracking-wide text-gray-700 text-xs font-bold mb-2">
                                    Phone <span className='text-[#D80032]'>*</span>
                                </label>
                                <input
                                    className="appearance-none bg-transparent border border-black w-full text-gray-700 mr-3 p-2 leading-tight"
                                    type="number"
                                    placeholder="Enter your Phone"
                                    name='phone'
                                    aria-label="phone" required />
                            </div>

                            {/* Service Type  */}
                            <div className="border-gray-500 py-2">
                                <label className="block uppercase tracking-wide text-gray-700 text-xs font-bold mb-2">
                                    Service Type <span className='text-[#D80032]'>*</span>
                                </label>
                                <div className="relative">
                                    <select
                                        className="block appearance-none bg-transparent border border-black w-full text-gray-700 p-2 pr-8 rounded"
                                        name='dropdown'
                                        id="grid-state"
                                        required>
                                        {services.map((service, index) => (
                                            <option
                                                key={index}
                                                value={service?.title}>
                                                {service?.title}
                                            </option>
                                        ))}
                                        <option>Others</option>
                                    </select>
                                    <div className="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-700">
                                        <svg className="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z" /></svg>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {/* File Upload Field  */}
                        <div className='py-2'>
                            <label className=" uppercase tracking-wide text-gray-700 text-xs font-bold mt-2">Upload Document</label>
                            <input
                                type="file"
                                className=" w-full border border-black "
                                name='pdf_file'
                            /> <br />
                        </div>

                        {/* Message (Text area)  */}
                        <div>
                            <label className=" uppercase tracking-wide text-gray-700 text-xs font-bold mt-2">Message <span className='text-[#D80032]'>*</span></label>
                            <textarea
                                className='w-full p-2 mt-1 bg-transparent border border-black' name="message"
                                id=""
                                cols="30"
                                rows="10"
                                placeholder='Write Your Message'
                                required
                            ></textarea>
                        </div>

                        {/* <p>{popup}</p> */}
                        <ToastContainer />

                        {/* button  */}
                        <div className="flex items-center mt-5">
                            <button className="bg-[#D80032] text-white hover:text-[#D80032] text-sm md:text-base px-2 md:px-6 py-2 mr-3 transition ease-in-out hover:bg-white border border-[#D80032] duration-300">GET A QUOTE </button>
                            {loader && <ThreeDots
                                visible={true}
                                height="40"
                                width="40"
                                color="#FF0000"
                                radius="9"
                                ariaLabel="three-dots-loading"
                                wrapperStyle={{}}
                                wrapperClass="" />}
                        </div>
                    </form>
                </div>

            </div>
        </div>
    );
};

export default Inquire;