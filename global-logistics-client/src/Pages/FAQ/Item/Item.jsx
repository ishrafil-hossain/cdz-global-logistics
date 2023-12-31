import React from 'react';
import { AccordionItem, AccordionItemButton, AccordionItemHeading, AccordionItemPanel } from 'react-accessible-accordion';

const Item = ({ item }) => {
    return (
        <AccordionItem>
            <AccordionItemHeading>
                <AccordionItemButton>
                    {item.question}
                </AccordionItemButton>
            </AccordionItemHeading>
            <AccordionItemPanel>
                <p>
                    {item.ans}
                </p>
            </AccordionItemPanel>
        </AccordionItem>
    );
};

export default Item;