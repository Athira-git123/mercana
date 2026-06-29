<?php
require_once(__DIR__ . '/../config/db.php');

$plant_id = isset($_GET['plant_id']) ? intval($_GET['plant_id']) : 0;
if ($plant_id <= 0) die("Invalid Plant ID");

$indian_states = [
    'Andhra Pradesh', 'Arunachal Pradesh', 'Assam', 'Bihar', 'Chhattisgarh',
    'Goa', 'Gujarat', 'Haryana', 'Himachal Pradesh', 'Jharkhand',
    'Karnataka', 'Kerala', 'Madhya Pradesh', 'Maharashtra', 'Manipur',
    'Meghalaya', 'Mizoram', 'Nagaland', 'Odisha', 'Punjab',
    'Rajasthan', 'Sikkim', 'Tamil Nadu', 'Telangana', 'Tripura',
    'Uttar Pradesh', 'Uttarakhand', 'West Bengal',
    'Andaman and Nicobar Islands', 'Chandigarh', 'Dadra and Nagar Haveli',
    'Daman and Diu', 'Delhi', 'Jammu and Kashmir', 'Ladakh',
    'Lakshadweep', 'Puducherry'
];

$stmt = $con->prepare("SELECT * FROM plants WHERE id = ?");
$stmt->bind_param("i", $plant_id);
$stmt->execute();
$plant = $stmt->get_result()->fetch_assoc();
if (!$plant) die("Plant not found.");
$plant['location'] = $plant['city'] . ', ' . $plant['state'];

// Dealers
// $stmt2 = $con->prepare("SELECT dealer_name, location, contact_number, status FROM dealers_db WHERE plant_id = ? ORDER BY dealer_name ASC");
// $stmt2 = $con->prepare("SELECT dealer_name, location, contact_number, status FROM dealers_db ORDER BY dealer_name ASC");

// $stmt2->bind_param("i", $plant_id);
// $stmt2->execute();
// $dealers = $stmt2->get_result()->fetch_all(MYSQLI_ASSOC);
// $assigned_dealers_count = count($dealers);
$assigned_dealers_count = 0;


// Stock count (active)
$stock_res = $con->query("SELECT COUNT(*) as cnt FROM stock_db WHERE plant_id = $plant_id AND status='active'");
$stock_items_count = $stock_res ? $stock_res->fetch_assoc()['cnt'] : 0;

// Stock full list
$stock_list_res = $con->query("
    SELECT
        s.stock_id, s.batch_number, s.quantity, s.min_quantity,
        s.manufacturing_date, s.expiry_date, s.status, s.updated_at,
        p.product_name, p.sku_id, p.unit, p.product_id AS product_code
    FROM stock_db s
    LEFT JOIN products_db p ON s.product_id = p.id
    WHERE s.plant_id = $plant_id
    ORDER BY s.updated_at DESC
");
$stock_list = [];
while ($row = $stock_list_res->fetch_assoc()) $stock_list[] = $row;

// Stock summary stats
$stock_stats = $con->query("
    SELECT
        COUNT(*) AS total_items,
        COALESCE(SUM(quantity), 0) AS total_qty,
        SUM(CASE WHEN quantity <= min_quantity THEN 1 ELSE 0 END) AS low_stock,
        SUM(CASE WHEN status='inactive' THEN 1 ELSE 0 END) AS inactive_items
    FROM stock_db WHERE plant_id = $plant_id
")->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<?php require_once(__DIR__ . '/../pages/header.php'); ?>
<body>

<?php
$saved_success = "";
if (isset($_SESSION['saved_success'])) { $saved_success = $_SESSION['saved_success']; unset($_SESSION['saved_success']); }
$error_success = "";
if (isset($_SESSION['error_success'])) { $error_success = $_SESSION['error_success']; unset($_SESSION['error_success']); }
?>

<?php if ($saved_success): ?>
<script>document.addEventListener('DOMContentLoaded',function(){Swal.fire({title:'Success!',text:'<?= addslashes($saved_success) ?>',icon:'success',toast:true,position:'top-end',showConfirmButton:false,timer:3000,timerProgressBar:true});});</script>
<?php endif; ?>
<?php if ($error_success): ?>
<script>document.addEventListener('DOMContentLoaded',function(){Swal.fire({title:'Error!',text:'<?= addslashes($error_success) ?>',icon:'error',toast:true,position:'top-end',showConfirmButton:false,timer:3000,timerProgressBar:true});});</script>
<?php endif; ?>

<style>
    #modal-edit-plant .modal-body { max-height: calc(100vh - 200px); overflow-y: auto; }
    .qty-low  { color: #d63939; font-weight: bold; }
    .qty-ok   { color: #2fb344; font-weight: bold; }
    .qty-zero { color: #aaa; font-style: italic; }
</style>

<!-- PAGE HEADER -->
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Plants</div>
                <h2 class="page-title">
                    <?= htmlspecialchars($plant['plant_name']) ?>
                    <span class="badge bg-<?= $plant['status'] == 'active' ? 'green-lt' : 'red-lt' ?> ms-2">
                        <?= ucfirst($plant['status']) ?>
                    </span>
                </h2>
                <div class="text-secondary mt-1">
                    <i class="ti ti-map-pin me-1"></i><?= htmlspecialchars($plant['location']) ?>
                </div>
            </div>
            <div class="col-auto ms-auto d-print-none">
                <div class="btn-list">
                    <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modal-edit-plant">
                        <i class="ti ti-edit me-1"></i> Edit
                    </a>
                    <a href="#" class="btn btn-danger" onclick="confirmDelete(<?= $plant['id'] ?>); return false;">
                        <i class="ti ti-trash me-1"></i> Delete
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Edit Modal -->
<div class="modal modal-blur fade" id="modal-edit-plant" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <form action="../views/manage_plants.php?source=edit-plant" method="post">
                <input type="hidden" name="plant_id" value="<?= $plant['id'] ?>">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Plant</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Plant Name</label>
                        <input type="text" class="form-control" name="plant_name" required value="<?= htmlspecialchars($plant['plant_name']) ?>">
                    </div>
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label class="form-label">City</label>
                                <input type="text" class="form-control" name="city" required value="<?= htmlspecialchars($plant['city']) ?>">
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label class="form-label">State</label>
                                <select class="form-select" name="state" required>
                                    <option value="">Select state</option>
                                    <?php foreach ($indian_states as $state): ?>
                                    <option value="<?= $state ?>" <?= $plant['state'] == $state ? 'selected' : '' ?>><?= $state ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <p class="text-muted small mb-3">Plant Administrator</p>
                    <div class="mb-3">
                        <label class="form-label">Admin Name</label>
                        <input type="text" class="form-control" name="admin_name" required value="<?= htmlspecialchars($plant['admin_name']) ?>">
                    </div>
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label class="form-label">Contact Number</label>
                                <input type="text" class="form-control" name="contact_number" required value="<?= htmlspecialchars($plant['admin_contact']) ?>">
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label class="form-label">Email Address</label>
                                <input type="email" class="form-control" name="email" required value="<?= htmlspecialchars($plant['admin_email']) ?>">
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Production Capacity (Units/Month)</label>
                        <input type="number" class="form-control" name="capacity" value="<?= $plant['production_capacity'] ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select class="form-select" name="status" required>
                            <option value="active"   <?= $plant['status'] == 'active'   ? 'selected' : '' ?>>Active</option>
                            <option value="inactive" <?= $plant['status'] == 'inactive' ? 'selected' : '' ?>>Inactive</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <a href="#" class="btn btn-link link-secondary" data-bs-dismiss="modal">Cancel</a>
                    <button type="submit" class="btn btn-primary ms-auto">
                        <i class="ti ti-check me-1"></i> Update Plant
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="page-body">
<div class="container-xl">

    <!-- TOP STATS -->
    <div class="row row-cards mb-3">
        <div class="col-sm-6 col-lg-3">
            <div class="card card-sm">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-auto"><span class="bg-green text-white avatar"><i class="ti ti-trending-up"></i></span></div>
                        <div class="col">
                            <div class="font-weight-medium">₹<?= number_format($plant['total_sales'] / 100000, 2) ?>L</div>
                            <div class="text-secondary">Total Sales</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card card-sm">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-auto"><span class="bg-blue text-white avatar"><i class="ti ti-users"></i></span></div>
                        <div class="col">
                            <div class="font-weight-medium"><?= $assigned_dealers_count ?></div>
                            <div class="text-secondary">Assigned Dealers</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card card-sm">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-auto"><span class="bg-purple text-white avatar"><i class="ti ti-package"></i></span></div>
                        <div class="col">
                            <div class="font-weight-medium"><?= $stock_items_count ?></div>
                            <div class="text-secondary">Stock Items</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card card-sm">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-auto"><span class="bg-orange text-white avatar"><i class="ti ti-user"></i></span></div>
                        <div class="col">
                            <div class="font-weight-medium"><?= htmlspecialchars(explode(' ', $plant['admin_name'])[0]) ?></div>
                            <div class="text-secondary">Admin</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- INFO CARDS -->
    <div class="row row-cards mb-3">
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-header"><h3 class="card-title">Plant Information</h3></div>
                <div class="card-body">
                    <div class="datagrid">
                        <div class="datagrid-item"><div class="datagrid-title">Plant ID</div><div class="datagrid-content"><?= htmlspecialchars($plant['plant_id_code']) ?></div></div>
                        <div class="datagrid-item"><div class="datagrid-title">Plant Name</div><div class="datagrid-content"><?= htmlspecialchars($plant['plant_name']) ?></div></div>
                        <div class="datagrid-item"><div class="datagrid-title">Location</div><div class="datagrid-content"><?= htmlspecialchars($plant['location']) ?></div></div>
                        <div class="datagrid-item">
                            <div class="datagrid-title">Status</div>
                            <div class="datagrid-content"><span class="badge bg-<?= $plant['status'] == 'active' ? 'green' : 'red' ?>"><?= ucfirst($plant['status']) ?></span></div>
                        </div>
                        <div class="datagrid-item"><div class="datagrid-title">Capacity</div><div class="datagrid-content"><?= number_format($plant['production_capacity']) ?> units/month</div></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-header"><h3 class="card-title">Admin Information</h3></div>
                <div class="card-body">
                    <div class="datagrid">
                        <div class="datagrid-item"><div class="datagrid-title">Admin Name</div><div class="datagrid-content"><?= htmlspecialchars($plant['admin_name']) ?></div></div>
                        <div class="datagrid-item"><div class="datagrid-title">Contact</div><div class="datagrid-content"><a href="tel:<?= $plant['admin_contact'] ?>"><?= htmlspecialchars($plant['admin_contact']) ?></a></div></div>
                        <div class="datagrid-item"><div class="datagrid-title">Email</div><div class="datagrid-content"><a href="mailto:<?= $plant['admin_email'] ?>"><?= htmlspecialchars($plant['admin_email']) ?></a></div></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-header"><h3 class="card-title">Login Credentials</h3></div>
                <div class="card-body">
    <div class="datagrid">

        <div class="datagrid-item">
            <div class="datagrid-title">Username</div>
            <div class="datagrid-content d-flex justify-content-between align-items-center">
                <code id="plantUsername"><?= htmlspecialchars($plant['username'] ?? '—') ?></code>

                <button type="button"
                        class="btn btn-sm btn-outline-primary"
                        onclick="copyText('plantUsername')">
                    <i class="ti ti-copy"></i>
                </button>
            </div>
        </div>

        <div class="datagrid-item">
            <div class="datagrid-title">Password</div>
            <div class="datagrid-content d-flex justify-content-between align-items-center">
                <code id="plantPassword"><?= htmlspecialchars($plant['plain_password'] ?? '—') ?></code>

                <button type="button"
                        class="btn btn-sm btn-outline-primary"
                        onclick="copyText('plantPassword')">
                    <i class="ti ti-copy"></i>
                </button>
            </div>
        </div>

        <div class="datagrid-item">
            <div class="datagrid-title">Copy Both</div>
            <div class="datagrid-content">
                <button type="button"
                        class="btn btn-primary btn-sm"
                        onclick="copyCredentials()">
                    <i class="ti ti-copy me-1"></i> Copy Credentials
                </button>
            </div>
        </div>

    </div>
</div>
                <!-- <div class="card-body">
                    <div class="datagrid">
                        <div class="datagrid-item"><div class="datagrid-title">Username</div><div class="datagrid-content"><code><?= htmlspecialchars($plant['username'] ?? '—') ?></code></div></div>
                        <div class="datagrid-item"><div class="datagrid-title">Password</div><div class="datagrid-content"><code><?= htmlspecialchars($plant['plain_password'] ?? '—') ?></code></div></div>
                    </div>
                </div> -->
            </div>
        </div>
    </div>

    
    <!-- ══════════════════════════════════════
         STOCK OVERVIEW
    ══════════════════════════════════════ -->

    <!-- Stock mini stats -->
    
    <!-- Stock table -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="ti ti-package me-2"></i>Stock Overview</h3>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-vcenter table-striped card-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Product</th>
                            <th>SKU</th>
                            <th>Batch No.</th>
                            <th class="text-end">Quantity</th>
                            <th class="text-end">Min Qty</th>
                            <th>Mfg. Date</th>
                            <th>Expiry Date</th>
                            <th>Stock Level</th>
                            <th>Status</th>
                            <th>Last Updated</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (empty($stock_list)): ?>
                        <tr>
                            <td colspan="11" class="text-center text-muted py-4">
                                No stock entries found for this plant. Add rows in <strong>stock_db</strong> to see them here.
                            </td>
                        </tr>
                    <?php else: ?>
                    <?php foreach ($stock_list as $i => $s):
                        $qty     = intval($s['quantity']);
                        $min_qty = intval($s['min_quantity']);

                        if ($qty == 0) {
                            $level_badge = '<span class="badge bg-red text-white">Out of Stock</span>';
                            $qty_class   = 'qty-zero';
                        } elseif ($qty <= $min_qty) {
                            $level_badge = '<span class="badge bg-yellow text-white">Low Stock</span>';
                            $qty_class   = 'qty-low';
                        } else {
                            $level_badge = '<span class="badge bg-green text-white">In Stock</span>';
                            $qty_class   = 'qty-ok';
                        }

                        // Expiry display with warnings
                        $expiry_display = '—';
                        if ($s['expiry_date']) {
                            $expiry_ts  = strtotime($s['expiry_date']);
                            $days_left  = ($expiry_ts - time()) / 86400;
                            $expiry_fmt = date('d M Y', $expiry_ts);
                            if ($days_left < 0) {
                                $expiry_display = '<span class="text-danger fw-bold">' . $expiry_fmt . '<br><small>(Expired)</small></span>';
                            } elseif ($days_left <= 30) {
                                $expiry_display = '<span class="text-warning fw-bold">' . $expiry_fmt . '<br><small>(Expires in ' . ceil($days_left) . ' days)</small></span>';
                            } else {
                                $expiry_display = $expiry_fmt;
                            }
                        }
                    ?>
                    <tr>
                        <td class="text-muted"><?= $i + 1 ?></td>
                        <td>
                            <strong><?= htmlspecialchars($s['product_name'] ?? '—') ?></strong>
                            <?php if ($s['product_code']): ?>
                            <div class="text-muted small"><?= htmlspecialchars($s['product_code']) ?></div>
                            <?php endif; ?>
                        </td>
                        <td><code><?= htmlspecialchars($s['sku_id'] ?? '—') ?></code></td>
                        <td><?= htmlspecialchars($s['batch_number'] ?? '—') ?></td>
                        <td class="text-end <?= $qty_class ?>">
                            <?= number_format($qty) ?>
                            <small class="text-muted fw-normal"><?= htmlspecialchars($s['unit'] ?? '') ?></small>
                        </td>
                        <td class="text-end text-muted"><?= number_format($min_qty) ?></td>
                        <td><?= $s['manufacturing_date'] ? date('d M Y', strtotime($s['manufacturing_date'])) : '—' ?></td>
                        <td><?= $expiry_display ?></td>
                        <td><?= $level_badge ?></td>
                        <td>
                            <span class="badge <?= $s['status'] == 'active' ? 'bg-green-lt text-green' : 'bg-secondary-lt text-secondary' ?>">
                                <?= ucfirst($s['status']) ?>
                            </span>
                        </td>
                        <td class="text-muted small"><?= date('d M Y', strtotime($s['updated_at'])) ?></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        var nav = document.getElementById("nav7");
        if (nav) nav.classList.add("active");
    });

    function confirmDelete(plantId) {
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = '../views/manage_plants.php?source=delete-plant&plant_id=' + plantId;
            }
        });
    }
</script>

<?php require_once(__DIR__ . '/../pages/footer.php'); ?>
</body>
<script>
function copyText(elementId) {
    let text = document.getElementById(elementId).innerText;

    navigator.clipboard.writeText(text).then(() => {
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'success',
            title: 'Copied',
            showConfirmButton: false,
            timer: 1500
        });
    });
}

function copyCredentials() {
    let username = document.getElementById('plantUsername').innerText;
    let password = document.getElementById('plantPassword').innerText;

    let text = "Username: " + username + "\nPassword: " + password;

    navigator.clipboard.writeText(text).then(() => {
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'success',
            title: 'Credentials Copied',
            showConfirmButton: false,
            timer: 1500
        });
    });
}
</script>
</html>