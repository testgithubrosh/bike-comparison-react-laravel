export default function EmiCalculator({ price, rate, months }) {
  const r = rate / 12 / 100;
  const emi =
    (price * r * Math.pow(1 + r, months)) /
    (Math.pow(1 + r, months) - 1);

  return <p>EMI: ₹{emi.toFixed(0)}</p>;
}
