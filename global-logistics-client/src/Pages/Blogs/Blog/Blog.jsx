import React from "react";
import { Link } from "react-router-dom";

const Blog = ({ blog }) => {
  const { id, title, image, created_at } = blog;
  
  const formatDate = (dateString) => {
    const options = { month: "long", day: "numeric", year: "numeric" };
    return new Date(dateString).toLocaleDateString("en-US", options);
  };

  
  return (
    <Link to={`/blog/${id}`}>
      <div className="max-w-sm rounded overflow-hidden shadow-lg">
        <img
          className="w-full h-48"
          src={`http://127.0.0.1:8000/${image}`}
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
