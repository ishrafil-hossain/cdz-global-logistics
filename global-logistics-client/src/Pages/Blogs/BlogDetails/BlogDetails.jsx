import React, { useEffect, useState } from "react";
import { Helmet } from "react-helmet-async";
import { useParams } from "react-router-dom";
import ThreeDotSpinner from "../../Shared/ThreeDotSpinner/ThreeDotSpinner";
import axios from "axios";

const BlogDetails = () => {
  const { blogId } = useParams();
  const [blog, setBlog] = useState({})
  const [loading, setLoading] = useState(true);
  
  useEffect(() => {
    const fetchData = async () => {
      try {
        const response = await axios.get(`http://127.0.0.1:8000/api/blogs/${blogId}`);
        setBlog(response?.data?.data);
      } catch (error) {
        // console.log(error)
      }finally {
        setLoading(false);
      }
    };

    fetchData();
  }, []);

  if (loading) {
    // return <div className="text-center">Loading...</div>
    return <div className="w-full h-40 md:h-72 flex justify-center items-center"><ThreeDotSpinner/></div>
  }

console.log(blog, 'blog data')
  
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
          className="w-full h-40 md:h-screen"
          src={`http://127.0.0.1:8000/${blog?.image}`}
          height="auto"
          width="auto"
          title={`${blog?.title} image`}
          alt={`${blog?.title} image`}
        />
      </div>
      <div className="mx-5 md:mx-20 my-5 md:my-10">
        <h1 className="text-center font-bold text-3xl">{blog?.title}</h1>
        
      </div>
    </div>
  );
};

export default BlogDetails;
