import React from 'react';
import bgInquire from '../../../assets/images/request-quote/bg-inquire.png'
import { ToastContainer, toast } from 'react-toastify';
import 'react-toastify/dist/ReactToastify.css';
import { useForm } from 'react-hook-form';

const Inquire = ({ quote }) => {
    const { register, handleSubmit, formState: { errors }, } = useForm()

    const onSubmit = async (data) => {
        console.log(data)
        try {
            const response = await fetch('http://127.0.0.1:8000/api/mail', {
                method: 'POST',
                body: formData,
            });
            if (response.ok) {
                // Handle success
                toast.success('Mail sent successfully'); // Show toast
            } else {
                // Handle error
                console.error('Error sending mail');
                toast.error('Error sending mail'); // Show error toast
            }
        } catch (error) {
            console.error('Error:', error);
            toast.error('Error: ' + error.message);
        }
    }
    // const handleSubmit = async (event) => {
    //     event.preventDefault();

    //     const formData = new FormData(event.target);
    //     try {
    //         const response = await fetch('http://127.0.0.1:8000/api/mail', {
    //             method: 'POST',
    //             body: formData,
    //         });
    //         if (response.ok) {
    //             // Handle success
    //             toast.success('Mail sent successfully'); // Show toast
    //         } else {
    //             // Handle error
    //             console.error('Error sending mail');
    //             toast.error('Error sending mail'); // Show error toast
    //         }
    //     } catch (error) {
    //         console.error('Error:', error);
    //         toast.error('Error: ' + error.message);
    //     }
    // };

    return (
        <div className='md:px-24 mt-5 md:mt-20 container mx-auto'>

            {/* Inquire Title  */}
            <div className='px-5 md:px-0 mb-2 md:mb-10'>
                <p className='text-xl font-bold'>Do you need support?</p>
                <h4 className='text-xl md:text-4xl text-[#DA2128] font-extrabold mt-2 md:mt-5'>{quote.phone} </h4>
                <p className='text-base'>Or write to us: {quote.email}</p>
            </div>

            {/* Inquire Body  */}
            <div className='grid md:grid-cols-3 md:gap-10 bg-[#F3F3F3] p-5 md:p-10'>

                {/* Inquire Text section */}
                <div className='col-span-1 bg-no-repeat bg-left-bottom mb-2 md:mb-0 bg-hidden' style={{ backgroundImage: `url(${bgInquire})` }}>
                    <h2 className='text-lg md:text-2xl font-semibold md:mb-1 mt-2 md:mt-0'><span className="text-[#DA2128]">Inquire</span> now for Grabbing faster services</h2>
                    <p className='text-sm mt-1 md:mt-8 text-justify'>CDZ Global Logistics Ltd. is a growing provider of freight forwarding and logistics services in Bangladesh. Since its humble beginning in 2014, it quickly became one of the most well-known companies in the country.</p>
                </div>

                {/* Inquire Form Section */}
                <div className='col-span-2'>
                    <form onSubmit={handleSubmit(onSubmit)}>
                        <div class="grid md:grid-cols-2 gap-x-10 md:gap-y-5">
                            {/* Name  */}
                            <div class=" border-gray-500 py-1">
                                <label class="block uppercase tracking-wide text-gray-700 text-xs font-bold mb-2" for="grid-name">
                                    Name *
                                </label>
                                <input
                                    class="appearance-none bg-transparent border border-black w-full text-gray-700 mr-3 p-2" type="text"
                                    placeholder="Enter your name"
                                    {...register("name", { required: true })}
                                    aria-label="name" />
                                {errors.name && <span className='text-[#DA2128]'>Please enter your name</span>}
                            </div>

                            {/* E-mail  */}
                            <div class=" border-gray-500 py-1">
                                <label class="block uppercase tracking-wide text-gray-700 text-xs font-bold mb-2" for="grid-name">
                                    E-mail *
                                </label>
                                <input
                                    class="appearance-none bg-transparent border border-black w-full text-gray-700 mr-3 p-2"
                                    type="email"
                                    placeholder="Enter your email"
                                    {...register("email", { required: true })}
                                    aria-label="email" />
                                {errors.email && <span className='text-[#DA2128]'>Please enter your email</span>}
                            </div>

                            {/* Phone  */}
                            <div class=" border-gray-500 py-2">
                                <label class="block uppercase tracking-wide text-gray-700 text-xs font-bold mb-2" for="grid-name">
                                    Phone *
                                </label>
                                <input
                                    class="appearance-none bg-transparent border border-black w-full text-gray-700 mr-3 p-2 leading-tight"
                                    type="number"
                                    placeholder="Enter your Phone"
                                    {...register("phone", { required: true })}
                                    aria-label="phone" />
                                {errors.phone && <span className='text-[#DA2128]'>Please provide your phone number</span>}
                            </div>

                            {/* Service Type  */}
                            <div class="border-gray-500 py-2">
                                <label class="block uppercase tracking-wide text-gray-700 text-xs font-bold mb-2" for="grid-name">
                                    Service Type *
                                </label>
                                <div class="relative">
                                    <select
                                        class="block appearance-none bg-transparent border border-black w-full text-gray-700 p-2 pr-8 rounded"
                                        {...register("dropdown", { required: true })}
                                        id="grid-state"
                                    >
                                        {errors.dropdown && <span className='text-[#DA2128]'>Please select service</span>}
                                        <option>IOR/EORSOLUTIONS (DSP)</option>
                                        <option>AIR FREIGHT</option>
                                        <option>OCEAN FREIGHT</option>
                                        <option>WAREHOUSING & DISTRIBUTION</option>
                                        <option>ROAD FREIGHT</option>
                                        <option>CUSTOMS BROKARAGE</option>
                                    </select>
                                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-700">
                                        <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z" /></svg>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {/* File Upload Field  */}
                        <div className='py-2'>
                            <label class=" uppercase tracking-wide text-gray-700 text-xs font-bold mt-2" for="grid-name">Upload Document *</label>
                            <input
                                type="file"
                                className=" w-full border border-black "
                                name='pdf_file'
                                {...register("pdf_file", { required: true })}
                            />
                            {errors.pdf_file && <span className='text-[#DA2128]'>Please upload your document</span>}
                            <br />
                        </div>

                        {/* Message (Text area)  */}
                        <div>
                            <label class=" uppercase tracking-wide text-gray-700 text-xs font-bold mt-2" for="grid-name">Message *</label>
                            <textarea
                                className='w-full p-2 mt-1 bg-transparent border border-black'
                                name="message"
                                {...register("message", { required: true })}
                                id=""
                                cols="30"
                                rows="10"
                                placeholder='Write Your Message'
                            ></textarea>
                            {errors.message && <span className='text-[#DA2128]'>Please write your message</span>}
                        </div>

                        {/* <p>{popup}</p> */}
                        <ToastContainer />

                        {/* button  */}
                        <div className="flex items-center mt-5">
                            <button className="bg-[#D80032] text-white hover:text-[#D80032] text-sm md:text-base px-2 md:px-6 py-2 transition ease-in-out hover:bg-white border border-[#D80032] duration-300">GET A QUOTE</button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    );
};

export default Inquire;