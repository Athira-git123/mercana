<?php
require_once('header.php');
$saved_success = "";
if (isset($_SESSION['saved_success'])) { $saved_success = $_SESSION['saved_success']; unset($_SESSION['saved_success']); }
$error_success = "";
if (isset($_SESSION['error_success'])) { $error_success = $_SESSION['error_success']; unset($_SESSION['error_success']); }

$author = $_SESSION['name'] ?? 'Admin';

$kpis = [
    'products'   => mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(*) AS c FROM products_db WHERE status='active'"))['c'],
    'categories' => mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(*) AS c FROM categories_db WHERE status='active'"))['c'],
    'dealers'    => mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(*) AS c FROM dealers_db WHERE status='active'"))['c'],
    'salesmen'   => mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(*) AS c FROM salesmen_db WHERE status='active'"))['c'],
    'plants'     => mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(*) AS c FROM plants WHERE status='active'"))['c'],
    'orders'     => mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(*) AS c FROM orders_db"))['c'],
    'stock'      => mysqli_fetch_assoc(mysqli_query($con, "SELECT COALESCE(SUM(quantity),0) AS c FROM stock_db WHERE status='active'"))['c'],
    'returns'    => mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(*) AS c FROM returns_db"))['c'],
];

$revenue = mysqli_fetch_assoc(mysqli_query($con, "SELECT COALESCE(SUM(total_amount),0) AS total FROM orders_db WHERE order_status='Delivered'"))['total'];

$top_products_res = mysqli_query($con, "
    SELECT p.product_name, p.sku_id, c.category_name,
           SUM(oi.quantity) AS total_qty,
           SUM(oi.total_price) AS total_revenue
    FROM order_items_db oi
    JOIN products_db p ON oi.product_id = p.id
    LEFT JOIN categories_db c ON p.category_id = c.id
    GROUP BY oi.product_id
    ORDER BY total_qty DESC
    LIMIT 5
");
$top_products = [];
while ($r = mysqli_fetch_assoc($top_products_res)) $top_products[] = $r;

$top_cats_res = mysqli_query($con, "
    SELECT c.category_name,
           COUNT(DISTINCT p.id) AS product_count,
           COALESCE(SUM(oi.total_price),0) AS revenue
    FROM categories_db c
    LEFT JOIN products_db p ON p.category_id = c.id AND p.status='active'
    LEFT JOIN order_items_db oi ON oi.product_id = p.id
    WHERE c.status='active'
    GROUP BY c.id
    ORDER BY revenue DESC
    LIMIT 5
");
$top_cats = [];
while ($r = mysqli_fetch_assoc($top_cats_res)) $top_cats[] = $r;

$top_sales_res = mysqli_query($con, "
    SELECT s.salesman_name, s.location,
           COUNT(o.id) AS order_count,
           COALESCE(SUM(o.total_amount),0) AS total_sales
    FROM salesmen_db s
    LEFT JOIN orders_db o ON o.salesman_id = s.id
    WHERE s.status='active'
    GROUP BY s.id
    ORDER BY total_sales DESC
    LIMIT 5
");
$top_salesmen = [];
while ($r = mysqli_fetch_assoc($top_sales_res)) $top_salesmen[] = $r;

$recent_orders_res = mysqli_query($con, "
    SELECT o.order_id, o.order_date, o.total_amount, o.order_status, o.payment_status,
           d.dealer_name, s.salesman_name
    FROM orders_db o
    LEFT JOIN dealers_db d ON o.dealer_id = d.id
    LEFT JOIN salesmen_db s ON o.salesman_id = s.id
    ORDER BY o.created_at DESC
    LIMIT 8
");
$recent_orders = [];
while ($r = mysqli_fetch_assoc($recent_orders_res)) $recent_orders[] = $r;
?>

<?php if ($saved_success): ?>
<script>Swal.fire({title:'Success!',text:'<?= $saved_success ?>',icon:'success',toast:true,position:'top-end',showConfirmButton:false,timer:3000});</script>
<?php endif; ?>
<?php if ($error_success): ?>
<script>Swal.fire({title:'Error!',text:'<?= $error_success ?>',icon:'error',toast:true,position:'top-end',showConfirmButton:false,timer:3000});</script>
<?php endif; ?>

<style>
/* KPI Card */
.kpi-card { transition: all .2s; text-decoration: none !important; }
.kpi-card:hover { transform: translateY(-2px); box-shadow: 0 4px 16px rgba(0,0,0,.09); }
.kpi-icon {
    width: 48px; height: 48px;
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
    font-size: 1.4rem;
}
.kpi-icon.outline-primary   { border: 2px solid var(--tblr-primary);  color: var(--tblr-primary);  background: transparent; }
.kpi-icon.outline-azure     { border: 2px solid var(--tblr-azure);    color: var(--tblr-azure);    background: transparent; }
.kpi-icon.outline-indigo    { border: 2px solid var(--tblr-indigo);   color: var(--tblr-indigo);   background: transparent; }
.kpi-icon.outline-green     { border: 2px solid var(--tblr-green);    color: var(--tblr-green);    background: transparent; }
.kpi-icon.outline-teal      { border: 2px solid var(--tblr-teal);     color: var(--tblr-teal);     background: transparent; }
.kpi-icon.outline-orange    { border: 2px solid var(--tblr-orange);   color: var(--tblr-orange);   background: transparent; }
.kpi-icon.outline-yellow    { border: 2px solid var(--tblr-yellow);   color: var(--tblr-yellow);   background: transparent; }
.kpi-icon.outline-red       { border: 2px solid var(--tblr-red);      color: var(--tblr-red);      background: transparent; }

/* Tables */
.dash-table { width: 100%; border-collapse: collapse; }
.dash-table thead tr { background: var(--tblr-bg-surface-secondary); }
.dash-table thead th {
    padding: 10px 14px;
    font-size: 0.72rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: .05em;
    color: var(--tblr-secondary);
    white-space: nowrap;
    border-bottom: 1px solid var(--tblr-border-color);
}
.dash-table tbody td {
    padding: 11px 14px;
    font-size: 0.875rem;
    vertical-align: middle;
    white-space: nowrap;
    border-bottom: 1px solid var(--tblr-border-color);
}
.dash-table tbody tr:last-child td { border-bottom: none; }
.dash-table tbody tr:hover { background: var(--tblr-bg-surface-secondary); }
.dash-badge {
    display: inline-block;
    min-width: 90px;
    padding: 3px 10px;
    border-radius: 20px;
    font-size: 0.72rem;
    font-weight: 600;
    text-align: center;
}
.rank-circle {
    width: 26px; height: 26px;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 11px;
    font-weight: 700;
}
</style>

<!-- PAGE HEADER -->
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Overview</div>
                <h2 class="page-title">Dashboard</h2>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
<div class="container-xl">

<!-- KPI CARDS -->
<?php
$kpi_items = [
    ['label'=>'Products',    'icon'=>'ti-box',                'outline'=>'outline-primary', 'link'=>'/products'],
    ['label'=>'Categories',  'icon'=>'ti-category',           'outline'=>'outline-azure',   'link'=>'/categories'],
    ['label'=>'Dealers',     'icon'=>'ti-users',              'outline'=>'outline-indigo',  'link'=>'/dealers'],
    ['label'=>'Salesmen',    'icon'=>'ti-id-badge',           'outline'=>'outline-green',   'link'=>'/salesmen'],
    ['label'=>'Plants',      'icon'=>'ti-building-factory-2', 'outline'=>'outline-teal',    'link'=>'/plants'],
    ['label'=>'Orders',      'icon'=>'ti-shopping-cart',      'outline'=>'outline-orange',  'link'=>'/orders'],
    ['label'=>'Stock Units', 'icon'=>'ti-package',            'outline'=>'outline-yellow',  'link'=>'/stock'],
    ['label'=>'Returns',     'icon'=>'ti-arrow-back-up',      'outline'=>'outline-red',     'link'=>'/returns'],
];
$kpi_values = array_values($kpis); // products, categories, dealers, salesmen, plants, orders, stock, returns
?>
<div class="row row-cards g-3 mb-4">
    <?php foreach ($kpi_items as $idx => $k): ?>
    <div class="col-6 col-md-4 col-lg-3">
        <a href="<?= $k['link'] ?>" class="card card-sm kpi-card h-100">
            <div class="card-body">
                <div class="d-flex align-items-center gap-3">
                    <div class="kpi-icon <?= $k['outline'] ?>">
                        <i class="ti <?= $k['icon'] ?>"></i>
                    </div>
                    <div class="min-w-0">
                        <div class="fs-2 fw-bold lh-1 mb-1"><?= number_format($kpi_values[$idx]) ?></div>
                        <div class="text-secondary small"><?= $k['label'] ?></div>
                    </div>
                </div>
            </div>
        </a>
    </div>
    <?php endforeach; ?>
</div>

<!-- TOP PRODUCTS + TOP CATEGORIES -->
<div class="row row-cards g-3 mb-4">

    <!-- Top Products -->
    <div class="col-xl-6">
        <div class="card h-100">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="ti ti-box me-2 text-primary"></i>Top Products
                </h3>
                <div class="card-options">
                    <a href="/products" class="btn btn-sm btn-outline-primary">View All</a>
                </div>
            </div>
            <div class="table-responsive">
                <table class="dash-table">
                    <thead>
                        <tr>
                           
                            <th>Product</th>
                            <th>Category</th>
                            <th style="width:90px; text-align:right">Qty Sold</th>
                            <th style="width:110px; text-align:right">Revenue</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($top_products)): ?>
                        <tr><td colspan="5" class="text-center text-muted py-4">No order data yet.</td></tr>
                        <?php else: ?>
                        <?php
                        $rank_colors = ['bg-primary','bg-green','bg-orange','bg-azure','bg-red'];
                        foreach ($top_products as $i => $p):
                        ?>
                        <tr>
                          
                            <td>
                                <div class="fw-semibold"><?= htmlspecialchars($p['product_name']) ?></div>
                                <div class="text-muted small"><?= htmlspecialchars($p['sku_id'] ?? '—') ?></div>
                            </td>
                            <td>
                                <span class="dash-badge bg-blue-lt text-blue"><?= htmlspecialchars($p['category_name'] ?? '—') ?></span>
                            </td>
                            <td style="text-align:right">
                                <span class="fw-bold"><?= number_format($p['total_qty']) ?></span>
                            </td>
                            <td style="text-align:right">
                                <span class="fw-bold text-green">₹<?= number_format($p['total_revenue'], 0) ?></span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Top Categories -->
    <div class="col-xl-6">
        <div class="card h-100">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="ti ti-category me-2 text-azure"></i>Top Categories
                </h3>
                <div class="card-options">
                    <a href="/categories" class="btn btn-sm btn-outline-primary">View All</a>
                </div>
            </div>
            <div class="table-responsive">
                <table class="dash-table">
                    <thead>
                        <tr>
                         
                            <th>Category</th>
                            <th style="width:110px; text-align:center">Products</th>
                            <th style="width:120px; text-align:right">Revenue</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($top_cats)): ?>
                        <tr><td colspan="4" class="text-center text-muted py-4">No data yet.</td></tr>
                        <?php else: ?>
                        <?php foreach ($top_cats as $i => $cat): ?>
                        <tr>
                           
                            <td>
                                <div class="fw-semibold"><?= htmlspecialchars($cat['category_name']) ?></div>
                            </td>
                            <td style="text-align:center">
                                <span class="dash-badge bg-azure-lt text-azure"><?= $cat['product_count'] ?> items</span>
                            </td>
                            <td style="text-align:right">
                                <span class="fw-bold text-green">₹<?= number_format($cat['revenue'], 0) ?></span>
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

<!-- TOP SALESMEN + RECENT ORDERS -->
<div class="row row-cards g-3 mb-4">

    <!-- Top Salesmen -->
    <div class="col-xl-4">
        <div class="card h-100">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="ti ti-id-badge me-2 text-green"></i>Top Salesmen
                </h3>
                <div class="card-options">
                    <a href="/salesmen" class="btn btn-sm btn-outline-primary">View All</a>
                </div>
            </div>
            <div class="table-responsive">
                <table class="dash-table">
                    <thead>
                        <tr>
                            
                            <th>Salesman</th>
                            <th style="width:70px; text-align:center">Orders</th>
                            <th style="width:110px; text-align:right">Sales</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($top_salesmen)): ?>
                        <tr><td colspan="4" class="text-center text-muted py-4">No data yet.</td></tr>
                        <?php else: ?>
                        <?php foreach ($top_salesmen as $i => $sm): ?>
                        <tr>
                         
                            <td>
                                <div class="fw-semibold"><?= htmlspecialchars($sm['salesman_name']) ?></div>
                                <div class="text-muted small"><?= htmlspecialchars($sm['location'] ?? '—') ?></div>
                            </td>
                            <td style="text-align:center">
                                <span class="fw-bold"><?= $sm['order_count'] ?></span>
                            </td>
                            <td style="text-align:right">
                                <span class="fw-bold text-green">₹<?= number_format($sm['total_sales'], 0) ?></span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Recent Orders -->
    <div class="col-xl-8">
        <div class="card h-100">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="ti ti-shopping-cart me-2 text-orange"></i>Recent Orders
                </h3>
                <div class="card-options">
                    <a href="/orders" class="btn btn-sm btn-outline-primary">View All</a>
                </div>
            </div>
            <div class="table-responsive">
                <table class="dash-table">
                    <thead>
                        <tr>
                            <th style="width:140px">Order ID</th>
                            <th style="width:150px">Dealer</th>
                            <th style="width:130px">Salesman</th>
                            <th style="width:100px; text-align:center">Date</th>
                            <th style="width:110px; text-align:right">Amount</th>
                            <th style="width:115px; text-align:center">Status</th>
                            <th style="width:100px; text-align:center">Payment</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($recent_orders)): ?>
                        <tr><td colspan="7" class="text-center text-muted py-4">No orders found.</td></tr>
                        <?php else: ?>
                        <?php
                        $s_colors = [
                            'Pending'    => 'bg-yellow-lt text-yellow',
                            'Confirmed'  => 'bg-blue-lt text-blue',
                            'Processing' => 'bg-indigo-lt text-indigo',
                            'Shipped'    => 'bg-azure-lt text-azure',
                            'Delivered'  => 'bg-green-lt text-green',
                            'Cancelled'  => 'bg-red-lt text-red',
                        ];
                        $p_colors = [
                            'Unpaid'  => 'bg-red-lt text-red',
                            'Advance' => 'bg-yellow-lt text-yellow',
                            'Paid'    => 'bg-green-lt text-green',
                        ];
                        foreach ($recent_orders as $o):
                            $sb = $s_colors[$o['order_status']]   ?? 'bg-secondary-lt text-secondary';
                            $pb = $p_colors[$o['payment_status']] ?? 'bg-secondary-lt text-secondary';
                        ?>
                        <tr>
                            <td>
                                <a href="/order/view?order_id=<?= urlencode($o['order_id']) ?>" class="fw-semibold text-primary text-decoration-none">
                                    <?= htmlspecialchars($o['order_id']) ?>
                                </a>
                            </td>
                            <td>
                                <div class="text-truncate" style="max-width:140px"><?= htmlspecialchars($o['dealer_name'] ?? '—') ?></div>
                            </td>
                            <td>
                                <div class="text-truncate" style="max-width:120px"><?= htmlspecialchars($o['salesman_name'] ?? '—') ?></div>
                            </td>
                            <td style="text-align:center" class="text-muted">
                                <?= $o['order_date'] ? date('d M Y', strtotime($o['order_date'])) : '—' ?>
                            </td>
                            <td style="text-align:right">
                                <span class="fw-bold">₹<?= number_format($o['total_amount'], 0) ?></span>
                            </td>
                            <td style="text-align:center">
                                <span class="dash-badge <?= $sb ?>"><?= $o['order_status'] ?></span>
                            </td>
                            <td style="text-align:center">
                                <span class="dash-badge <?= $pb ?>"><?= $o['payment_status'] ?></span>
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

<script>
document.addEventListener("DOMContentLoaded", function() {
    var nav = document.getElementById("nav1");
    if (nav) nav.classList.add("active");
});
</script>

<?php require_once('footer.php'); ?>