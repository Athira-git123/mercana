<?php
require_once('header.php');
require_once(dirname(__DIR__) . '/config/db.php');

$saved_success = "";
if (isset($_SESSION['saved_success'])) { $saved_success = $_SESSION['saved_success']; unset($_SESSION['saved_success']); }
$error_success = "";
if (isset($_SESSION['error_success'])) { $error_success = $_SESSION['error_success']; unset($_SESSION['error_success']); }

// ── Fetch all stock ──────────────────────────────────────────────────────────
$sql = "
    SELECT 
        s.id AS stock_id, s.stock_id AS stock_code,
        s.quantity, s.min_quantity, s.batch_number,
        s.manufacturing_date, s.expiry_date, s.updated_at,
        p.product_id AS product_code, p.product_name,
        p.sku_id, p.size, p.unit, p.mrp, p.dealer_price,
        c.category_name,
        pl.plant_name, pl.location AS plant_location
    FROM stock_db s
    JOIN products_db p  ON s.product_id = p.id
    LEFT JOIN categories_db c ON p.category_id = c.id
    LEFT JOIN plants pl ON s.plant_id = pl.id
    WHERE s.status = 'active' AND p.status = 'active'
    ORDER BY s.quantity ASC
";
$result    = mysqli_query($con, $sql);
$all_stock = [];
while ($row = mysqli_fetch_assoc($result)) $all_stock[] = $row;

// ── Stats ────────────────────────────────────────────────────────────────────
$total_lines       = count($all_stock);
$low_stock_count   = 0;
$out_of_stock      = 0;
$total_stock_value = 0;
$today             = date('Y-m-d');
$expiry_threshold  = date('Y-m-d', strtotime('+30 days'));

foreach ($all_stock as $s) {
    $qty = intval($s['quantity']);
    $total_stock_value += $qty * floatval($s['dealer_price']);
    if ($qty === 0)                                $out_of_stock++;
    elseif ($qty <= intval($s['min_quantity']))     $low_stock_count++;
}

// ── Dropdown data ─────────────────────────────────────────────────────────
$categories  = [];
$plants_list = [];
$cr = mysqli_query($con, "SELECT category_name FROM categories_db WHERE status='active' ORDER BY category_name");
while ($r = mysqli_fetch_assoc($cr)) $categories[] = $r;
$pr = mysqli_query($con, "SELECT plant_name FROM plants WHERE status='active' ORDER BY plant_name");
while ($r = mysqli_fetch_assoc($pr)) $plants_list[] = $r;
?>

<?php if ($saved_success): ?>
<script>Swal.fire({title:'Success!',text:'<?= $saved_success ?>',icon:'success',toast:true,position:'top-end',showConfirmButton:false,timer:3000});</script>
<?php endif; ?>
<?php if ($error_success): ?>
<script>Swal.fire({title:'Error!',text:'<?= $error_success ?>',icon:'error',toast:true,position:'top-end',showConfirmButton:false,timer:3000});</script>
<?php endif; ?>

<!-- PAGE HEADER -->
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Inventory</div>
                <h2 class="page-title">Stock Management</h2>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
<div class="container-xl">

<!-- STATS -->
<div class="row row-cards mb-3">
    <div class="col-sm-6 col-lg-3">
        <div class="card card-sm">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-auto"><span class="bg-primary text-white avatar"><i class="ti ti-package"></i></span></div>
                    <div class="col">
                        <div class="font-weight-medium fs-3"><?= $total_lines ?></div>
                        <div class="text-secondary">Total Stock Lines</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card card-sm">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-auto"><span class="bg-yellow text-white avatar"><i class="ti ti-alert-triangle"></i></span></div>
                    <div class="col">
                        <div class="font-weight-medium fs-3"><?= $low_stock_count ?></div>
                        <div class="text-secondary">Low Stock</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card card-sm">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-auto"><span class="bg-danger text-white avatar"><i class="ti ti-circle-x"></i></span></div>
                    <div class="col">
                        <div class="font-weight-medium fs-3"><?= $out_of_stock ?></div>
                        <div class="text-secondary">Out of Stock</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card card-sm">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-auto"><span class="bg-green text-white avatar"><i class="ti ti-currency-rupee"></i></span></div>
                    <div class="col">
                        <div class="font-weight-medium fs-3">
                            <?= $total_stock_value >= 100000
                                ? '₹'.number_format($total_stock_value/100000,2).'L'
                                : '₹'.number_format($total_stock_value,0) ?>
                        </div>
                        <div class="text-secondary">Stock Value</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- FILTERS -->
<div class="card mb-3">
    <div class="card-header"><h3 class="card-title">Filters</h3></div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Stock Status</label>
                <select class="form-select" id="statusFilter">
                    <option value="">All</option>
                    <option>In Stock</option>
                    <option>Low Stock</option>
                    <option>Out of Stock</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Category</label>
                <select class="form-select" id="categoryFilter">
                    <option value="">All Categories</option>
                    <?php foreach ($categories as $c): ?>
                    <option><?= htmlspecialchars($c['category_name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Plant</label>
                <select class="form-select" id="plantFilter">
                    <option value="">All Plants</option>
                    <?php foreach ($plants_list as $pl): ?>
                    <option><?= htmlspecialchars($pl['plant_name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <button class="btn btn-outline-secondary w-100" id="clearFilters">
                    <i class="ti ti-x me-1"></i> Clear Filters
                </button>
            </div>
        </div>
    </div>
</div>

<!-- TABLE -->
<div class="card">
<div class="card-body p-0">
<div class="table-responsive">
<table id="stockTable" class="table table-striped table-bordered mb-0">
    <thead class="table-dark">
        <tr>
            <th>Stock ID</th>
            <th>Product</th>
            <th>Category</th>
            <!-- <th>SKU</th> -->
            <th>Size</th>
            <th>Plant</th>
            <!-- <th>Batch</th> -->
            <th>Qty</th>
            <th>Min Qty</th>
            <th>Dealer Price</th>
            <th>Stock Value</th>
            <th>Expiry</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($all_stock as $s):
        $qty   = intval($s['quantity']);
        $min   = intval($s['min_quantity']);
        $value = $qty * floatval($s['dealer_price']);
        if ($qty === 0)        { $status='Out of Stock'; $badge='badge bg-danger-lt text-danger';   $row=''; }
        elseif ($qty <= $min)  { $status='Low Stock';    $badge='badge bg-warning-lt text-warning'; $row=''; }
        else                   { $status='In Stock';     $badge='badge bg-success-lt text-success'; $row=''; }

        $exp_class = '';
        if ($s['expiry_date']) {
            if ($s['expiry_date'] < $today)                  $exp_class = 'text-danger fw-bold';
            elseif ($s['expiry_date'] <= $expiry_threshold)  $exp_class = 'text-warning fw-bold';
        }
    ?>
    <tr class="<?= $row ?>">
        <td><small class="text-muted"><?= htmlspecialchars($s['stock_code']) ?></small></td>
        <td>
            <strong><?= htmlspecialchars($s['product_name']) ?></strong><br>
            <small class="text-muted"><?= htmlspecialchars($s['product_code']) ?></small>
        </td>
        <td><?= htmlspecialchars($s['category_name'] ?? '—') ?></td>
       
        <td><?= htmlspecialchars($s['size']) ?> / <?= htmlspecialchars($s['unit']) ?></td>
        <td>
            <?= htmlspecialchars($s['plant_name'] ?? '—') ?><br>
            <small class="text-muted"><?= htmlspecialchars($s['plant_location'] ?? '') ?></small>
        </td>
       
        <td>
            <strong class="<?= $qty===0?'text-danger':($qty<=$min?'text-warning':'text-success') ?>">
                <?= number_format($qty) ?>
            </strong>
        </td>
        <td><small class="text-muted"><?= number_format($min) ?></small></td>
        <td>₹<?= number_format(floatval($s['dealer_price']),2) ?></td>
        <td><strong>₹<?= number_format($value,2) ?></strong></td>
        <td>
            <?php if ($s['expiry_date']): ?>
            <span class="<?= $exp_class ?>"><?= date('d M Y', strtotime($s['expiry_date'])) ?></span>
            <?php else: ?><span class="text-muted">—</span><?php endif; ?>
        </td>
        <td><span class="<?= $badge ?>" data-status="<?= $status ?>"><?= $status ?></span></td>
    </tr>
    <?php endforeach; ?>

    <?php if (empty($all_stock)): ?>
    <tr><td colspan="13" class="text-center text-muted py-4">
        No stock records found. Please run <strong>stock_db.sql</strong> first.
    </td></tr>
    <?php endif; ?>
    </tbody>
</table>
</div>
</div>
</div>

</div>
</div>

<script>
$(document).ready(function() {
let table= null;
    var table = $('#stockTable').DataTable({ pageLength:25, ordering:true, info:true, responsive:true });

    $('#statusFilter').on('change',  function() { table.column(12).search(this.value).draw(); });
    $('#categoryFilter').on('change',function() { table.column(2).search(this.value).draw();  });
    $('#plantFilter').on('change',   function() { table.column(5).search(this.value).draw();  });

    $('#clearFilters').on('click', function() {
        $('#statusFilter,#categoryFilter,#plantFilter').val('');
        table.search('').columns().search('').draw();
    });
});
</script>

<script>
document.addEventListener("DOMContentLoaded", function() {
    var nav = document.getElementById("nav9");
    if (nav) nav.classList.add("active");
});
</script>

<?php require_once('footer.php'); ?>