import React, { useEffect, useState } from "react";
import { Helmet } from "react-helmet-async";
import { useParams } from "react-router-dom";
import ThreeDotSpinner from "../../Shared/ThreeDotSpinner/ThreeDotSpinner";
import { api } from "../../../axiosConfig/axiosConfig";

const BlogDetails = () => {
  const { blogId } = useParams();
  const [blog, setBlog] = useState({});
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState(null);

  useEffect(() => {
    const fetchData = async () => {
      try {
        const response = await api.get(`/blogs/${blogId}`);
        setBlog(response?.data?.data);
      } catch (error) {
        setError(error);
      } finally {
        setLoading(false);
      }
    };

    fetchData();
  }, []);

  if (loading) {
    return (
      <div className="w-full h-40 md:h-72 flex justify-center items-center">
        <ThreeDotSpinner />
      </div>
    );
  }

  if (error) {
    return (
      <div className="text-center my-5 text-red-700">{error?.message}</div>
    );
  }

  return (
    <div>
      <Helmet>
        <title>{blog?.title} | CDZ Logistics</title>
        <meta name="description" content="Blogs description" />
        <link rel="canonical" href="https://cdzlogistics.com/blogs" />
      </Helmet>
      <div className="relative">
        {/* <div className="w-full h-40 md:h-72 bg-black/30 absolute"></div> */}
        <img
          className="w-full h-40 md:h-72 object-cover"
          src={`https://backend.cdzlogistics.com/${blog?.image}`}
          height="auto"
          width="auto"
          title={`${blog?.title} image`}
          alt={`${blog?.title} image`}
        />
      </div>
      <div className="container mx-auto">
        <div className="mx-5 md:mx-20 my-5 md:my-10">
          <h1 className="text-center font-bold text-lg md:text-3xl">
            {blog?.title}
          </h1>
          <p className="text-sm md:text-base mt-5">{blog?.description}</p>
          {blog?.sections?.map((section, index) => (
            <div className="my-5" key={index}>
              <h2 className="text-md md:text-xl font-semibold">
                {section?.description_title}
              </h2>
              {section?.description_image && (
                <img
                  className="w-full h-96 my-3"
                  src={`https://backend.cdzlogistics.com/${section?.description_image}`}
                  alt=""
                />
              )}
              <p className="text-sm md:text-base mt-5">
                {section?.content_description}
              </p>
            </div>
          ))}
        </div>
      </div>
    </div>
  );
};

export default BlogDetails;
