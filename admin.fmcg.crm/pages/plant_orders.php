<?php
require_once('plant_header.php');

$saved_success = "";
if (isset($_SESSION['saved_success'])) { $saved_success = $_SESSION['saved_success']; unset($_SESSION['saved_success']); }
$error_success = "";
if (isset($_SESSION['error_success'])) { $error_success = $_SESSION['error_success']; unset($_SESSION['error_success']); }

$author = $_SESSION['name'];

// ── Real stats from DB ─────────────────────────────────────────────────────
$order_stats = [
    'total_orders'     => mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(*) AS c FROM orders_db"))['c'],
    'pending_orders'   => mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(*) AS c FROM orders_db WHERE order_status='Pending'"))['c'],
    'completed_orders' => mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(*) AS c FROM orders_db WHERE order_status='Delivered'"))['c'],
    'total_revenue'    => mysqli_fetch_assoc(mysqli_query($con, "SELECT COALESCE(SUM(total_amount),0) AS s FROM orders_db"))['s'],
];

// ── Real orders from DB ────────────────────────────────────────────────────
$orders_result = mysqli_query($con, "
    SELECT
        o.id,
        o.order_id,
        o.order_date,
        o.total_amount,
        o.order_status,
        o.payment_status,
        d.dealer_name,
        CONCAT(p.plant_name, IF(p.city != '', CONCAT(' - ', p.city), '')) AS plant_name,
        (SELECT COUNT(*) FROM order_items_db oi WHERE oi.order_id = o.id) AS items_count
    FROM orders_db o
    LEFT JOIN dealers_db d ON o.dealer_id = d.id
    LEFT JOIN plants p     ON o.plant_id  = p.id
    WHERE o.plant_id = '".intval($plant_id)."'
    ORDER BY o.id DESC
");
?>

<?php if ($saved_success !== ""): ?>
<script>
    Swal.fire({ title:'Success!', text:'<?= addslashes($saved_success) ?>', icon:'success', toast:true, position:'top-end', showConfirmButton:false, timer:3000, timerProgressBar:true });
</script>
<?php endif; ?>
<?php if ($error_success !== ""): ?>
<script>
    Swal.fire({ title:'Error!', text:'<?= addslashes($error_success) ?>', icon:'error', toast:true, position:'top-end', showConfirmButton:false, timer:3000, timerProgressBar:true });
</script>
<?php endif; ?>

<!-- BEGIN PAGE HEADER -->
<div class="page-header d-print-none" aria-label="Page header">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Dashboard</div>
                <h2 class="page-title">Orders</h2>
            </div>
            <div class="col-auto ms-auto d-print-none">
                <div class="btn-list">
                    <!-- Export button (commented out as in original) -->
                </div>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">

        <!-- Statistics Cards Row -->
        <div class="row row-cards mb-3">
            <div class="col-sm-6 col-lg-3">
                <div class="card card-sm">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-auto">
                                <span class="bg-primary text-white avatar">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-1">
                                        <path d="M6 19m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" /><path d="M17 19m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" /><path d="M17 17h-11v-14h-2" /><path d="M6 5l14 1l-1 7h-13" />
                                    </svg>
                                </span>
                            </div>
                            <div class="col">
                                <div class="font-weight-medium"><?= $order_stats['total_orders'] ?></div>
                                <div class="text-secondary">Total Orders</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card card-sm">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-auto">
                                <span class="bg-yellow text-white avatar">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-1">
                                        <path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" /><path d="M12 7l0 5l3 3" />
                                    </svg>
                                </span>
                            </div>
                            <div class="col">
                                <div class="font-weight-medium"><?= $order_stats['pending_orders'] ?></div>
                                <div class="text-secondary">Pending Orders</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card card-sm">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-auto">
                                <span class="bg-green text-white avatar">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-1">
                                        <path d="M5 12l5 5l10 -10" />
                                    </svg>
                                </span>
                            </div>
                            <div class="col">
                                <div class="font-weight-medium"><?= $order_stats['completed_orders'] ?></div>
                                <div class="text-secondary">Completed</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card card-sm">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-auto">
                                <span class="bg-purple text-white avatar">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-1">
                                        <path d="M16.7 8a3 3 0 0 0 -2.7 -2h-4a3 3 0 0 0 0 6h4a3 3 0 0 1 0 6h-4a3 3 0 0 1 -2.7 -2" /><path d="M12 3v3m0 12v3" />
                                    </svg>
                                </span>
                            </div>
                            <div class="col">
                                <div class="font-weight-medium">₹<?= number_format($order_stats['total_revenue'] / 100000, 2) ?>L</div>
                                <div class="text-secondary">Total Revenue</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filters Card -->
        <div class="card mb-3">
            <div class="card-header">
                <h3 class="card-title">Filters</h3>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">Order Status</label>
                        <select class="form-select" id="statusFilter">
                            <option value="">All Status</option>
                            <option value="Pending">Pending</option>
                            <option value="Confirmed">Confirmed</option>
                            <option value="Processing">Processing</option>
                            <option value="Shipped">Shipped</option>
                            <option value="Delivered">Delivered</option>
                            <option value="Cancelled">Cancelled</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Payment Status</label>
                        <select class="form-select" id="paymentFilter">
                            <option value="">All Payments</option>
                            <option value="Paid">Paid</option>
                            <option value="Unpaid">Unpaid</option>
                            <option value="Advance">Advance</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Plant</label>
                        <select class="form-select" id="plantFilter">
                            <option value="">All Plants</option>
                            <?php
                            $pf_res = mysqli_query($con, "
                                SELECT DISTINCT CONCAT(p.plant_name, IF(p.city != '', CONCAT(' - ', p.city), '')) AS pname
                                FROM plants p
                                INNER JOIN orders_db o ON o.plant_id = p.id
                                ORDER BY pname ASC
                            ");
                            while ($pf = mysqli_fetch_assoc($pf_res)):
                            ?>
                            <option value="<?= htmlspecialchars($pf['pname']) ?>"><?= htmlspecialchars($pf['pname']) ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Date</label>
                        <input type="date" class="form-control" id="dateFilter">
                    </div>
                </div>
            </div>
        </div>

        <!-- Orders Table -->
        <div class="table-responsive">
            <table id="example" class="table table-striped table-bordered" style="width:100%">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Date</th>
                        <th>Dealer</th>
                        <th>Plant</th>
                        <th>Items</th>
                        <th>Amount</th>
                        <th>Payment</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (!$orders_result || mysqli_num_rows($orders_result) == 0): ?>
                    <tr>
                        <td colspan="9" class="text-center text-muted py-4">
                            No orders found. Add rows in phpMyAdmin to see them here.
                        </td>
                    </tr>
                <?php else: while ($order = mysqli_fetch_assoc($orders_result)):
                    $payment_color = 'text-secondary';
                    if ($order['payment_status'] == 'Paid')     $payment_color = 'text-success';
                    elseif ($order['payment_status'] == 'Unpaid')  $payment_color = 'text-danger';
                    elseif ($order['payment_status'] == 'Advance') $payment_color = 'text-info';

                    $status_color = 'text-secondary';
                    if ($order['order_status'] == 'Delivered')     $status_color = 'text-success';
                    elseif ($order['order_status'] == 'Processing') $status_color = 'text-warning';
                    elseif ($order['order_status'] == 'Shipped')    $status_color = 'text-info';
                    elseif ($order['order_status'] == 'Confirmed')  $status_color = 'text-primary';
                    elseif ($order['order_status'] == 'Pending')    $status_color = 'text-warning';
                    elseif ($order['order_status'] == 'Cancelled')  $status_color = 'text-danger';
                ?>
                <tr>
                    <td>
                        <a href="<?= $base_url ?>order/view?order_id=<?= $order['id'] ?>" class="text-reset">
                            <strong><?= htmlspecialchars($order['order_id']) ?></strong>
                        </a>
                    </td>
                    <td><?= $order['order_date'] ? date('d M Y', strtotime($order['order_date'])) : '—' ?></td>
                    <td><?= htmlspecialchars($order['dealer_name'] ?? '—') ?></td>
                    <td><?= htmlspecialchars($order['plant_name'] ?? '—') ?></td>
                    <td><?= $order['items_count'] ?> items</td>
                    <td><strong>₹<?= number_format($order['total_amount'], 2) ?></strong></td>
                    <td><span class="fw-bold <?= $payment_color ?>"><?= $order['payment_status'] ?></span></td>
                    <td><span class="fw-bold <?= $status_color ?>"><?= $order['order_status'] ?></span></td>
                    <td>
                        <a href="<?= $base_url ?>plant/order/view?order_id=<?= $order['id'] ?>"
                           class="btn btn-sm btn-primary"
                           title="View Order"
                           data-bs-toggle="tooltip">
                            <i class="ti ti-eye"></i> View
                        </a>
                    </td>
                </tr>
                <?php endwhile; endif; ?>
                </tbody>
            </table>
        </div>

    </div>
</div>

<script>
    $(document).ready(function() {

     let table = null;

        var table = $('#example').DataTable({
            pageLength: 10,
            lengthChange: true,
            ordering: true,
            info: true,
            order: [[0, 'desc']],
            columnDefs: [
                { orderable: false, targets: 8 }
            ]
        });

        // Filter by order status
        $('#statusFilter').on('change', function() {
            table.column(7).search(this.value).draw();
        });

        // Filter by payment status
        $('#paymentFilter').on('change', function() {
            table.column(6).search(this.value).draw();
        });

        // Filter by plant
        $('#plantFilter').on('change', function() {
            table.column(3).search(this.value).draw();
        });

        // Filter by date
        $('#dateFilter').on('change', function() {
            if (this.value) {
                var d = new Date(this.value);
                var months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
                var formatted = d.getDate() + ' ' + months[d.getMonth()] + ' ' + d.getFullYear();
                table.column(1).search(formatted).draw();
            } else {
                table.column(1).search('').draw();
            }
        });

        // Initialize tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.map(function(el) { return new bootstrap.Tooltip(el); });
    });

    document.addEventListener("DOMContentLoaded", function() {
        var nav = document.getElementById("nav8");
        if (nav) nav.classList.add("active");
    });
</script>

<?php require_once('footer.php'); ?>