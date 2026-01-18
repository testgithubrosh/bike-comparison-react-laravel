export default function BikeCard({ bike }) {
  return (
    <div className="card">
      <h3>{bike.name}</h3>
      <p>Price: ₹{bike.price}</p>
    </div>
  );
}
