import React from "react";

export default function CompareModal({ bike1, bike2, close }) {
  if (!bike1 || !bike2) return null;

  const calcEMI = (price, rate, months) => {
    const r = rate / 12 / 100;
    return ((price * r * Math.pow(1 + r, months)) / (Math.pow(1 + r, months) - 1)).toFixed(0);
  };

  return (
    <div className="modal">
      <button onClick={close}>Close</button>
      <div className="compare">
        <div className="bike">
          <h3>{bike1.name}</h3>
          <p>Price: ₹{bike1.price}</p>
          <p>EMI: ₹{calcEMI(bike1.price, bike1.interest_rate, bike1.tenure)}</p>
          <p>Tenure: {bike1.tenure} months</p>
        </div>
        <div className="bike">
          <h3>{bike2.name}</h3>
          <p>Price: ₹{bike2.price}</p>
          <p>EMI: ₹{calcEMI(bike2.price, bike2.interest_rate, bike2.tenure)}</p>
          <p>Tenure: {bike2.tenure} months</p>
        </div>
      </div>
    </div>
  );
}
