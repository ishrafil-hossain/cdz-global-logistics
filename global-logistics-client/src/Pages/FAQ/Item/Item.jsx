import React, { useState } from 'react';
import { AccordionItem, AccordionItemButton, AccordionItemHeading, AccordionItemPanel } from 'react-accessible-accordion';

const Item = ({ item, index }) => {
    const [isActive, setIsActive] = useState("");

    const toggleAccordion = (value) => {

        if (isActive === value) {
            setIsActive("")
        }
        else {
            setIsActive(value)
        }
    };

    return (
        <AccordionItem>
            <AccordionItemHeading onClick={() => toggleAccordion(index)}>
                <AccordionItemButton className={`accordion__button flex items-center text-sm md:text-base bg-black ${isActive === index && '!bg-white accordion__button:before !text-[#DA2128]'}`}>
                    <p className={isActive === index ? 'text-[#DA2128]' : 'text-black'}>{item?.question}
                    </p>
                </AccordionItemButton>
            </AccordionItemHeading>
            <AccordionItemPanel>
                <p className='text-xs md:text-sm ml-5'>
                    {item?.ans}
                </p>
            </AccordionItemPanel>
        </AccordionItem>
    );
};

export default Item;