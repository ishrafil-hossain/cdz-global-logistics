import React, { useContext } from "react";
import { Link } from "react-router-dom";
import { ServiceContext } from "../../../Provider/ServiceProvider";

const CompanyBrochure = () => {
  const { resources } = useContext(ServiceContext);

  return (
    <div>
      <h4 className="text-xl font-bold mb-2">
        {resources?.company_brochure_title}
      </h4>
      <hr className="border border-black mb-5" />
      <p className="text-base text-justify mb-2 md:mb-5">
        {resources?.company_brochure_description}
      </p>

      <Link
        to={`https://backend.cdzlogistics.com/pdf/brochurepdf/${resources?.company_brochure_pdf}`}
        rel="noreferrer noopener"
        target="_blank"
        className="text-[#DA2128]"
      >
        CDZ Global Logistics {resources?.company_brochure_title} PDF
      </Link>
    </div>
  );
};

export default CompanyBrochure;
