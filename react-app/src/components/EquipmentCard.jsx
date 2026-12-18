// Reusable component: shows ONE equipment item, data comes in through props.
export default function EquipmentCard({ name, category, quantity, condition, dateAdded }) {
  return (
    <div className="card">
      <h3>{name}</h3>
      <p><strong>Category:</strong> {category}</p>
      <p><strong>Quantity:</strong> {quantity}</p>
      <p><strong>Condition:</strong> {condition}</p>
      <small>Added: {dateAdded}</small>
    </div>
  );
}
