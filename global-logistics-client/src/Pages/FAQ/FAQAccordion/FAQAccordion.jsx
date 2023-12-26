import React from 'react';
import { Accordion } from 'react-accessible-accordion';
import 'react-accessible-accordion/dist/fancy-example.css';
import Item from '../Item/Item';

const items = [
    {
        question: "How do I import goods from another country?",
        ans: "Leverage agile frameworks to provide a robust synopsis for strategy foster collaborative thinking to further the overall value proposition. Organically grow the holistic world view of disruptive."
    },
    {
        question: "How do I import goods from another country?",
        ans: "Leverage agile frameworks to provide a robust synopsis for strategy foster collaborative thinking to further the overall value proposition. Organically grow the holistic world view of disruptive."
    },
    {
        question: "How do I import goods from another country?",
        ans: "Leverage agile frameworks to provide a robust synopsis for strategy foster collaborative thinking to further the overall value proposition. Organically grow the holistic world view of disruptive."
    },
    {
        question: "How do I import goods from another country?",
        ans: "Leverage agile frameworks to provide a robust synopsis for strategy foster collaborative thinking to further the overall value proposition. Organically grow the holistic world view of disruptive."
    },
    {
        question: "How do I import goods from another country?",
        ans: "Leverage agile frameworks to provide a robust synopsis for strategy foster collaborative thinking to further the overall value proposition. Organically grow the holistic world view of disruptive."
    },
    {
        question: "How do I import goods from another country?",
        ans: "Leverage agile frameworks to provide a robust synopsis for strategy foster collaborative thinking to further the overall value proposition. Organically grow the holistic world view of disruptive."
    }
]

const FAQAccordion = () => {
    return (
        <div>
            <Accordion>
                {
                    items.map((item, index) => <Item key={index} item={item}></Item>)
                }
            </Accordion>
        </div>
    );
};

export default FAQAccordion;