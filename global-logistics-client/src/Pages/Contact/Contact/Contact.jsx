import GetTouch from "../GetTouch/GetTouch";
import CommonBanner from "../../Shared/CommonBanner/CommonBanner";
import banner from '../../../assets/images/contact-banner.png'
import GoogleMap from "../GoogleMap/GoogleMap";

const contact = { serviceName: "Contact", banner: banner }

const Contact = () => {
    return (
        <div>
            <CommonBanner name={contact}></CommonBanner>
            <div className="px-5 md:px-24 py-10 md:py-16 grid grid-cols-1 md:grid-cols-2 gap-5 md:gap-16 items-center">
                <GetTouch></GetTouch>
                <GoogleMap></GoogleMap>
            </div>
        </div>
    );
};

export default Contact;