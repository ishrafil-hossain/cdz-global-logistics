import React, { useEffect, useState } from "react";
import CommonBanner from "../../Shared/CommonBanner/CommonBanner";
import { Helmet } from "react-helmet-async";
import Blog from "../Blog/Blog";
import ThreeDotSpinner from "../../Shared/ThreeDotSpinner/ThreeDotSpinner";
import { api } from "../../../axiosConfig/axiosConfig";
import UseFetchData from "../../Shared/UseFetchData/UseFetchData";

const name = {
  title: "Blogs",
  banner: "blog_banner.jpg",
};

const Blogs = () => {
  const { data: blogs, loading, error } = UseFetchData("/blogs");
 
  if (loading) {
    return (
      <div className="w-full h-40 md:h-72 flex justify-center items-center">
        <ThreeDotSpinner />
      </div>
    );
  }

  if (error) {
    console.log(error)
    return <div className="text-center my-5 text-red-700">Something went wrong</div>;
  }

  return (
    <div>
      <Helmet>
        <title>Blogs | CDZ Logistics</title>
        <meta name="description" content="Blogs description" />
        <link rel="canonical" href="https://cdzlogistics.com/blogs" />
      </Helmet>
      <CommonBanner
        name={name ? name : ""}
        path="service_banner"
      ></CommonBanner>
      <div className="container mx-auto">
        <div className="grid grid-cols-1 md:grid-cols-3 gap-10 mx-5 md:mx-20 my-5 md:my-10">
          {blogs.map((blog, index) => (
            <Blog key={index} blog={blog}></Blog>
          ))}
        </div>
      </div>
    </div>
  );
};

export default Blogs;
