import React from "react";
import CommonBanner from "../../Shared/CommonBanner/CommonBanner";
import { Helmet } from "react-helmet-async";
import Blog from "../Blog/Blog";

const blogs = [
  {
    id: 1,
    title: "How to Increase Viewers",
    imageUrl: "https://i.ibb.co/YZpr2Ky/our-goal.png",
    date: "26/4/2024",
  },
  {
    id: 2,
    title: "How to Increase Viewers",
    imageUrl: "https://i.ibb.co/YZpr2Ky/our-goal.png",
    date: "26/4/2024",
  },
];

const name = {
  title: "Blogs",
  banner: "blog_banner.jpg",
};

const Blogs = () => {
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
      <div className="grid grid-cols-1 md:grid-cols-3 gap-10 mx-5 md:mx-20 my-5 md:my-10">
        {blogs.map((blog, index) => (
          <Blog key={index} blog={blog}></Blog>
        ))}
      </div>
    </div>
  );
};

export default Blogs;
