<?php
ob_start();
require_once('plant_header.php');

$saved_success = "";
if (isset($_SESSION['saved_success'])) { $saved_success = $_SESSION['saved_success']; unset($_SESSION['saved_success']); }
$error_success = "";
if (isset($_SESSION['error_success'])) { $error_success = $_SESSION['error_success']; unset($_SESSION['error_success']); }

$order_id_param = isset($_GET['order_id']) ? intval($_GET['order_id']) : 0;

// Fetch order with dealer, plant, salesman info
$order_res = mysqli_query($con, "
    SELECT o.*,
           d.dealer_name, d.location AS dealer_location, d.contact_number AS dealer_contact, d.full_address AS dealer_address,
           p.plant_name,
           s.salesman_name
    FROM orders_db o
    LEFT JOIN dealers_db d ON o.dealer_id = d.id
    LEFT JOIN plants p ON o.plant_id = p.id
    LEFT JOIN salesmen_db s ON o.salesman_id = s.id
    WHERE o.id = '$order_id_param'
");

if (!$order_res || mysqli_num_rows($order_res) == 0) {
    header('Location: ' . $base_url . 'plant/order');
    exit;
}
$order = mysqli_fetch_assoc($order_res);

// Fetch order items
$items_res = mysqli_query($con, "
    SELECT oi.*, p.product_name, p.sku_id, p.unit
    FROM order_items_db oi
    LEFT JOIN products_db p ON oi.product_id = p.id
    WHERE oi.order_id = '{$order['id']}'
");
$order_items = [];
while ($row = mysqli_fetch_assoc($items_res)) $order_items[] = $row;

// Status badge color
$status_colors = [
    'Pending'    => 'bg-yellow-lt text-yellow',
    'Confirmed'  => 'bg-blue-lt text-blue',
    'Processing' => 'bg-cyan-lt text-cyan',
    'Shipped'    => 'bg-purple-lt text-purple',
    'Delivered'  => 'bg-green-lt text-green',
    'Cancelled'  => 'bg-red-lt text-red',
];
$status_color = $status_colors[$order['order_status']] ?? 'bg-secondary-lt';

// Build timeline based on current status
$all_statuses = ['Pending', 'Confirmed', 'Processing', 'Shipped', 'Delivered'];
$current_idx  = array_search($order['order_status'], $all_statuses);
?>

<?php if ($saved_success): ?>
<script>document.addEventListener('DOMContentLoaded',function(){ Swal.fire({title:'Success!',text:'<?= $saved_success ?>',icon:'success',toast:true,position:'top-end',showConfirmButton:false,timer:3000,timerProgressBar:true}); });</script>
<?php endif; ?>
<?php if ($error_success): ?>
<script>document.addEventListener('DOMContentLoaded',function(){ Swal.fire({title:'Error!',text:'<?= $error_success ?>',icon:'error',toast:true,position:'top-end',showConfirmButton:false,timer:3000,timerProgressBar:true}); });</script>
<?php endif; ?>

<!-- PAGE HEADER -->
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">
                    <a href="<?= $base_url ?>plant/order" class="text-decoration-none">← Orders</a>
                </div>
                <h2 class="page-title">
                    <?= htmlspecialchars($order['order_id']) ?>
                    <span class="badge <?= $status_color ?> ms-2"><?= $order['order_status'] ?></span>
                </h2>
                <div class="text-muted small">Placed on <?= date('d M Y', strtotime($order['order_date'])) ?></div>
            </div>
            <div class="col-auto ms-auto d-print-none">
                <div class="btn-list">
                    <!-- Print Invoice — opens clean invoice in new tab -->
                    <a href="<?= $base_url ?>invoice?order_id=<?= $order['id'] ?>" target="_blank" class="btn btn-secondary">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-2">
                            <path d="M17 17h2a2 2 0 0 0 2 -2v-4a2 2 0 0 0 -2 -2h-14a2 2 0 0 0 -2 2v4a2 2 0 0 0 2 2h2" />
                            <path d="M17 9v-4a2 2 0 0 0 -2 -2h-6a2 2 0 0 0 -2 2v4" />
                            <path d="M7 13m0 2a2 2 0 0 1 2 -2h6a2 2 0 0 1 2 2v4a2 2 0 0 1 -2 2h-6a2 2 0 0 1 -2 -2z" />
                        </svg>
                        Print Invoice
                    </a>
                    <!-- Update Status -->
                    <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modal-update-status">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-2">
                            <path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"></path>
                            <path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"></path>
                            <path d="M16 5l3 3"></path>
                        </svg>
                        Update Status
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Update Status Modal -->
<div class="modal modal-blur fade" id="modal-update-status" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <form action="<?= $base_url ?>views/manage_plant_order.php?source=update-status" method="post">
                <input type="hidden" name="order_db_id" value="<?= $order['id'] ?>">
                <div class="modal-header">
                    <h5 class="modal-title">Update Order Status</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Order Status</label>
                        <select class="form-select" name="order_status" required>
                            <?php foreach (['Pending','Confirmed','Processing','Shipped','Delivered','Cancelled'] as $s): ?>
                            <option value="<?= $s ?>" <?= $order['order_status'] == $s ? 'selected' : '' ?>><?= $s ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Payment Status</label>
                        <select class="form-select" name="payment_status" required>
                            <?php foreach (['Unpaid','Advance','Paid'] as $s): ?>
                            <option value="<?= $s ?>" <?= $order['payment_status'] == $s ? 'selected' : '' ?>><?= $s ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Notes (Optional)</label>
                        <textarea class="form-control" name="notes" rows="3" placeholder="Add any notes..."><?= htmlspecialchars($order['notes'] ?? '') ?></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <a href="#" class="btn btn-link link-secondary" data-bs-dismiss="modal">Cancel</a>
                    <button type="submit" class="btn btn-primary ms-auto">Update Status</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">

        <!-- Summary Cards -->
        <div class="row row-cards mb-3">
            <div class="col-sm-6 col-lg-3">
                <div class="card card-sm">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-auto"><span class="bg-primary text-white avatar"><i class="ti ti-currency-rupee"></i></span></div>
                            <div class="col">
                                <div class="font-weight-medium">Order Value</div>
                                <div class="h3 mb-0">₹<?= number_format($order['total_amount'], 0) ?></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card card-sm">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-auto"><span class="bg-cyan text-white avatar"><i class="ti ti-package"></i></span></div>
                            <div class="col">
                                <div class="font-weight-medium">Items</div>
                                <div class="h3 mb-0"><?= count($order_items) ?></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card card-sm">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-auto"><span class="bg-green text-white avatar"><i class="ti ti-calendar"></i></span></div>
                            <div class="col">
                                <div class="font-weight-medium">Order Date</div>
                                <div class="h3 mb-0"><?= date('d M Y', strtotime($order['order_date'])) ?></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card card-sm">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-auto"><span class="bg-yellow text-white avatar"><i class="ti ti-wallet"></i></span></div>
                            <div class="col">
                                <div class="font-weight-medium">Payment</div>
                                <div class="h3 mb-0"><?= $order['payment_status'] ?></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Order Progress Bar -->
        <?php if ($order['order_status'] !== 'Cancelled'): ?>
        <div class="card mb-3">
            <div class="card-body">
                <div class="row text-center">
                    <?php foreach ($all_statuses as $idx => $st):
                        $done    = ($current_idx !== false && $idx <= $current_idx);
                        $active  = ($current_idx !== false && $idx == $current_idx);
                    ?>
                    <div class="col">
                        <div class="mb-2">
                            <span class="avatar avatar-sm <?= $done ? 'bg-green text-white' : 'bg-secondary-lt text-secondary' ?>">
                                <?php if ($done): ?>
                                    <i class="ti ti-check"></i>
                                <?php else: ?>
                                    <i class="ti ti-circle"></i>
                                <?php endif; ?>
                            </span>
                        </div>
                        <div class="small fw-bold <?= $active ? 'text-green' : ($done ? 'text-muted' : 'text-secondary') ?>">
                            <?= $st ?>
                        </div>
                    </div>
                    <?php if ($idx < count($all_statuses) - 1): ?>
                    <div class="col-auto d-flex align-items-center pb-4">
                        <div style="height:2px; width:30px; background:<?= ($current_idx !== false && $idx < $current_idx) ? '#2fb344' : '#dee2e6' ?>;"></div>
                    </div>
                    <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <?php else: ?>
        <div class="alert alert-danger mb-3"><i class="ti ti-x me-2"></i>This order has been <strong>Cancelled</strong>.</div>
        <?php endif; ?>

        <!-- Info Row -->
        <div class="row row-cards mb-3">

            <!-- Dealer Info -->
            <div class="col-lg-4">
                <div class="card h-100">
                    <div class="card-header"><h3 class="card-title"><i class="ti ti-user me-2"></i>Dealer Information</h3></div>
                    <div class="card-body">
                        <div class="mb-3">
                            <div class="text-muted small">Dealer Name</div>
                            <div class="fw-bold"><?= htmlspecialchars($order['dealer_name'] ?? '—') ?></div>
                        </div>
                        <div class="mb-3">
                            <div class="text-muted small">Location</div>
                            <div><?= htmlspecialchars($order['dealer_location'] ?? '—') ?></div>
                        </div>
                        <div class="mb-3">
                            <div class="text-muted small">Contact</div>
                            <div><?= htmlspecialchars($order['dealer_contact'] ?? '—') ?></div>
                        </div>
                        <div class="mb-3">
                            <div class="text-muted small">Assigned Plant</div>
                            <div><?= htmlspecialchars($order['plant_name'] ?? '—') ?></div>
                        </div>
                        <div class="mb-0">
                            <div class="text-muted small">Salesman</div>
                            <div><?= htmlspecialchars($order['salesman_name'] ?? '—') ?></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Shipping Info -->
            <div class="col-lg-4">
                <div class="card h-100">
                    <div class="card-header"><h3 class="card-title"><i class="ti ti-truck me-2"></i>Shipping Details</h3></div>
                    <div class="card-body">
                        <div class="mb-3">
                            <div class="text-muted small">Address</div>
                            <div><?= htmlspecialchars($order['shipping_address'] ?? '—') ?></div>
                            <div><?= htmlspecialchars($order['shipping_city'] ?? '') ?></div>
                            <?php if ($order['shipping_pin']): ?>
                            <div>Pin: <?= htmlspecialchars($order['shipping_pin']) ?></div>
                            <?php endif; ?>
                        </div>
                        <div class="mb-3">
                            <div class="text-muted small">Shipping Method</div>
                            <div><?= htmlspecialchars($order['shipping_method'] ?? 'Standard Delivery') ?></div>
                        </div>
                        <div class="mb-0">
                            <div class="text-muted small">Expected Delivery</div>
                            <div><?= $order['expected_delivery'] ? date('d M Y', strtotime($order['expected_delivery'])) : '—' ?></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Notes -->
            <div class="col-lg-4">
                <div class="card h-100">
                    <div class="card-header"><h3 class="card-title"><i class="ti ti-notes me-2"></i>Order Notes</h3></div>
                    <div class="card-body">
                        <?php if (!empty($order['notes'])): ?>
                            <p><?= nl2br(htmlspecialchars($order['notes'])) ?></p>
                        <?php else: ?>
                            <p class="text-muted">No notes added.</p>
                        <?php endif; ?>
                        <hr>
                        <div class="text-muted small">Created by</div>
                        <div><?= htmlspecialchars($order['created_by'] ?? '—') ?></div>
                        <div class="text-muted small mt-2">Created at</div>
                        <div><?= date('d M Y, h:i A', strtotime($order['created_at'])) ?></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Order Items -->
        <div class="card">
            <div class="card-header"><h3 class="card-title">Order Items</h3></div>
            <div class="card-body">
                <?php if (empty($order_items)): ?>
                    <div class="text-muted text-center py-4">No items found for this order.</div>
                <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-vcenter">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Product</th>
                                <th>SKU</th>
                                <th>Unit</th>
                                <th class="text-end">Qty</th>
                                <th class="text-end">Unit Price</th>
                                <th class="text-end">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($order_items as $i => $item): ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td><strong><?= htmlspecialchars($item['product_name'] ?? '—') ?></strong></td>
                                <td class="text-muted"><?= htmlspecialchars($item['sku_id'] ?? '—') ?></td>
                                <td class="text-muted"><?= htmlspecialchars($item['unit'] ?? '—') ?></td>
                                <td class="text-end"><?= $item['quantity'] ?></td>
                                <td class="text-end">₹<?= number_format($item['unit_price'], 2) ?></td>
                                <td class="text-end"><strong>₹<?= number_format($item['total_price'], 2) ?></strong></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Totals -->
                <div class="row justify-content-end mt-3">
                    <div class="col-lg-4">
                        <div class="d-flex justify-content-between mb-2">
                            <div class="text-muted">Subtotal</div>
                            <div><strong>₹<?= number_format($order['subtotal'], 2) ?></strong></div>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <div class="text-muted">Tax</div>
                            <div><strong>₹<?= number_format($order['tax_amount'], 2) ?></strong></div>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <div class="text-muted">Shipping</div>
                            <div class="<?= $order['shipping_amount'] == 0 ? 'text-success' : '' ?>">
                                <strong><?= $order['shipping_amount'] == 0 ? 'Free' : '₹' . number_format($order['shipping_amount'], 2) ?></strong>
                            </div>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between">
                            <div class="h3 mb-0">Total</div>
                            <div class="h3 mb-0 text-primary">₹<?= number_format($order['total_amount'], 2) ?></div>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>

    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    var nav = document.getElementById("nav8");
    if (nav) nav.classList.add("active");
});
</script>

<?php ob_end_flush(); require_once('footer.php'); ?>