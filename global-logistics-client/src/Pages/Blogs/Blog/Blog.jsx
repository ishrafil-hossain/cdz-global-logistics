import React, { useContext } from "react";
import { Link } from "react-router-dom";
import { ServiceContext } from "../../../Provider/ServiceProvider";

const Blog = ({ blog }) => {
  const { id, title, image, created_at } = blog;
  const { scrollToTop } = useContext(ServiceContext);

  const formatDate = (dateString) => {
    const options = { month: "long", day: "numeric", year: "numeric" };
    return new Date(dateString).toLocaleDateString("en-US", options);
  };

  // const formatDate = (dateString) => {
  //   const options = { month: "long", day: "numeric", year: "numeric" };
  //   return new Date(dateString).toLocaleDateString("en-US", 'dd-MMM-YYYY');
  // };

  return (
    <Link to={`/blog/${id}`} onClick={scrollToTop}>
      <div className="max-w-sm rounded overflow-hidden shadow-lg">
        <img
          className="w-full h-48"
          src={`https://backend.cdzlogistics.com/${image}`}
          alt={title}
        />
        <div className="px-6 py-4">
          <div className="font-semibold text-md mb-2">{title}</div>
          <p className="text-gray-700 text-base">{formatDate(created_at)}</p>
        </div>
      </div>
    </Link>
  );
};

export default Blog;
