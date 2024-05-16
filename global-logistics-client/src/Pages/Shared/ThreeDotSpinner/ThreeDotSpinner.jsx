import React from "react";
import { ThreeDots } from "react-loader-spinner";

const ThreeDotSpinner = () => {
  return (
    <ThreeDots
      visible={true}
      height="40"
      width="40"
      color="#FF0000"
      radius="9"
      ariaLabel="three-dots-loading"
      wrapperStyle={{}}
      wrapperClass=""
    />
  );
};

export default ThreeDotSpinner;
