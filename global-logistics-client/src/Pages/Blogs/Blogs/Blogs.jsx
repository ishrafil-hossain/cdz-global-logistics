import React, { useEffect, useState } from "react";
import CommonBanner from "../../Shared/CommonBanner/CommonBanner";
import { Helmet } from "react-helmet-async";
import Blog from "../Blog/Blog";
import ThreeDotSpinner from "../../Shared/ThreeDotSpinner/ThreeDotSpinner";
import { api } from "../../../axiosConfig/axiosConfig";

const name = {
  title: "Blogs",
  banner: "blog_banner.jpg",
};

const Blogs = () => {
  const [blogs, setBlogs] = useState([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState(null);

  useEffect(() => {
    const fetchData = async () => {
      try {
        const response = await api.get("/blogs");
        setBlogs(response?.data?.data);
      } catch (error) {
        setError(error);
      } finally {
        setLoading(false);
      }
    };

    fetchData();
  }, []);
  // console.log(blogs, "blogs");

  if (loading) {
    // return <div className="text-center">Loading...</div>
    return (
      <div className="w-full h-40 md:h-72 flex justify-center items-center">
        <ThreeDotSpinner />
      </div>
    );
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
