<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resto Restaurant</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>🍽️ Resto Restaurant</h1>
</header>

<nav>
    <button class="active" onclick="switchTab('orders', this)">Orders</button>
    <button onclick="switchTab('customers', this)">Customers</button>
    <button onclick="switchTab('menu', this)">Menu Items</button>
</nav>

<div class="container">

    <!-- ===== ORDERS TAB ===== -->
    <div id="tab-orders" class="tab-content active">
        <div class="card">
            <h2>Place New Order</h2>
            <div id="msg-order" class="msg"></div>
            <div class="form-row">
                <select id="order-customer"><option value="">-- Select Customer --</option></select>
                <select id="order-item"><option value="">-- Select Menu Item --</option></select>
                <input type="number" id="order-qty" value="1" min="1" placeholder="Qty" style="max-width:80px">
                <button class="btn btn-primary" onclick="submitOrder()">Submit Order</button>
            </div>
        </div>
        <div class="card">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Customer</th>
                        <th>Dish</th>
                        <th>Total</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="orders-table"></tbody>
            </table>
        </div>
    </div>

    <!-- ===== CUSTOMERS TAB ===== -->
    <div id="tab-customers" class="tab-content">
        <div class="card">
            <h2>Add New Customer</h2>
            <div id="msg-customer" class="msg"></div>
            <div class="form-row">
                <input type="text" id="cust-first" placeholder="First Name">
                <input type="text" id="cust-last" placeholder="Last Name">
                <input type="text" id="cust-phone" placeholder="Phone Number">
                <button class="btn btn-primary" onclick="addCustomer()">Add Customer</button>
            </div>
        </div>
        <div class="card">
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Phone</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="customers-table"></tbody>
            </table>
        </div>
    </div>

    <!-- ===== MENU ITEMS TAB ===== -->
    <div id="tab-menu" class="tab-content">
        <div class="card">
            <h2>Add Menu Item</h2>
            <div id="msg-menu" class="msg"></div>
            <div class="form-row">
                <input type="text" id="menu-dish" placeholder="Dish Name">
                <input type="number" id="menu-price" placeholder="Price" step="0.01" min="0">
                <input type="text" id="menu-category" placeholder="Category (e.g. Pasta)">
                <button class="btn btn-primary" onclick="addMenuItem()">Save Item</button>
            </div>
        </div>
        <div class="card">
            <table>
                <thead>
                    <tr>
                        <th>Dish</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="menu-table"></tbody>
            </table>
        </div>
    </div>

</div>

<!-- ===== EDIT CUSTOMER MODAL ===== -->
<div class="modal-overlay" id="modal-customer">
    <div class="modal">
        <button class="modal-close" onclick="closeModal('modal-customer')">✕</button>
        <h3>✏️ Edit Customer</h3>
        <div id="msg-edit-customer" class="msg"></div>
        <input type="hidden" id="edit-cust-id">
        <div class="form-col">
            <input type="text" id="edit-cust-first" placeholder="First Name">
            <input type="text" id="edit-cust-last" placeholder="Last Name">
            <input type="text" id="edit-cust-phone" placeholder="Phone Number">
        </div>
        <div class="modal-actions">
            <button class="btn btn-cancel" onclick="closeModal('modal-customer')">Cancel</button>
            <button class="btn btn-warning" onclick="saveEditCustomer()">Save Changes</button>
        </div>
    </div>
</div>

<!-- ===== EDIT MENU ITEM MODAL ===== -->
<div class="modal-overlay" id="modal-menu">
    <div class="modal">
        <button class="modal-close" onclick="closeModal('modal-menu')">✕</button>
        <h3>✏️ Edit Menu Item</h3>
        <div id="msg-edit-menu" class="msg"></div>
        <input type="hidden" id="edit-menu-id">
        <div class="form-col">
            <input type="text" id="edit-menu-dish" placeholder="Dish Name">
            <input type="number" id="edit-menu-price" placeholder="Price" step="0.01" min="0">
            <input type="text" id="edit-menu-category" placeholder="Category">
        </div>
        <div class="modal-actions">
            <button class="btn btn-cancel" onclick="closeModal('modal-menu')">Cancel</button>
            <button class="btn btn-warning" onclick="saveEditMenuItem()">Save Changes</button>
        </div>
    </div>
</div>

<!-- ===== EDIT ORDER MODAL ===== -->
<div class="modal-overlay" id="modal-order">
    <div class="modal">
        <button class="modal-close" onclick="closeModal('modal-order')">✕</button>
        <h3>✏️ Edit Order</h3>
        <div id="msg-edit-order" class="msg"></div>
        <input type="hidden" id="edit-order-id">
        <div class="form-col">
            <select id="edit-order-customer"></select>
            <select id="edit-order-item"></select>
            <input type="number" id="edit-order-qty" placeholder="Quantity" min="1">
        </div>
        <div class="modal-actions">
            <button class="btn btn-cancel" onclick="closeModal('modal-order')">Cancel</button>
            <button class="btn btn-warning" onclick="saveEditOrder()">Save Changes</button>
        </div>
    </div>
</div>

<script src="script.js"></script>
</body>
</html>