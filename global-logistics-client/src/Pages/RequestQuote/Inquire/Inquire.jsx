import React, { useState } from 'react';
import bgInquire from '../../../assets/images/request-quote/bg-inquire.png'

const handleSubmit = async (event) => {
    event.preventDefault();
    const form = event.target;
    const name = form.name.value;
    const email = form.email.value;
    const phone = form.phone.value;
    const dropdown = form.dropdown.value;
    const pdf_file = form.pdf_file.files[0];  // Use files[0] to get the selected file
    const message = form.message.value;

<<<<<<< HEAD
    const formData = new FormData();
    formData.append('name', name);
    formData.append('email', email);
    formData.append('phone', phone);
    formData.append('dropdown', dropdown);
    formData.append('pdf_file', pdf_file);
    formData.append('message', message);

    try {
        const response = await fetch('http://127.0.0.1:8000/api/mail', {
            method: 'POST',
            body: formData
        });

        const data = await response.json();
        console.log(data);
    } catch (error) {
        console.error('Error:', error);
    }





=======
    const handleSubmit = (event) => {
        event.preventDefault();
        const form = event.target;
        const name = form.name.value;
        const email = form.email.value;
        const phone = form.phone.value;
        const dropdown = form.dropdown.value;
        const pdf_file = form.pdf_file.value;
        const message = form.message.value;
        const obj = {
            name, email, phone, dropdown, pdf_file, message
        }
        setInfo(obj)


        // send to the server 
        fetch('http://127.0.0.1:8000/api/mail', {
            method: 'POST',
            headers: {
                'content-type': 'application/json'
            },
            body: JSON.stringify(info)
        })
            .then(res => res.json())
            .then(data => console.log(data))

    }

>>>>>>> 92a72edbf751f9a345fbf40751d7533f54671131
    // console.log(info)
    return (
        <div className='md:px-24 mt-5 md:mt-20'>

            {/* Inquire Title  */}
            <div className='px-5 md:px-0 mb-2 md:mb-10'>
                <p className='text-xl font-bold'>Do you need support?</p>
                <h4 className='text-xl md:text-4xl text-[#DA2128] font-extrabold mt-2 md:mt-5'>+880 1324-243474 </h4>
                <p className='text-base'>Or write to us: info@cdzglobal.com</p>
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
                    <form onSubmit={handleSubmit}>
                        <div class="grid md:grid-cols-2 gap-x-10 md:gap-y-5">
                            {/* Name  */}
                            <div class=" border-gray-500 py-2">
                                <label class="block uppercase tracking-wide text-gray-700 text-xs font-bold mb-2" for="grid-name">
                                    Name
                                </label>
                                <input
                                    class="appearance-none bg-transparent border border-black w-full text-gray-700 mr-3 p-2" type="text"
                                    placeholder="Enter your name"
                                    name='name'
                                    aria-label="name" />
                            </div>

                            {/* E-mail  */}
                            <div class=" border-gray-500 py-2">
                                <label class="block uppercase tracking-wide text-gray-700 text-xs font-bold mb-2" for="grid-name">
                                    E-mail
                                </label>
                                <input
                                    class="appearance-none bg-transparent border border-black w-full text-gray-700 mr-3 p-2"
                                    type="email"
                                    placeholder="Enter your email"
                                    name='email'
                                    aria-label="email" />
                            </div>

                            {/* Phone  */}
                            <div class=" border-gray-500 py-2">
                                <label class="block uppercase tracking-wide text-gray-700 text-xs font-bold mb-2" for="grid-name">
                                    Phone
                                </label>
                                <input
                                    class="appearance-none bg-transparent border border-black w-full text-gray-700 mr-3 p-2 leading-tight"
                                    type="number"
                                    placeholder="Enter your Phone"
                                    name='phone'
                                    aria-label="phone" />
                            </div>

                            {/* Service Type  */}
                            <div class="border-gray-500 py-2">
                                <label class="block uppercase tracking-wide text-gray-700 text-xs font-bold mb-2" for="grid-name">
                                    Service Type
                                </label>
                                <div class="relative">
                                    <select
                                        class="block appearance-none bg-transparent border border-black w-full text-gray-700 p-2 pr-8 rounded"
                                        name='dropdown'
                                        id="grid-state">
                                        <option>Select Service</option>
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
                            <label class=" uppercase tracking-wide text-gray-700 text-xs font-bold mt-2" for="grid-name">Upload Document</label>
                            <input
                                type="file"
                                className=" w-full border border-black "
                                name='pdf_file'
                            /> <br />
                        </div>

                        {/* Message (Text area)  */}
                        <div>
                            <label class=" uppercase tracking-wide text-gray-700 text-xs font-bold mt-2" for="grid-name">Message</label>
                            <textarea
                                className='w-full p-2 mt-1 bg-transparent border border-black' name="message"
                                id=""
                                cols="30"
                                rows="10"
                                placeholder='Write Your Message'></textarea>
                        </div>
                        <div className="flex items-center">
                            <button className="bg-[#D80032] text-white hover:text-[#D80032] text-sm md:text-base px-2 md:px-6 py-2 transition ease-in-out hover:bg-white border border-[#D80032] duration-300">GET A QUOTE</button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    );
};

export default Inquire;