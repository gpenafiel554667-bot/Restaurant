// ===== TAB SWITCHING =====
function switchTab(tab, btn) {
    document.querySelectorAll('.tab-content').forEach(t => t.classList.remove('active'));
    document.querySelectorAll('nav button').forEach(b => b.classList.remove('active'));
    document.getElementById('tab-' + tab).classList.add('active');
    btn.classList.add('active');
}

// ===== MODAL =====
function openModal(id)  { document.getElementById(id).classList.add('open'); }
function closeModal(id) { document.getElementById(id).classList.remove('open'); }

// ===== MESSAGE =====
function showMsg(id, text, type) {
    const el = document.getElementById(id);
    el.textContent = text;
    el.className = 'msg ' + type;
    setTimeout(() => el.className = 'msg', 3000);
}

// ========== CUSTOMERS ==========
async function loadCustomers() {
    const res   = await fetch('customers.php?action=list');
    const data  = await res.json();
    const tbody = document.getElementById('customers-table');
    const sel   = document.getElementById('order-customer');
    const selE  = document.getElementById('edit-order-customer');

    tbody.innerHTML = '';
    sel.innerHTML   = '<option value="">-- Select Customer --</option>';
    selE.innerHTML  = '<option value="">-- Select Customer --</option>';

    data.forEach(c => {
        const name = c.first_name + ' ' + c.last_name;
        tbody.innerHTML += `
            <tr>
                <td><strong>${name.toUpperCase()}</strong></td>
                <td>${c.phone_number || '—'}</td>
                <td>
                    <button class="btn-edit-inline" onclick="openEditCustomer(${c.customer_id},'${c.first_name}','${c.last_name}','${c.phone_number || ''}')">Edit</button>
                    <button class="btn-danger-outline" onclick="deleteCustomer(${c.customer_id})">Delete</button>
                </td>
            </tr>`;
        sel.innerHTML  += `<option value="${c.customer_id}">${name.toUpperCase()}</option>`;
        selE.innerHTML += `<option value="${c.customer_id}">${name.toUpperCase()}</option>`;
    });
}

function openEditCustomer(id, first, last, phone) {
    document.getElementById('edit-cust-id').value    = id;
    document.getElementById('edit-cust-first').value = first;
    document.getElementById('edit-cust-last').value  = last;
    document.getElementById('edit-cust-phone').value = phone;
    openModal('modal-customer');
}

async function saveEditCustomer() {
    const id    = document.getElementById('edit-cust-id').value;
    const first = document.getElementById('edit-cust-first').value.trim();
    const last  = document.getElementById('edit-cust-last').value.trim();
    const phone = document.getElementById('edit-cust-phone').value.trim();

    if (!first || !last) { showMsg('msg-edit-customer', 'First and last name required.', 'error'); return; }

    const res  = await fetch('customers.php?action=edit', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({ customer_id: id, first_name: first, last_name: last, phone_number: phone })
    });
    const data = await res.json();

    if (data.success) {
        closeModal('modal-customer');
        loadCustomers();
        loadOrders();
    } else {
        showMsg('msg-edit-customer', data.error || 'Error updating.', 'error');
    }
}

async function addCustomer() {
    const first = document.getElementById('cust-first').value.trim();
    const last  = document.getElementById('cust-last').value.trim();
    const phone = document.getElementById('cust-phone').value.trim();

    if (!first || !last) { showMsg('msg-customer', 'First and last name are required.', 'error'); return; }

    const res  = await fetch('customers.php?action=add', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({ first_name: first, last_name: last, phone_number: phone })
    });
    const data = await res.json();

    if (data.success) {
        showMsg('msg-customer', 'Customer added!', 'success');
        document.getElementById('cust-first').value = '';
        document.getElementById('cust-last').value  = '';
        document.getElementById('cust-phone').value = '';
        loadCustomers();
    } else {
        showMsg('msg-customer', data.error || 'Error.', 'error');
    }
}

async function deleteCustomer(id) {
    if (!confirm('Delete this customer? Their orders will also be deleted.')) return;
    await fetch('customers.php?action=delete&id=' + id, { method: 'DELETE' });
    loadCustomers();
    loadOrders();
}

// ========== MENU ITEMS ==========
async function loadMenuItems() {
    const res   = await fetch('menu_items.php?action=list');
    const data  = await res.json();
    const tbody = document.getElementById('menu-table');
    const sel   = document.getElementById('order-item');
    const selE  = document.getElementById('edit-order-item');

    tbody.innerHTML = '';
    sel.innerHTML   = '<option value="">-- Select Menu Item --</option>';
    selE.innerHTML  = '<option value="">-- Select Menu Item --</option>';

    data.forEach(m => {
        tbody.innerHTML += `
            <tr>
                <td>${m.dish_name}</td>
                <td><span class="badge">${m.category || '—'}</span></td>
                <td class="total-price">₱${parseFloat(m.price).toFixed(2)}</td>
                <td>
                    <button class="btn-edit-inline" onclick="openEditMenuItem(${m.item_id},'${m.dish_name}',${m.price},'${m.category || ''}')">Edit</button>
                    <button class="btn-danger-outline" onclick="deleteMenuItem(${m.item_id})">Delete</button>
                </td>
            </tr>`;
        sel.innerHTML  += `<option value="${m.item_id}">${m.dish_name} (₱${parseFloat(m.price).toFixed(2)})</option>`;
        selE.innerHTML += `<option value="${m.item_id}">${m.dish_name} (₱${parseFloat(m.price).toFixed(2)})</option>`;
    });
}

function openEditMenuItem(id, dish, price, category) {
    document.getElementById('edit-menu-id').value       = id;
    document.getElementById('edit-menu-dish').value     = dish;
    document.getElementById('edit-menu-price').value    = price;
    document.getElementById('edit-menu-category').value = category;
    openModal('modal-menu');
}

async function saveEditMenuItem() {
    const id       = document.getElementById('edit-menu-id').value;
    const dish     = document.getElementById('edit-menu-dish').value.trim();
    const price    = parseFloat(document.getElementById('edit-menu-price').value);
    const category = document.getElementById('edit-menu-category').value.trim();

    if (!dish || isNaN(price) || price <= 0) { showMsg('msg-edit-menu', 'Dish name and valid price required.', 'error'); return; }

    const res  = await fetch('menu_items.php?action=edit', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({ item_id: id, dish_name: dish, price: price, category: category })
    });
    const data = await res.json();

    if (data.success) {
        closeModal('modal-menu');
        loadMenuItems();
        loadOrders();
    } else {
        showMsg('msg-edit-menu', data.error || 'Error updating.', 'error');
    }
}

async function addMenuItem() {
    const dish     = document.getElementById('menu-dish').value.trim();
    const price    = parseFloat(document.getElementById('menu-price').value);
    const category = document.getElementById('menu-category').value.trim();

    if (!dish || isNaN(price) || price <= 0) { showMsg('msg-menu', 'Dish name and valid price are required.', 'error'); return; }

    const res  = await fetch('menu_items.php?action=add', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({ dish_name: dish, price: price, category: category })
    });
    const data = await res.json();

    if (data.success) {
        showMsg('msg-menu', 'Menu item added!', 'success');
        document.getElementById('menu-dish').value     = '';
        document.getElementById('menu-price').value    = '';
        document.getElementById('menu-category').value = '';
        loadMenuItems();
    } else {
        showMsg('msg-menu', data.error || 'Error.', 'error');
    }
}

async function deleteMenuItem(id) {
    if (!confirm('Delete this menu item? Related orders will also be deleted.')) return;
    await fetch('menu_items.php?action=delete&id=' + id, { method: 'DELETE' });
    loadMenuItems();
    loadOrders();
}

// ========== ORDERS ==========
async function loadOrders() {
    const res   = await fetch('orders.php?action=list');
    const data  = await res.json();
    const tbody = document.getElementById('orders-table');
    tbody.innerHTML = '';

    data.forEach(o => {
        const date    = new Date(o.order_date);
        const dateStr = `${date.toLocaleString('en-US',{month:'short'})} ${date.getDate()}, ${date.getHours()}:${String(date.getMinutes()).padStart(2,'0')}`;
        tbody.innerHTML += `
            <tr>
                <td class="order-id">#${o.order_id}</td>
                <td>${o.customer_name}</td>
                <td>${o.dish_name} (x${o.quantity})</td>
                <td class="total-price">₱${parseFloat(o.total).toFixed(2)}</td>
                <td>${dateStr}</td>
                <td>
                    <button class="btn-edit-inline" onclick="openEditOrder(${o.order_id},${o.customer_id},${o.item_id},${o.quantity})">Edit</button>
                    <button class="btn-danger-outline" onclick="deleteOrder(${o.order_id})">✕</button>
                </td>
            </tr>`;
    });
}

function openEditOrder(id, customer_id, item_id, quantity) {
    document.getElementById('edit-order-id').value           = id;
    document.getElementById('edit-order-qty').value          = quantity;
    document.getElementById('edit-order-customer').value     = customer_id;
    document.getElementById('edit-order-item').value         = item_id;
    openModal('modal-order');
}

async function saveEditOrder() {
    const id          = document.getElementById('edit-order-id').value;
    const customer_id = document.getElementById('edit-order-customer').value;
    const item_id     = document.getElementById('edit-order-item').value;
    const quantity    = parseInt(document.getElementById('edit-order-qty').value);

    if (!customer_id || !item_id || quantity < 1) { showMsg('msg-edit-order', 'All fields are required.', 'error'); return; }

    const res  = await fetch('orders.php?action=edit', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({ order_id: id, customer_id, item_id, quantity })
    });
    const data = await res.json();

    if (data.success) {
        closeModal('modal-order');
        loadOrders();
    } else {
        showMsg('msg-edit-order', data.error || 'Error updating.', 'error');
    }
}

async function submitOrder() {
    const customer_id = document.getElementById('order-customer').value;
    const item_id     = document.getElementById('order-item').value;
    const quantity    = parseInt(document.getElementById('order-qty').value);

    if (!customer_id || !item_id || quantity < 1) { showMsg('msg-order', 'Please select a customer, menu item, and quantity.', 'error'); return; }

    const res  = await fetch('orders.php?action=add', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({ customer_id, item_id, quantity })
    });
    const data = await res.json();

    if (data.success) {
        showMsg('msg-order', 'Order placed!', 'success');
        document.getElementById('order-qty').value = 1;
        loadOrders();
    } else {
        showMsg('msg-order', data.error || 'Error placing order.', 'error');
    }
}

async function deleteOrder(id) {
    if (!confirm('Delete this order?')) return;
    await fetch('orders.php?action=delete&id=' + id, { method: 'DELETE' });
    loadOrders();
}

// ===== INIT =====
loadCustomers();
loadMenuItems();
loadOrders();