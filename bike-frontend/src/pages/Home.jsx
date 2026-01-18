// import { useEffect, useState } from "react";
// import { getBikes } from "../services/api";
// import BikeCard from "../components/BikeCard";

// export default function Home() {
//   const [bikes, setBikes] = useState([]);

//   useEffect(() => {
//     getBikes().then(res => setBikes(res.data));
//   }, []);

//   return (
//     <div className="container">
//       {bikes.map(bike => (
//         <BikeCard key={bike.id} bike={bike} />
//       ))}
//     </div>
//   );
// }


const [selectedBikes, setSelectedBikes] = useState([]);
const [showCompare, setShowCompare] = useState(false);

const handleSelect = (bike) => {
    if (selectedBikes.includes(bike)) return;
    if (selectedBikes.length < 2) setSelectedBikes([...selectedBikes, bike]);
};


const [search, setSearch] = useState("");
const [filteredBikes, setFilteredBikes] = useState(bikes);

useEffect(() => {
    const results = bikes.filter(bike =>
        bike.name.toLowerCase().includes(search.toLowerCase())
    );
    setFilteredBikes(results);
}, [search, bikes]);

return (
    <>
        {bikes.map(bike => (
            <BikeCard key={bike.id} bike={bike} onSelect={() => handleSelect(bike)} />
        ))}
        <input
            type="text"
            placeholder="Search bike..."
            value={search}
            onChange={(e) => setSearch(e.target.value)}
        />

        {selectedBikes.length === 2 && (
            <button onClick={() => setShowCompare(true)}>Compare Bikes</button>
        )}

        {showCompare && (
            <CompareModal
                bike1={selectedBikes[0]}
                bike2={selectedBikes[1]}
                close={() => { setShowCompare(false); setSelectedBikes([]); }}
            />
        )}
    </>
);
