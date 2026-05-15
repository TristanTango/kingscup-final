<?php
require_once __DIR__ . '/../includes/functions.php';
session_boot();

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: " . APP_URL . "/customer/login.php");
    exit();
}

$API = 'http://127.0.0.1:8000/api';

$ch = curl_init("$API/products");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Accept: application/json']);
$response = curl_exec($ch);
curl_close($ch);
$products = json_decode($response, true) ?? [];

$by_cat   = [];
foreach ($products as $p) {
    $by_cat[$p['category'] ?? 'Other'][] = $p;
}

$total     = count($products);
$available = count(array_filter($products, fn($p) => $p['status'] !== 'Out of Stock'));
$unavail   = count(array_filter($products, fn($p) => $p['status'] === 'Out of Stock'));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu Management – King's Cup</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --sidebar-bg: #3B1F0F; --sidebar-w: 220px;
            --accent: #C8A96E; --accent-dark: #a8843e; --accent-light: #F0E0C0;
            --body-bg: #F0EDE8; --surface: #FFFFFF;
            --text-dark: #2A1A0A; --text-mid: #6B5744; --text-light: #A89282;
            --border: #E2D9CF; --red: #E74C3C;
            --radius: 12px; --shadow: 0 2px 12px rgba(60,30,10,.08);
        }
        body { font-family: 'DM Sans', sans-serif; background: var(--body-bg); color: var(--text-dark); min-height: 100vh; display: flex; }
        .sidebar { width:var(--sidebar-w); background:var(--sidebar-bg); min-height:100vh; display:flex; flex-direction:column; position:fixed; top:0; left:0; bottom:0; z-index:100; }
        .sidebar-brand { display:flex; align-items:center; gap:10px; padding:22px 20px 20px; border-bottom:1px solid rgba(255,255,255,.1); }
        .sidebar-logo { width:42px; height:42px; background:var(--accent); border-radius:50%; display:flex; align-items:center; justify-content:center; font-family:'Playfair Display',serif; font-size:18px; color:var(--sidebar-bg); font-weight:700; flex-shrink:0; }
        .sidebar-brand-text strong { display:block; color:#fff; font-size:14px; font-weight:600; }
        .sidebar-brand-text span { font-size:11px; color:var(--accent-light); opacity:.75; }
        .sidebar-nav { padding:20px 12px; flex:1; }
        .nav-item { display:flex; align-items:center; gap:10px; padding:11px 14px; border-radius:8px; color:rgba(255,255,255,.65); font-size:13.5px; font-weight:500; text-decoration:none; margin-bottom:2px; transition:background .18s,color .18s; }
        .nav-item:hover { background:rgba(255,255,255,.08); color:#fff; }
        .nav-item.active { background:var(--accent); color:var(--sidebar-bg); font-weight:600; }
        .sidebar-footer { padding:16px 12px; border-top:1px solid rgba(255,255,255,.1); }
        .main { margin-left:var(--sidebar-w); flex:1; display:flex; flex-direction:column; }
        .topbar { background:var(--body-bg); padding:18px 28px; display:flex; align-items:center; justify-content:space-between; position:sticky; top:0; z-index:50; border-bottom:1px solid var(--border); }
        .topbar-title { font-family:'Playfair Display',serif; font-size:22px; }
        .topbar-right { display:flex; align-items:center; gap:12px; }
        .date-pill { background:var(--surface); border:1px solid var(--border); border-radius:8px; padding:7px 14px; font-size:13px; color:var(--text-mid); display:flex; align-items:center; gap:6px; }
        .btn-add { display:flex; align-items:center; gap:6px; padding:8px 16px; background:var(--accent); border:none; border-radius:8px; font-size:13px; font-weight:600; font-family:'DM Sans',sans-serif; color:var(--sidebar-bg); cursor:pointer; transition:background .15s; }
        .btn-add:hover { background:var(--accent-dark); }
        .content { padding:28px; flex:1; }
        .stat-row { display:grid; grid-template-columns:repeat(3,1fr); gap:16px; margin-bottom:24px; }
        .stat-card { background:var(--surface); border-radius:var(--radius); padding:18px 20px; box-shadow:var(--shadow); }
        .stat-label { font-size:11px; font-weight:600; text-transform:uppercase; letter-spacing:.5px; color:var(--text-light); margin-bottom:8px; }
        .stat-value { font-size:26px; font-weight:700; color:var(--text-dark); }
        .stat-value.green { color:#17864B; }
        .stat-value.red   { color:var(--red); }
        .section-title { font-family:'Playfair Display',serif; font-size:16px; color:var(--text-dark); margin-bottom:14px; display:flex; align-items:center; gap:10px; }
        .section-title::after { content:''; flex:1; height:1px; background:var(--border); }
        .products-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(200px,1fr)); gap:16px; margin-bottom:28px; }
        .product-card { background:var(--surface); border-radius:var(--radius); box-shadow:var(--shadow); overflow:hidden; }
        .product-card img { width:100%; height:130px; object-fit:cover; display:block; }
        .product-card-body { padding:14px; }
        .product-name { font-size:14px; font-weight:600; margin-bottom:3px; }
        .product-price { font-size:13px; color:var(--text-mid); font-weight:600; margin-bottom:12px; }

        /* AVAILABILITY TOGGLE */
        .toggle-wrap { display:flex; align-items:center; justify-content:space-between; margin-bottom:12px; }
        .toggle-label { font-size:12px; font-weight:600; color:var(--text-mid); }
        .toggle { position:relative; width:46px; height:24px; }
        .toggle input { opacity:0; width:0; height:0; }
        .toggle-slider { position:absolute; inset:0; background:#ddd; border-radius:24px; cursor:pointer; transition:.3s; }
        .toggle-slider:before { content:''; position:absolute; width:18px; height:18px; left:3px; bottom:3px; background:#fff; border-radius:50%; transition:.3s; }
        .toggle input:checked + .toggle-slider { background:#17864B; }
        .toggle input:checked + .toggle-slider:before { transform:translateX(22px); }

        .avail-badge { display:inline-block; padding:2px 10px; border-radius:20px; font-size:11px; font-weight:600; margin-bottom:10px; }
        .avail-badge.avail   { background:#D4F5E3; color:#17864B; }
        .avail-badge.unavail { background:#FEE2E2; color:#991B1B; }

        .btn-delete { width:100%; padding:6px; background:transparent; border:1px solid #fcc; border-radius:8px; font-size:12px; font-weight:600; font-family:'DM Sans',sans-serif; color:var(--red); cursor:pointer; margin-top:5px; transition:background .15s; }
        .btn-delete:hover { background:#fff5f5; }
        .empty-msg { text-align:center; padding:60px 20px; color:var(--text-light); font-size:14px; }
        .modal-overlay { display:none; position:fixed; inset:0; background:rgba(30,10,0,.5); z-index:300; align-items:center; justify-content:center; padding:20px; }
        .modal-overlay.open { display:flex; }
        .modal { background:var(--surface); border-radius:16px; width:100%; max-width:420px; overflow:hidden; box-shadow:0 24px 60px rgba(0,0,0,.25); }
        .modal-head { background:var(--sidebar-bg); padding:20px 24px; }
        .modal-head h3 { font-family:'Playfair Display',serif; font-size:18px; color:#fff; }
        .modal-body { padding:22px 24px; display:flex; flex-direction:column; gap:14px; }
        .field label { display:block; font-size:11.5px; font-weight:700; text-transform:uppercase; letter-spacing:.5px; color:var(--text-light); margin-bottom:6px; }
        .field input, .field select { width:100%; padding:10px 14px; border:1.5px solid var(--border); border-radius:8px; font-size:14px; font-family:'DM Sans',sans-serif; color:var(--text-dark); background:var(--body-bg); outline:none; transition:border-color .15s; }
        .field input:focus, .field select:focus { border-color:var(--accent); background:#fff; }
        .modal-foot { display:flex; gap:10px; padding:0 24px 22px; }
        .btn-mcancel { flex:1; padding:11px; background:var(--body-bg); border:1px solid var(--border); border-radius:8px; font-size:13px; font-weight:600; font-family:'DM Sans',sans-serif; color:var(--text-mid); cursor:pointer; }
        .btn-mconfirm { flex:1; padding:11px; background:var(--accent); border:none; border-radius:8px; font-size:13px; font-weight:700; font-family:'DM Sans',sans-serif; color:var(--sidebar-bg); cursor:pointer; }
        .btn-mconfirm:hover { background:var(--accent-dark); }
        .toast { position:fixed; bottom:24px; right:24px; background:var(--sidebar-bg); color:#fff; padding:12px 20px; border-radius:10px; font-size:13px; font-weight:500; box-shadow:0 4px 20px rgba(0,0,0,.2); transform:translateY(80px); opacity:0; transition:all .3s; z-index:999; }
        .toast.show { transform:translateY(0); opacity:1; }
    </style>
</head>
<body>

<aside class="sidebar">
    <div class="sidebar-brand">
        <div class="sidebar-logo">K</div>
        <div class="sidebar-brand-text">
            <strong>King's Cup</strong>
            <span>Admin Dashboard</span>
        </div>
    </div>
    <nav class="sidebar-nav">
        <a href="dashboard.php" class="nav-item">
            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/></svg>
            Dashboard
        </a>
        <a href="instoreorders.php" class="nav-item">
            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/></svg>
            Instore Orders
        </a>
        <a href="Processedorders.php" class="nav-item">
            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2h11"/></svg>
            Processed Orders
        </a>
        <a href="stocks.php" class="nav-item active">
            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/></svg>
            Stocks
        </a>
    </nav>
    <div class="sidebar-footer">
    <a href="../customer/index.php" class="nav-item" style="color:rgba(255,255,255,.55);">
        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
        Customer Site
    </a>
    <a href="../customer/logout.php" class="nav-item" style="color:rgba(255,255,255,.55);">
        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
        Logout
    </a>
</div>
</aside>

<div class="main">
    <header class="topbar">
        <span class="topbar-title">Menu Management</span>
        <div class="topbar-right">
            <div class="date-pill">
                <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                <?= date('M d, Y') ?>
            </div>
            <button class="btn-add" onclick="document.getElementById('addModal').classList.add('open')">
                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                Add Item
            </button>
        </div>
    </header>

    <div class="content">

        <div class="stat-row">
            <div class="stat-card">
                <div class="stat-label">Total Items</div>
                <div class="stat-value"><?= $total ?></div>
                <div style="font-size:11px;color:var(--text-light);margin-top:4px;">Menu Items</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Available</div>
                <div class="stat-value green"><?= $available ?></div>
                <div style="font-size:11px;color:var(--text-light);margin-top:4px;">Can be ordered</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Not Available</div>
                <div class="stat-value red"><?= $unavail ?></div>
                <div style="font-size:11px;color:var(--text-light);margin-top:4px;">Hidden from menu</div>
            </div>
        </div>

        <?php if (empty($products)): ?>
            <div class="empty-msg">No menu items found.</div>
        <?php else: ?>
            <?php foreach ($by_cat as $cat => $items): ?>
            <div class="section-title"><?= htmlspecialchars($cat) ?></div>
            <div class="products-grid">
                <?php foreach ($items as $p):
                    $isAvail = $p['status'] !== 'Out of Stock';
                ?>
                <div class="product-card" id="pcard-<?= $p['id'] ?>">
                    <img src="<?= htmlspecialchars($p['image'] ?? '') ?>"
                         alt="<?= htmlspecialchars($p['name']) ?>"
                         onerror="this.src='https://images.unsplash.com/photo-1509042239860-f550ce710b93?w=400&q=80'">
                    <div class="product-card-body">
                        <div class="product-name"><?= htmlspecialchars($p['name']) ?></div>
                        <div class="product-price">₱<?= number_format($p['price'], 2) ?></div>

                        <span class="avail-badge <?= $isAvail ? 'avail' : 'unavail' ?>" id="abadge-<?= $p['id'] ?>">
                            <?= $isAvail ? 'Available' : 'Not Available' ?>
                        </span>

                        <div class="toggle-wrap">
                            <span class="toggle-label">Available</span>
                            <label class="toggle">
                                <input type="checkbox"
                                    id="toggle-<?= $p['id'] ?>"
                                    <?= $isAvail ? 'checked' : '' ?>
                                    onchange="toggleAvailability(<?= $p['id'] ?>, this.checked)">
                                <span class="toggle-slider"></span>
                            </label>
                        </div>

                        <button class="btn-delete" onclick="deleteProduct(<?= $p['id'] ?>, '<?= htmlspecialchars(addslashes($p['name'])) ?>')">Delete</button>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>

    </div>
</div>

<!-- ADD ITEM MODAL -->
<div id="addModal" class="modal-overlay">
    <div class="modal">
        <div class="modal-head"><h3>Add Menu Item</h3></div>
        <div class="modal-body">
            <div class="field"><label>Item Name</label><input type="text" id="newName" placeholder="e.g. Matcha Latte"></div>
            <div class="field"><label>Price (₱)</label><input type="number" id="newPrice" placeholder="0.00" step="0.01" min="0"></div>
            <div class="field">
    <label>Category</label>
    <select id="newCategory">
        <?php foreach ($by_cat as $cat => $items): ?>
            <option value="<?= htmlspecialchars($cat) ?>"><?= htmlspecialchars($cat) ?></option>
        <?php endforeach; ?>
    </select>
</div>
            <div class="field">
                <label>Availability</label>
                <select id="newStatus">
                    <option value="In Stock">Available</option>
                    <option value="Out of Stock">Not Available</option>
                </select>
            </div>
        </div>
        <div class="modal-foot">
            <button class="btn-mcancel" onclick="document.getElementById('addModal').classList.remove('open')">Cancel</button>
            <button class="btn-mconfirm" onclick="addProduct()">Add Item</button>
        </div>
    </div>
</div>

<div class="toast" id="toast"></div>

<script>
const API = '../ajax/proxy.php?endpoint=';

async function toggleAvailability(id, isAvailable) {
    const status = isAvailable ? 'In Stock' : 'Out of Stock';
    const is_available = isAvailable ? 1 : 0;
    const badge = document.getElementById('abadge-' + id);

    const res = await fetch(`${API}products/${id}`, {
        method: 'PUT',
        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
        body: JSON.stringify({ status, is_available })
    });
    const data = await res.json();

    if (data.id) {
        badge.textContent = isAvailable ? 'Available' : 'Not Available';
        badge.className = 'avail-badge ' + (isAvailable ? 'avail' : 'unavail');
        showToast(isAvailable ? 'Item set to Available!' : 'Item set to Not Available!');
    } else {
        showToast('Update failed.');
    }
}

async function deleteProduct(id, name) {
    if (!confirm(`Delete "${name}"? This cannot be undone.`)) return;
    const res = await fetch(`${API}products/${id}`, {
        method:  'DELETE',
        headers: { 'Accept': 'application/json' }
    });
    const data = await res.json();
    if (data.message) {
        document.getElementById('pcard-' + id)?.remove();
        showToast(`"${name}" deleted.`);
    }
}

async function addProduct() {
    const name     = document.getElementById('newName').value.trim();
    const price    = parseFloat(document.getElementById('newPrice').value);
    const category = document.getElementById('newCategory').value.trim() || 'Other';
    const status   = document.getElementById('newStatus').value;

    if (!name || !price) { showToast('Name and price are required.'); return; }

    const catMap = {
    <?php foreach ($by_cat as $cat => $items): 
        $catRow = db_fetch('SELECT id FROM categories WHERE name = ?', [$cat]);
    ?>
    '<?= htmlspecialchars($cat) ?>': <?= $catRow['id'] ?? 'null' ?>,
    <?php endforeach; ?>
};
    const category_id = catMap[category] || null;

    const res = await fetch(`${API}products`, {
        method:  'POST',
        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
        body:    JSON.stringify({ name, price, category, category_id, status, is_available: 1, stock: 50 })
    });
    const data = await res.json();
    if (data.id) {
        showToast(`"${name}" added! Refreshing...`);
        document.getElementById('addModal').classList.remove('open');
        setTimeout(() => location.reload(), 1000);
    } else {
        showToast('Failed to add item.');
    }
}

function showToast(msg) {
    const t = document.getElementById('toast');
    t.textContent = msg;
    t.classList.add('show');
    setTimeout(() => t.classList.remove('show'), 2800);
}

</script>
</body>
</html>