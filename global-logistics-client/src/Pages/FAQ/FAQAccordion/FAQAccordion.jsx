import React from 'react';
import { Accordion } from 'react-accessible-accordion';
import 'react-accessible-accordion/dist/fancy-example.css';
import Item from '../Item/Item';

const items = [
    {
        id:1,
        question: "How do I import goods from another country?",
        ans: "Start by learning the import requirements of your products by visiting the website of your country’s Customs authorities. An experienced Customs Broker such as CDZ Global Logistics Ltd will support you through the entire import process and capable to give justified solution on behalf of your company."
    },
    {
        id:2,
        question: "How do I know what duty I have to pay on an item I am importing?",
        ans: "Unless exempt, all imported commercial goods are subject to customs duties and taxes based on their tariff classification according to the Harmonized Commodity Description and Coding System (HS Code). Some goods are also assessed in relation to other taxes – including excise duties or anti-dumping duties and some extent have the ability to educate custom concern if needed."
    },
    {
        id:3,
        question: "Do I need a special license to import / export?",
        ans: "Some goods may be subject to certain government department regulations and may require licenses, so find out the specifics before importing or exporting. In the event of a problem, such as awaiting licenses, CDZ GLOBAL LOGISTICS LTD can assist you in obtaining such license!"
    },
    {
        id:4,
        question: "How much support would you give us when we’re being audited?",
        ans: "We retain documents for the required period for auditing in every country, and can provide these quickly. Our expertise can support you in meeting your audit obligations."
    },
    {
        id:5,
        question: "Customs authorities want to perform an audit. What support can you give me?",
        ans: "We can assist with document production and collection, and review your internal procedures and transactions in preparation for your audit."
    },
    {
        id:6,
        question: "Can you help us import from new countries?",
        ans: "Yes. Whatever the cargo or country, we have the specialist in house knowledge to handle any issues & could give proper guideline to import for any country."
    },
    {
        id:7,
        question: "Can you help us educate our staff regarding customs?",
        ans: "Yes. We offer customs training programs in the country – at your office or ours."
    },
    {
        id:8,
        question: "An urgent shipment is held for release by the local health authority. Can you help?",
        ans: "Yes. We can act as an intermediary with other government agencies that have jurisdiction over the importation of goods."
    },
    {
        id:9,
        question: "Is there any way of speeding up customs?",
        ans: "We make every effort to ensure that your customs declaration is prepared and presented on time. A parts database of your products can greatly improve the time it takes to prepare declarations, and once the authorities are familiar with your company this may speed up the clearing process."
    },
    {
        id:10,
        question: "I’m unsure of the tariff classification and duty rates of a new line of products. Can you help?",
        ans: "Yes. We can assist you in determining the tariff classification and duties. It is important that you have a thorough description of the goods and know their value and origin."
    }
]

const FAQAccordion = () => {
    return (
        <div>
            <Accordion allowMultipleExpanded={true} allowZeroExpanded ={true}>
                {
                    items.map((item, index) => <Item key={index} item={item} index={index}></Item>)
                }
            </Accordion>
        </div>
    );
};

export default FAQAccordion;