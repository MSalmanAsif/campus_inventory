import { useState, useEffect } from 'react';
import EquipmentCard from './components/EquipmentCard.jsx';

// Change if your folder name or port is different
const API_URL = 'http://localhost/webEnggAssignment2/api/inventory.php';

export default function App() {
  const [items, setItems] = useState([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState('');

  const loadInventory = () => {
    setLoading(true);
    setError('');
    fetch(API_URL)
      .then((res) => {
        if (!res.ok) throw new Error('Server returned status ' + res.status);
        return res.json();
      })
      .then((data) => setItems(data.items))
      .catch((err) =>
        setError('Could not load inventory. Make sure Apache and MySQL are running. (' + err.message + ')')
      )
      .finally(() => setLoading(false));
  };

  // runs once when the component loads
  useEffect(() => {
    loadInventory();
  }, []);

  return (
    <div className="container">
      <h1>Campus Equipment Inventory (Live)</h1>
      <button onClick={loadInventory} disabled={loading}>Refresh</button>

      {loading && <p className="info">Loading inventory...</p>}
      {error && <p className="error">{error}</p>}

      <div className="grid">
        {!loading && !error && items.map((it) => (
          <EquipmentCard
            key={it.id}
            name={it.item_name}
            category={it.category}
            quantity={it.quantity}
            condition={it.condition_status}
            dateAdded={it.date_added}
          />
        ))}
      </div>
      {!loading && !error && items.length === 0 && <p className="info">No equipment found.</p>}
    </div>
  );
}
