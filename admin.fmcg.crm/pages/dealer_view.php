<?php
require_once('header.php');

$dealer_id = isset($_GET['dealer_id']) ? intval($_GET['dealer_id']) : 0;

$saved_success = "";
if (isset($_SESSION['saved_success'])) {
    $saved_success = $_SESSION['saved_success'];
    unset($_SESSION['saved_success']);
}

$error_success = "";
if (isset($_SESSION['error_success'])) {
    $error_success = $_SESSION['error_success'];
    unset($_SESSION['error_success']);
}

// Fetch dealer
$query_dealer = "SELECT * FROM dealers_db WHERE id = '$dealer_id'";
$result_dealer = mysqli_query($con, $query_dealer);
if (!$result_dealer || mysqli_num_rows($result_dealer) == 0) {
    header('Location: ' . $base_url . 'dealers');
    exit;
}
$dealer = mysqli_fetch_assoc($result_dealer);

// Fetch ALL active products
$all_products = mysqli_query($con, "SELECT * FROM products_db WHERE status = 'active' ORDER BY product_name ASC");
if (!$all_products) die('Error: ' . mysqli_error($con));

// Fetch this dealer's agreed product IDs from join table
$agreed_result = mysqli_query($con, "SELECT product_id FROM dealer_agreed_products_db WHERE dealer_id = '$dealer_id' AND status = 'active'");
$agreed_product_ids = [];
while ($row = mysqli_fetch_assoc($agreed_result)) {
    $agreed_product_ids[] = $row['product_id'];
}

// Fetch agreed product names for display
$agreed_products_display = [];
if (!empty($agreed_product_ids)) {
    $ids_str = implode(',', $agreed_product_ids);
    $agreed_names_result = mysqli_query($con, "SELECT product_name FROM products_db WHERE id IN ($ids_str)");
    while ($row = mysqli_fetch_assoc($agreed_names_result)) {
        $agreed_products_display[] = $row['product_name'];
    }
}

// ── REAL ORDER DATA from DB ────────────────────────────────────────────────
// Fetch all orders for this dealer, newest first
$orders_result = mysqli_query($con, "
    SELECT id, order_id, order_date, total_amount, order_status, payment_status
    FROM orders_db
    WHERE dealer_id = '$dealer_id'
    ORDER BY id DESC
");
$dealer_orders      = [];
$total_order_amount = 0;
while ($row = mysqli_fetch_assoc($orders_result)) {
    $dealer_orders[]     = $row;
    $total_order_amount += floatval($row['total_amount']);
}
$total_orders = count($dealer_orders);
// ──────────────────────────────────────────────────────────────────────────
?>

<?php if ($saved_success !== "") { ?>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        Swal.fire({ title: 'Success!', text: '<?= addslashes($saved_success) ?>', icon: 'success',
            toast: true, position: 'top-end', showConfirmButton: false, timer: 3000, timerProgressBar: true });
    });
</script>
<?php } ?>
<?php if ($error_success !== "") { ?>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        Swal.fire({ title: 'Error!', text: '<?= addslashes($error_success) ?>', icon: 'error',
            toast: true, position: 'top-end', showConfirmButton: false, timer: 3000, timerProgressBar: true });
    });
</script>
<?php } ?>

<style>
    #modal-edit-dealer .modal-body { max-height: calc(100vh - 200px); overflow-y: auto; }
    .product-card-check { display: none; }
    .product-card-label {
        cursor: pointer; border: 2px solid #e6e7e9; border-radius: 8px;
        padding: 10px 14px; display: flex; align-items: center; gap: 8px;
        transition: all 0.15s ease; background: #fff; user-select: none;
    }
    .product-card-label:hover { border-color: #206bc4; background: #f0f6ff; }
    .product-card-check:checked + .product-card-label {
        border-color: #206bc4; background: #e8f0fd; color: #206bc4; font-weight: 600;
    }
    .product-card-check:checked + .product-card-label .product-check-icon {
        background: #206bc4; color: #fff; border-color: #206bc4;
    }
    .product-check-icon {
        width: 20px; height: 20px; border-radius: 50%; border: 2px solid #cbd0d8;
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0; font-size: 11px; transition: all 0.15s ease;
    }
</style>

<!-- PAGE HEADER -->
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Dealers</div>
                <h2 class="page-title">
                    <?= htmlspecialchars($dealer['dealer_name']) ?>
                    <span class="badge bg-<?= $dealer['status'] == 'active' ? 'green-lt' : 'red-lt' ?> ms-2">
                        <?= ucfirst($dealer['status']) ?>
                    </span>
                </h2>
            </div>
            <div class="col-auto ms-auto d-print-none">
                <div class="btn-list">
                    <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modal-edit-dealer">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-2">
                            <path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"></path>
                            <path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"></path>
                            <path d="M16 5l3 3"></path>
                        </svg>Edit
                    </a>
                    <a href="#" class="btn btn-danger" onclick="confirmDelete(<?= $dealer['id'] ?>); return false;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-2">
                            <path d="M4 7l16 0"></path><path d="M10 11l0 6"></path><path d="M14 11l0 6"></path>
                            <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12"></path>
                            <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3"></path>
                        </svg>Delete
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Edit Dealer Modal -->
<div class="modal modal-blur fade" id="modal-edit-dealer" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <form action="<?= $base_url ?>views/manage_dealers.php?source=update-dealer" method="post">
                <input type="hidden" name="dealer_id" value="<?= $dealer['id'] ?>">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Dealer</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">

                    <div class="mb-3">
                        <label class="form-label">Dealer/Company Name</label>
                        <input type="text" class="form-control" name="dealer_name" required
                            value="<?= htmlspecialchars($dealer['dealer_name']) ?>">
                    </div>

                    <div class="row">
                        <div class="col-lg-6">
                            <div class="mb-3">
    <label class="form-label text-muted small">Username</label>
    <div class="d-flex align-items-center gap-2">
        <span id="dealer_username"><?= htmlspecialchars($dealer['username']) ?></span>

        <button type="button"
                class="btn btn-sm btn-outline-primary"
                onclick="copyUsername()">
            <i class="ti ti-copy"></i>
        </button>
    </div>
</div>
                            
                        </div>
                        <div class="mb-3">
    <label class="form-label text-muted small">Password</label>

    <div class="d-flex align-items-center gap-2">
        <span id="dealer_password">
            <?= htmlspecialchars($dealer['plain_password']) ?>
        </span>

        <button type="button"
                class="btn btn-sm btn-outline-primary"
                onclick="copyPassword()">
            <i class="ti ti-copy"></i>
        </button>
    </div>
</div>
                        <!-- <div class="col-lg-6">
                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <input type="password" class="form-control" name="password"
                                    placeholder="Leave blank to keep current password">
                                <small class="text-muted">Leave blank to keep current password</small>
                            </div>
                        </div> -->
                    </div>

                    <div class="row">
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label class="form-label">Contact Number</label>
                                <input type="text" class="form-control" name="contact_number" required
                                    value="<?= htmlspecialchars($dealer['contact_number']) ?>">
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label class="form-label">Email Address</label>
                                <input type="email" class="form-control" name="email" required
                                    value="<?= htmlspecialchars($dealer['email']) ?>" autocomplete="off">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label class="form-label">Location</label>
                                <input type="text" class="form-control" name="location" required
                                    value="<?= htmlspecialchars($dealer['location']) ?>">
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label class="form-label">Credit Limit (₹)</label>
                                <input type="number" class="form-control" name="credit_limit" required
                                    value="<?= $dealer['credit_limit'] ?>">
                            </div>
                        </div>
                    </div>

                    <!-- Agreement Products as Cards -->
                    <div class="mb-3">
                        <label class="form-label">Agreement Products</label>
                        <div class="row g-2">
                            <?php
                            mysqli_data_seek($all_products, 0);
                            $idx = 0;
                            foreach ($all_products as $product) {
                                $is_checked = in_array($product['id'], $agreed_product_ids);
                                $input_id   = 'prod_' . $idx++;
                            ?>
                            <div class="col-6 col-md-4">
                                <input type="checkbox"
                                    class="product-card-check"
                                    id="<?= $input_id ?>"
                                    name="products[]"
                                    value="<?= $product['id'] ?>"
                                    <?= $is_checked ? 'checked' : '' ?>>
                                <label class="product-card-label w-100" for="<?= $input_id ?>">
                                    <span class="product-check-icon">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="3"
                                            stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M5 12l5 5l10 -10"></path>
                                        </svg>
                                    </span>
                                    <span class="small"><?= htmlspecialchars($product['product_name']) ?></span>
                                </label>
                            </div>
                            <?php } ?>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Full Address</label>
                        <textarea class="form-control" name="full_address" rows="3"><?= htmlspecialchars($dealer['full_address']) ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select class="form-select" name="status" required>
                            <option value="active"   <?= $dealer['status'] == 'active'   ? 'selected' : '' ?>>Active</option>
                            <option value="inactive" <?= $dealer['status'] == 'inactive' ? 'selected' : '' ?>>Inactive</option>
                        </select>
                    </div>

                </div>
                <div class="modal-footer">
                    <a href="#" class="btn btn-link link-secondary" data-bs-dismiss="modal">Cancel</a>
                    <button type="submit" class="btn btn-primary ms-auto">Update Dealer</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- PAGE BODY -->
<div class="page-body">
    <div class="container-xl">
        <div class="row row-cards">

            <!-- Left Column -->
            <div class="col-lg-4">

                <div class="card mb-3">
                    <div class="card-header"><h3 class="card-title">Dealer Information</h3></div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label text-muted small">Dealer ID</label>
                            <div class="fw-bold"><?= htmlspecialchars($dealer['dealer_id']) ?></div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted small">Company Name</label>
                            <div class="fw-bold"><?= htmlspecialchars($dealer['dealer_name']) ?></div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted small">Username</label>
                            <div><?= htmlspecialchars($dealer['username']) ?></div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted small">Status</label>
                            <div>
                                <span class="badge bg-<?= $dealer['status'] == 'active' ? 'green-lt' : 'red-lt' ?>">
                                    <?= ucfirst($dealer['status']) ?>
                                </span>
                            </div>
                        </div>
                        <div class="mb-0">
                            <label class="form-label text-muted small">Registration Date</label>
                            <div><?= date('d M Y', strtotime($dealer['created_at'])) ?></div>
                        </div>
                    </div>
                </div>

                <div class="card mb-3">
                    <div class="card-header"><h3 class="card-title">Contact Details</h3></div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label text-muted small"><i class="ti ti-phone me-1"></i>Phone Number</label>
                            <div><a href="tel:<?= $dealer['contact_number'] ?>" class="text-decoration-none"><?= htmlspecialchars($dealer['contact_number']) ?></a></div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted small"><i class="ti ti-mail me-1"></i>Email Address</label>
                            <div><a href="mailto:<?= $dealer['email'] ?>" class="text-decoration-none"><?= htmlspecialchars($dealer['email']) ?></a></div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted small"><i class="ti ti-map-pin me-1"></i>Location</label>
                            <div><?= htmlspecialchars($dealer['location']) ?></div>
                        </div>
                        <div class="mb-0">
                            <label class="form-label text-muted small"><i class="ti ti-building me-1"></i>Full Address</label>
                            <div><?= htmlspecialchars($dealer['full_address']) ?></div>
                        </div>
                    </div>
                </div>

                <div class="card mb-3">
                    <div class="card-header"><h3 class="card-title">Financial Details</h3></div>
                    <div class="card-body">
                        <label class="form-label text-muted small">Credit Limit</label>
                        <div class="fw-bold text-primary fs-3">₹<?= number_format($dealer['credit_limit'], 2) ?></div>
                    </div>
                </div>

                <!-- Agreement Products display -->
                <div class="card">
                    <div class="card-header"><h3 class="card-title">Agreement Products</h3></div>
                    <div class="card-body">
                        <?php if (!empty($agreed_products_display)): ?>
                            <div class="row g-2">
                                <?php foreach ($agreed_products_display as $ap): ?>
                                <div class="col-12">
                                    <div class="d-flex align-items-center gap-2 p-2 rounded"
                                        style="background:#f0f6ff; border: 1px solid #c8daf4;">
                                        <span class="avatar avatar-xs bg-blue text-white">
                                            <i class="ti ti-package"></i>
                                        </span>
                                        <span class="small fw-medium"><?= htmlspecialchars($ap) ?></span>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <div class="text-muted small text-center py-2">No products assigned</div>
                        <?php endif; ?>
                    </div>
                </div>

            </div>

            <!-- Right Column -->
            <div class="col-lg-8">

                <!-- Stats: Total Orders & Total Amount from real DB -->
                <div class="row row-cards mb-3">
                    <div class="col-sm-6">
                        <div class="card card-sm">
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col-auto">
                                        <span class="bg-primary text-white avatar">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round" class="icon">
                                                <path d="M6 19m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" />
                                                <path d="M17 19m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" />
                                                <path d="M17 17h-11v-14h-2" /><path d="M6 5l14 1l-1 7h-13" />
                                            </svg>
                                        </span>
                                    </div>
                                    <div class="col">
                                        <div class="font-weight-medium"><?= $total_orders ?></div>
                                        <div class="text-secondary">Total Orders</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="card card-sm">
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col-auto">
                                        <span class="bg-green text-white avatar">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round" class="icon">
                                                <path d="M16.7 8a3 3 0 0 0 -2.7 -2h-4a3 3 0 0 0 0 6h4a3 3 0 0 1 0 6h-4a3 3 0 0 1 -2.7 -2" />
                                                <path d="M12 3v3m0 12v3" />
                                            </svg>
                                        </span>
                                    </div>
                                    <div class="col">
                                        <div class="font-weight-medium">₹<?= number_format($total_order_amount, 2) ?></div>
                                        <div class="text-secondary">Total Amount</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Order History table from real DB -->
                <div class="card">
                    <div class="card-header"><h3 class="card-title">Order History</h3></div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-vcenter card-table">
                                <thead>
                                    <tr>
                                        <th>Order ID</th><th>Date</th><th>Amount</th>
                                        <th>Order Status</th><th>Payment</th><th class="w-1">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php if (empty($dealer_orders)): ?>
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-4">
                                            No orders found for this dealer.
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($dealer_orders as $order):
                                        $order_badge = match($order['order_status']) {
                                            'Delivered'  => 'bg-green-lt',
                                            'Shipped'    => 'bg-blue-lt',
                                            'Processing' => 'bg-yellow-lt',
                                            'Confirmed'  => 'bg-purple-lt',
                                            'Pending'    => 'bg-yellow-lt',
                                            'Cancelled'  => 'bg-red-lt',
                                            default      => 'bg-secondary-lt'
                                        };
                                        $payment_badge = match($order['payment_status']) {
                                            'Paid'    => 'bg-green-lt',
                                            'Advance' => 'bg-yellow-lt',
                                            'Unpaid'  => 'bg-red-lt',
                                            default   => 'bg-secondary-lt'
                                        };
                                    ?>
                                    <tr>
                                        <td><strong><?= htmlspecialchars($order['order_id']) ?></strong></td>
                                        <td class="text-muted"><?= $order['order_date'] ? date('d M Y', strtotime($order['order_date'])) : '—' ?></td>
                                        <td><strong>₹<?= number_format($order['total_amount'], 2) ?></strong></td>
                                        <td><span class="badge <?= $order_badge ?>"><?= $order['order_status'] ?></span></td>
                                        <td><span class="badge <?= $payment_badge ?>"><?= $order['payment_status'] ?></span></td>
                                        <td>
                                            <!-- Uses numeric DB id, NOT order_id string -->
                                            <a href="<?= $base_url ?>order/view?order_id=<?= $order['id'] ?>"
                                                class="btn btn-sm btn-primary">
                                                <i class="ti ti-eye"></i>
                                            </a>
                                        </td>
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
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        var nav = document.getElementById("nav5");
        if (nav) nav.classList.add("active");
    });

    function confirmDelete(dealerId) {
        Swal.fire({
            title: 'Are you sure?', text: "You won't be able to revert this!", icon: 'warning',
            showCancelButton: true, confirmButtonColor: '#d33', cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!', cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = '<?= $base_url ?>views/manage_dealers.php?source=delete-dealer&dealer_id=' + dealerId;
            }
        });
    }
</script>
<script>
function copyPassword() {
    let password = document.getElementById('dealer_password').innerText.trim();

    navigator.clipboard.writeText(password)
    .then(function() {
        Swal.fire({
            icon: 'success',
            title: 'Copied!',
            text: 'Password copied to clipboard',
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 2000
        });
    })
    .catch(function(err) {
        console.error('Copy failed:', err);

        Swal.fire({
            icon: 'error',
            title: 'Copy Failed',
            text: 'Unable to copy password',
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 2000
        });
    });
}
</script>
<script>
function copyUsername() {
    let username = document.getElementById('dealer_username').innerText;

    navigator.clipboard.writeText(username).then(function() {
        Swal.fire({
            icon: 'success',
            title: 'Copied!',
            text: 'Username copied to clipboard',
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 2000
        });
    });
}
</script>
<?php require_once('footer.php'); ?>