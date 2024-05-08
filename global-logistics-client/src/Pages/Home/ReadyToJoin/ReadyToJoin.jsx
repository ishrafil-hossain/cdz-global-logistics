import airPlane from '../../../assets/images/air-plane.png'

const ReadyToJoin = () => {
    return (
        <div className='grid md:grid-cols-5 md:w-[800px]'>
            <div className='md:col-span-2'>
                <img src={airPlane} alt="ready to join image" />
            </div>
            <div className='md:col-span-3 p-5 md:p-10 text-white bg-blue-800'>
                <h2 className="text-sm md:text-xl font-bold">Ready to join the feature ?</h2>
                <p className="text-xs md:text-md py-3">Are you ready to join the future? Choosing outports
                    will be the pivotal step that shapes our global
                    connectivity, enabling us to navigate uncharted
                    waters, foster international collaborations, and drive
                    economic growth in an increasingly interconnected
                    world.</p>
                <button className="bg-[#D80032] text-white px-6 py-2">GET A QUOTE</button>
            </div>
        </div>
    );
};

export default ReadyToJoin;