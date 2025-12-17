document.addEventListener("DOMContentLoaded", () => {
  loadInventory();

  const form = document.getElementById("inventory-form");
  form.addEventListener("submit", async (e) => {
    e.preventDefault();

    const name = document.getElementById("ingredient-name").value.trim();
    const quantity = document.getElementById("ingredient-quantity").value.trim();
    const category = document.getElementById("ingredient-category").value;

    if (!name || !quantity || !category) {
      alert("Please fill all fields.");
      return;
    }

    const response = await fetch("inventory_api.php?action=add", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({ name, quantity, category }),
    });

    const result = await response.json();
    alert(result.message);
    if (result.success) {
      form.reset();
      loadInventory();
    }
  });
});

async function loadInventory() {
  const tbody = document.getElementById("inventory-body");
  tbody.innerHTML = "<tr><td colspan='5'>Loading...</td></tr>";

  const response = await fetch("inventory_api.php?action=fetch");
  const items = await response.json();

  if (!items || items.length === 0) {
    tbody.innerHTML = "<tr><td colspan='5'>No items found.</td></tr>";
    return;
  }

  tbody.innerHTML = "";
  items.forEach((item) => {
    const tr = document.createElement("tr");
    tr.innerHTML = `
      <td>${item.name}</td>
      <td>${item.quantity}</td>
      <td>${item.category}</td>
      <td>${item.status}</td>
      <td><button onclick="deleteItem(${item.id})">Delete</button></td>
    `;
    tbody.appendChild(tr);
  });
}

async function deleteItem(id) {
  if (!confirm("Delete this item?")) return;

  const response = await fetch(`inventory_api.php?action=delete&id=${id}`);
  const result = await response.json();

  if (result.success) {
    alert("Item deleted.");
    loadInventory();
  }
}
