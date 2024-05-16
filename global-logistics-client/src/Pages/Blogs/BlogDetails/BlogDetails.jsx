import React from "react";
import { Helmet } from "react-helmet-async";
import { useParams } from "react-router-dom";

const BlogDetails = () => {
  const { blogId } = useParams();
  
  return (
    <div>
      <Helmet>
        <title>Blogs-1 | CDZ Logistics</title>
        <meta name="description" content="Blogs description" />
        <link rel="canonical" href="https://cdzlogistics.com/blogs" />
      </Helmet>
      <div className="relative max-w-full">
        {/* <div className="w-full h-40 md:h-72 bg-black/30 absolute"></div> */}
        <img
          className="w-full h-40 md:h-72"
          src="https://i.ibb.co/YZpr2Ky/our-goal.png"
          height="auto"
          width="auto"
          // title={`${title} image`}
          // alt={`${title} image`}
        />
      </div>
      <div className="mx-5 md:mx-20 my-5 md:my-10">
        <h1 className="text-center font-bold text-3xl">This is details page of blog</h1>
        
      </div>
    </div>
  );
};

export default BlogDetails;
