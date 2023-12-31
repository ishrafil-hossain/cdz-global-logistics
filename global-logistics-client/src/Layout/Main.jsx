import { Outlet } from "react-router-dom";
import Navbar from "../Pages/Shared/Navbar/Navbar";
import Footer from "../Pages/Shared/Footer/Footer";
import TopHeader from "../Pages/Shared/TopHeader/TopHeader";

const Main = () => {
    return (
        <div className="container mx-auto">
            <TopHeader></TopHeader>
            <Navbar></Navbar>
            <Outlet></Outlet>
            <Footer></Footer>
        </div>
    );
};

export default Main;