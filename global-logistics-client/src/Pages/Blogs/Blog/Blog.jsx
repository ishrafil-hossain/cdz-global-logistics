import React from "react";
import { Link } from "react-router-dom";

const Blog = ({ blog }) => {
  const { id, title, imageUrl, date } = blog;
  return (
    <Link to={`/blog/${id}`}>
      <div className="max-w-sm rounded overflow-hidden shadow-lg">
        <img className="w-full" src={imageUrl} alt={title} />
        <div className="px-6 py-4">
          <div className="font-bold text-xl mb-2">{title}</div>
          <p className="text-gray-700 text-base">{date}</p>
        </div>
      </div>
    </Link>
  );
};

export default Blog;
