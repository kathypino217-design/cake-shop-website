const menuItems = document.querySelectorAll(".sidebar li");

const sections = document.querySelectorAll(".main-content section");



menuItems.forEach(item => {

  item.addEventListener("click", () => {

    // Highlight active item

    menuItems.forEach(i => i.classList.remove("active"));

    item.classList.add("active");



    // Show selected section

    const target = item.getAttribute("data-section");

    sections.forEach(sec => {

      sec.style.display = sec.id === target ? "block" : "none";

    });



    // Trigger render logic in correct flow

    if (target === "orders") renderOrders();

    if (target === "order-timeline") renderCalendar();

    if (target === "products") renderProducts();

    if (target === "inventory") renderInventory();

    if (target === "customers") renderCustomers();

    if (target === "reports") renderReports();

  });

});



function goTo(sectionId) {

  const menuItem = document.querySelector(`.sidebar li[data-section="${sectionId}"]`);

  if (menuItem) menuItem.click();

}



// Simulated dashboard data

const orders = JSON.parse(localStorage.getItem("orders")) || [];

const products = JSON.parse(localStorage.getItem("cakes")) || [];

const inventory = JSON.parse(localStorage.getItem("ingredients")) || [];



document.getElementById("total-orders").textContent = orders.length;

document.getElementById("sales-today").textContent = calculateSales("today");

document.getElementById("sales-month").textContent = calculateSales("month");

document.getElementById("low-stock-count").textContent = inventory.filter(i => i.quantity < 10).length;



function calculateSales(period) {

  let total = 0;

  orders.forEach(order => {

    if (period === "today" || period === "month") {

      total += order.total || 0;

    }

  });

  return total.toFixed(2);

}



const topCakesList = document.getElementById("top-cakes-list");

topCakesList.innerHTML = "";

products.slice(0, 3).forEach(cake => {

  const li = document.createElement("li");

  li.textContent = `${cake.name} – ${cake.sold || 0} sold`;

  topCakesList.appendChild(li);

});



// ORDERS

function renderOrders() {

  const orders = JSON.parse(localStorage.getItem("orders")) || [];

  const tbody = document.getElementById("orders-body");

  tbody.innerHTML = "";



  orders.forEach((order, index) => {

    const row = document.createElement("tr");



    const statusClass = {

      "Pending": "status-pending",

      "Preparing": "status-preparing",

      "Delivered": "status-delivered"

    }[order.status] || "status-pending";



    row.innerHTML = `

      <td>#${index + 1}</td>

      <td>${order.customer || "Unknown"}</td>

      <td>${order.items.map(i => i.name).join(", ")}</td>

      <td>₱${order.total.toFixed(2)}</td>

      <td><span class="status-badge ${statusClass}">${order.status}</span></td>

      <td>${order.date || "N/A"}</td>

      <td>

        <select onchange="updateOrderStatus(${index}, this.value)">

          <option>Pending</option>

          <option>Preparing</option>

          <option>Delivered</option>

        </select>

      </td>

    `;

    tbody.appendChild(row);

  });

}



function updateOrderStatus(index, newStatus) {

  const orders = JSON.parse(localStorage.getItem("orders")) || [];

  orders[index].status = newStatus;

  localStorage.setItem("orders", JSON.stringify(orders));

  renderOrders();

}



document.getElementById("order-search").addEventListener("input", function () {

  const query = this.value.toLowerCase();

  const rows = document.querySelectorAll("#orders-body tr");

  rows.forEach(row => {

    const customer = row.children[1].textContent.toLowerCase();

    row.style.display = customer.includes(query) ? "" : "none";

  });

});



// ORDER TIMELINE

let currentMonth = new Date().getMonth();

let currentYear = new Date().getFullYear();



function renderCalendar(month = currentMonth, year = currentYear) {

  const grid = document.getElementById("calendar-grid");

  const monthLabel = document.getElementById("calendar-month");

  const orders = JSON.parse(localStorage.getItem("orders")) || [];



  const date = new Date(year, month, 1);

  const daysInMonth = new Date(year, month + 1, 0).getDate();

  const firstDay = date.getDay();



  grid.innerHTML = "";

  monthLabel.textContent = `${date.toLocaleString("default", { month: "long" })} ${year}`;



  for (let i = 0; i < firstDay; i++) {

    grid.innerHTML += `<div></div>`;

  }



  for (let day = 1; day <= daysInMonth; day++) {

    const fullDate = `${year}-${String(month + 1).padStart(2, "0")}-${String(day).padStart(2, "0")}`;

    const dayOrders = orders.filter(o => o.date === fullDate);



    const dayDiv = document.createElement("div");

    dayDiv.className = "calendar-day" + (dayOrders.length ? " busy" : "");

    dayDiv.innerHTML = `

      <strong>${day}</strong>

      ${dayOrders.length ? `<span class="order-count">${dayOrders.length}</span>` : ""}

    `;

    dayDiv.onclick = () => showOrdersForDate(fullDate);

    grid.appendChild(dayDiv);

  }

}



function showOrdersForDate(date) {

  const orders = JSON.parse(localStorage.getItem("orders")) || [];

  const list = document.getElementById("orders-list");

  const label = document.getElementById("selected-date");



  label.textContent = date;

  const filtered = orders.filter(o => o.date === date);



  list.innerHTML = "";

  if (filtered.length === 0) {

    list.innerHTML = "<li>No orders on this day.</li>";

    return;

  }



  filtered.forEach(order => {

    const li = document.createElement("li");

    li.textContent = `${order.customer} – ₱${order.total.toFixed(2)} – ${order.status}`;

    list.appendChild(li);

  });

}



document.getElementById("prev-month").onclick = () => {

  currentMonth--;

  if (currentMonth < 0) {

    currentMonth = 11;

    currentYear--;

  }

  renderCalendar(currentMonth, currentYear);

};



document.getElementById("next-month").onclick = () => {

  currentMonth++;

  if (currentMonth > 11) {

    currentMonth = 0;

    currentYear++;

  }

  renderCalendar(currentMonth, currentYear);

};



document.addEventListener("DOMContentLoaded", () => {

  const timelinePanel = document.getElementById("order-timeline");



  // Force the panel to be visible for testing (optional)

  timelinePanel.style.display = "block";



  // Now render the calendar

  renderCalendar(currentMonth, currentYear);

});



// PRODUCTS

function renderProducts() {

  const products = JSON.parse(localStorage.getItem("cakes")) || [];

  const tbody = document.getElementById("products-body");

  tbody.innerHTML = "";



  products.forEach((cake, index) => {

    const row = document.createElement("tr");

    row.innerHTML = `

      <td>${cake.name}</td>

      <td>₱${cake.price.toFixed(2)}</td>

      <td>${cake.stock}</td>

      <td><button onclick="deleteProduct(${index})">Delete</button></td>

    `;

    tbody.appendChild(row);

  });

}



function deleteProduct(index) {

  const products = JSON.parse(localStorage.getItem("cakes")) || [];

  products.splice(index, 1);

  localStorage.setItem("cakes", JSON.stringify(products));

  renderProducts();

}



document.getElementById("product-form").addEventListener("submit", function (e) {

  e.preventDefault();

  const name = document.getElementById("cake-name").value.trim();

  const price = parseFloat(document.getElementById("cake-price").value);

  const stock = parseInt(document.getElementById("cake-stock").value);



  if (!name || isNaN(price) || isNaN(stock)) return;



  const products = JSON.parse(localStorage.getItem("cakes")) || [];

  products.push({ name, price, stock, sold: 0 });

  localStorage.setItem("cakes", JSON.stringify(products));



  this.reset();

  renderProducts();

});



// INVENTORY

function renderInventory() {

  const inventory = JSON.parse(localStorage.getItem("ingredients")) || [];

  const tbody = document.getElementById("inventory-body");

  tbody.innerHTML = "";



  inventory.forEach((item, index) => {

    const statusClass = item.quantity < 10 ? "status-low" : "status-ok";

    const statusText = item.quantity < 10 ? "Low Stock" : "OK";



    const row = document.createElement("tr");

    row.innerHTML = `

      <td>${item.name}</td>

      <td>${item.quantity}</td>

      <td class="${statusClass}">${statusText}</td>

      <td><button onclick="deleteIngredient(${index})">Delete</button></td>

    `;

    tbody.appendChild(row);

  });

}



function deleteIngredient(index) {

  const confirmDelete = confirm("Are you sure you want to delete this ingredient?");

  if (!confirmDelete) return;



  const inventory = JSON.parse(localStorage.getItem("ingredients")) || [];

  inventory.splice(index, 1);

  localStorage.setItem("ingredients", JSON.stringify(inventory));

  renderInventory();

}



document.getElementById("inventory-form").addEventListener("submit", function (e) {

  e.preventDefault();

  const name = document.getElementById("ingredient-name").value.trim();

  const quantity = parseInt(document.getElementById("ingredient-quantity").value);



  if (!name || isNaN(quantity)) return;



  const inventory = JSON.parse(localStorage.getItem("ingredients")) || [];

  inventory.push({ name, quantity });

  localStorage.setItem("ingredients", JSON.stringify(inventory));



  this.reset();

  renderInventory();

});



// CUSTOMER

function renderCustomers() {

  const customers = JSON.parse(localStorage.getItem("customers")) || [];

  const orders = JSON.parse(localStorage.getItem("orders")) || [];

  const query = document.getElementById("customer-search").value.toLowerCase();

  const tbody = document.getElementById("customer-body");

  tbody.innerHTML = "";



  customers.forEach(cust => {

    if (!cust.name.toLowerCase().includes(query) && !cust.email.toLowerCase().includes(query)) return;



    const today = new Date().toISOString().split("T")[0];

    const todayOrder = orders.find(o =>

      o.customerEmail === cust.email &&

      o.date.startsWith(today)

    );



    const recentMisses = getRecentMisses(cust.email); // You define this logic

    let rowClass = "white";



    if (recentMisses) rowClass = "red";

    else if (cust.warned) rowClass = "yellow";

    else if (todayOrder) rowClass = "green";



    const row = document.createElement("tr");

    row.className = rowClass;



    row.innerHTML = `

      <td>${cust.name}</td>

      <td>${cust.email}</td>

      <td>${cust.phone}</td>

      <td>${recentMisses ? "⚠️ Consecutive Misses" : "✅ Trusted"}</td>

      <td>

        ${todayOrder ? `<button onclick="viewOrder('${todayOrder.id}')">View Order</button>` : ""}

        <button onclick="blockCustomer('${cust.email}')">Block</button>

        <button onclick="markSafe('${cust.email}')">Mark Safe</button>

      </td>

    `;

    tbody.appendChild(row);

  });

}



function viewOrder(orderId) {

  const orders = JSON.parse(localStorage.getItem("orders")) || [];

  const order = orders.find(o => o.id === orderId);

  if (!order) return alert("Order not found.");



  const editable = order.status === "Preparing";



  let html = `

    <h3>🧁 Order Details</h3>

    <p><strong>Item:</strong> ${order.item}</p>

    <p><strong>Status:</strong> ${order.status}</p>

    ${editable ? `<button onclick="editOrder('${order.id}')">Edit Order</button>` : "<p>Order cannot be edited.</p>"}

  `;



  document.getElementById("popup").innerHTML = html;

  document.getElementById("popup").style.display = "block";

}



function editOrder(orderId) {

  const newItem = prompt("Enter new item:");

  if (!newItem) return;



  const orders = JSON.parse(localStorage.getItem("orders")) || [];

  const index = orders.findIndex(o => o.id === orderId);

  if (index === -1) return;



  orders[index].item = newItem;

  orders[index].editedAt = new Date().toISOString();

  localStorage.setItem("orders", JSON.stringify(orders));



  alert("Order updated!");

  document.getElementById("popup").style.display = "none";

  renderCustomers();

}



// REPORT

document.addEventListener("DOMContentLoaded", () => {

  filterReports("today");

});



function filterReports(range) {

  const orders = JSON.parse(localStorage.getItem("orders")) || [];

  const today = new Date();

  let filtered = [];



  orders.forEach(order => {

    const orderDate = new Date(order.date);

    const diffDays = (today - orderDate) / (1000 * 60 * 60 * 24);



    if (

      (range === "today" && orderDate.toDateString() === today.toDateString()) ||

      (range === "week" && diffDays <= 7) ||

      (range === "month" && diffDays <= 30)

    ) {

      filtered.push(order);

    }

  });



  updateReportSummary(filtered);

  renderReportTable(filtered);

}



function updateReportSummary(orders) {

  const totalOrders = orders.length;

  const totalSales = orders.reduce((sum, o) => sum + parseFloat(o.total || 0), 0);



  const productCount = {};

  const customerCount = {};



  orders.forEach(o => {

    productCount[o.item] = (productCount[o.item] || 0) + 1;

    customerCount[o.customerName] = (customerCount[o.customerName] || 0) + 1;

  });



  const topProduct = Object.entries(productCount).sort((a, b) => b[1] - a[1])[0]?.[0] || "—";

  const topCustomer = Object.entries(customerCount).sort((a, b) => b[1] - a[1])[0]?.[0] || "—";



  document.getElementById("total-orders").textContent = totalOrders;

  document.getElementById("total-sales").textContent = totalSales.toFixed(2);

  document.getElementById("top-product").textContent = topProduct;

  document.getElementById("top-customer").textContent = topCustomer;

}



function renderReportTable(orders) {

  const tbody = document.getElementById("report-body");

  tbody.innerHTML = "";



  orders.forEach((o, index) => {

    const row = document.createElement("tr");

    row.innerHTML = `

      <td>#${o.id || index + 1}</td>

      <td>${o.customerName}</td>

      <td>${o.item}</td>

      <td>₱${parseFloat(o.total || 0).toFixed(2)}</td>

      <td>${o.status}</td>

    `;

    tbody.appendChild(row);

  });

}



// SETTING

function loadPreferences() {

  const themeToggle = document.getElementById("theme-toggle");

  const notificationsToggle = document.getElementById("notifications-toggle");



  const savedTheme = localStorage.getItem("theme") || "light";

  const savedNotifications = localStorage.getItem("notifications") === "true";



  if (themeToggle) {

    themeToggle.value = savedTheme;

    document.body.setAttribute("data-theme", savedTheme);

  }



  if (notificationsToggle) {

    notificationsToggle.checked = savedNotifications;

  }

}



function resetPreferences() {

  localStorage.removeItem("theme");

  localStorage.removeItem("notifications");

  loadPreferences();

  alert("Preferences reset to default!");

}



document.addEventListener("DOMContentLoaded", () => {

  loadPreferences();



  const themeToggle = document.getElementById("theme-toggle");

  const notificationsToggle = document.getElementById("notifications-toggle");

  const resetBtn = document.getElementById("reset-btn");



  if (themeToggle) {

    themeToggle.addEventListener("change", () => {

      const selectedTheme = themeToggle.value;

      document.body.setAttribute("data-theme", selectedTheme);

      localStorage.setItem("theme", selectedTheme);

    });

  }



  if (notificationsToggle) {

    notificationsToggle.addEventListener("change", () => {

      localStorage.setItem("notifications", notificationsToggle.checked);

    });

  }



  if (resetBtn) {

    resetBtn.addEventListener("click", resetPreferences);

  }

});


function loadDashboardStats() {
    fetch("dashboard_stats.php")
        .then(res => res.json())
        .then(data => {
            document.getElementById("total-orders").textContent = data.totalOrdersToday;
            document.getElementById("sales-today").textContent = parseFloat(data.salesToday).toFixed(2);
            document.getElementById("sales-month").textContent = parseFloat(data.salesMonth).toFixed(2);
        });
}

// Auto-refresh every 5 seconds
setInterval(loadDashboardStats, 5000);

// Load immediately
loadDashboardStats();





document.querySelectorAll(".sidebar a").forEach(link => {
    link.addEventListener("click", function(e) {
        e.preventDefault();

        // Remove active from sidebar
        document.querySelectorAll(".sidebar a").forEach(a => a.classList.remove("active"));
        this.classList.add("active");

        // Hide all panels
        document.querySelectorAll(".panel").forEach(panel => {
            panel.style.display = "none";
        });

        // Show selected panel
        let panelID = this.getAttribute("data-panel");
        document.getElementById(panelID).style.display = "block";
    });
});

// Show dashboard by default
document.getElementById("dashboard").style.display = "block";







async function filterReports(range){
    try{
        const res = await fetch(`get_reports.php?range=${range}`);
        const data = await res.json();

        document.getElementById('total-orders').textContent = data.totalOrders;
        document.getElementById('total-sales').textContent = parseFloat(data.totalSales).toFixed(2);
        document.getElementById('top-product').textContent = data.topProduct;
        document.getElementById('top-customer').textContent = data.topCustomer;

        const tbody = document.getElementById('report-body');
        tbody.innerHTML = '';

        if(data.orders.length === 0){
            tbody.innerHTML = '<tr><td colspan="7">No reports available for this range.</td></tr>';
            return;
        }

        data.orders.forEach(o=>{
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td>${o.id}</td>
                <td>${o.customer_name}</td>
                <td>${o.items}</td>
                <td>${o.qty}</td>
                <td>₱${parseFloat(o.total).toFixed(2)}</td>
                <td>${o.status}</td>
                <td>${o.created_at}</td>
            `;
            tbody.appendChild(tr);
        });

    }catch(err){
        console.error(err);
        alert('Error loading reports');
    }
}

// Load today's reports on page load
window.addEventListener('DOMContentLoaded',()=>filterReports('today'));


// Show reservation form when a date is selected
const reservationForm = document.getElementById('reservation-form');
const reservationDateInput = document.getElementById('reservation-date');
const reservationSuccess = document.getElementById('reservation-success');

async function showOrders(dateStr) {
  selectedDateLabel.textContent = dateStr;
  reservationDateInput.value = dateStr;
  reservationSuccess.style.display = 'none'; // hide success message

  const res = await fetch(`get_orders_by_date.php?date=${dateStr}`);
  const orders = await res.json();

  ordersList.innerHTML = '';
  if (orders.length === 0) {
    ordersList.innerHTML = '<li>No orders on this date.</li>';
  } else {
    orders.forEach(o => {
      const li = document.createElement('li');
      li.textContent = `#${o.id} - ${o.name} (${o.status})`;
      ordersList.appendChild(li);
    });
  }
}

// Handle reservation form submission
reservationForm.addEventListener('submit', async (e) => {
  e.preventDefault();
  
  const formData = new FormData(reservationForm);
  const res = await fetch('save_reservation.php', {
    method: 'POST',
    body: formData
  });

  const result = await res.json();
  if(result.success){
    reservationSuccess.style.display = 'block';
    renderCalendar(); // refresh calendar to show reserved date
    reservationForm.reset();
  } else {
    alert('Failed to save reservation.');
  }
});




// Load customers from backend
async function fetchCustomers() {
    const res = await fetch("get_customers.php");
    return await res.json();
}

let allCustomers = [];

// Render customer list
function renderCustomers() {
    const tbody = document.getElementById("customer-body");
    const search = document.getElementById("customer-search").value.toLowerCase();

    tbody.innerHTML = "";

    const filtered = allCustomers.filter(c =>
        c.name.toLowerCase().includes(search) ||
        c.email.toLowerCase().includes(search) ||
        c.phone.includes(search)
    );

    if (filtered.length === 0) {
        tbody.innerHTML = "<tr><td colspan='5'>No results found.</td></tr>";
        return;
    }

    filtered.forEach(c => {
        const row = document.createElement("tr");

        row.innerHTML = `
            <td>${c.name}</td>
            <td>${c.email}</td>
            <td>${c.phone}</td>
            <td>${c.status}</td>
            <td>
                <button class="btn-view" onclick="showCustomer('${c.id}')">View</button>
                <button class="btn-delete" onclick="deleteCustomer('${c.id}')">Delete</button>
            </td>
        `;

        tbody.appendChild(row);
    });
}

// Show customer details popup
function showCustomer(id) {
    const c = allCustomers.find(x => x.id == id);
    const popup = document.getElementById("popup");

    popup.innerHTML = `
        <h3>Customer Details</h3>
        <p><strong>Name:</strong> ${c.name}</p>
        <p><strong>Email:</strong> ${c.email}</p>
        <p><strong>Phone:</strong> ${c.phone}</p>
        <button onclick="closePopup()">Close</button>
    `;

    popup.style.display = "block";
}

function closePopup() {
    document.getElementById("popup").style.display = "none";
}

// Delete a customer
function deleteCustomer(id) {
    if (!confirm("Delete this customer?")) return;

    fetch("delete_customer.php?id=" + id)
        .then(r => r.text())
        .then(() => {
            allCustomers = allCustomers.filter(c => c.id != id);
            renderCustomers();
        });
}

// Load customers on page load
fetchCustomers().then(data => {
    allCustomers = data;
    renderCustomers();
});


document.addEventListener("DOMContentLoaded", function () {
    const menuItems = document.querySelectorAll(".sidebar ul li");
    const sections = document.querySelectorAll(".main-content section");

    function showSection(id) {
        sections.forEach(sec => sec.style.display = "none");
        const target = document.getElementById(id);
        if (target) target.style.display = "block";
    }

    // SHOW DASHBOARD ON LOAD
    showSection("dashboard");

    menuItems.forEach(item => {
        item.addEventListener("click", function () {
            menuItems.forEach(i => i.classList.remove("active"));
            this.classList.add("active");

            const sectionId = this.getAttribute("data-section");
            showSection(sectionId);
        });
    });
});


