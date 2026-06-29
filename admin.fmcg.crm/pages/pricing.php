<?php include('header.php'); ?>

<?php
// ==============================
// REAL DATA - KPI Cards
// ==============================
$avg_res = mysqli_fetch_assoc(mysqli_query($con, "
    SELECT 
        AVG(CAST(mrp AS DECIMAL(10,2))) AS avg_mrp,
        AVG(CAST(dealer_price AS DECIMAL(10,2))) AS avg_dealer,
        AVG(CAST(plant_price AS DECIMAL(10,2))) AS avg_plant
    FROM products_db 
    WHERE status = 'active'
"));

$avg_mrp    = number_format($avg_res['avg_mrp'] ?? 0, 0);
$avg_dealer = number_format($avg_res['avg_dealer'] ?? 0, 0);

// Average margin % = (MRP - Dealer Price) / MRP * 100
$avg_margin = 0;
if ($avg_res['avg_mrp'] > 0) {
    $avg_margin = (($avg_res['avg_mrp'] - $avg_res['avg_dealer']) / $avg_res['avg_mrp']) * 100;
}
$avg_margin = number_format($avg_margin, 1);

// ==============================
// REAL DATA - Products Pricing
// ==============================
$products_res = mysqli_query($con, "
    SELECT p.*, c.category_name
    FROM products_db p
    LEFT JOIN categories_db c ON p.category_id = c.id
    WHERE p.status = 'active'
    ORDER BY p.product_name ASC
");
$products = [];
while ($row = mysqli_fetch_assoc($products_res)) $products[] = $row;

// ==============================
// REAL DATA - Recently Updated (Pricing History simulation)
// Using updated_at to show recently changed products
// ==============================
$history_res = mysqli_query($con, "
    SELECT p.*, c.category_name
    FROM products_db p
    LEFT JOIN categories_db c ON p.category_id = c.id
    WHERE p.status = 'active'
    ORDER BY p.updated_at DESC
    LIMIT 10
");
$history = [];
while ($row = mysqli_fetch_assoc($history_res)) $history[] = $row;
?>

<div class="container-xl">

    <!-- Page Header -->
    <div class="page-header d-print-none mb-3">
        <div class="row align-items-center">
            <div class="col">
                <h2 class="page-title">Pricing</h2>
                <div class="text-secondary">Manage product pricing and history</div>
            </div>
        </div>
    </div>

    <!-- KPI CARDS -->
    <div class="row row-cards mb-4">

        <!-- Average MRP -->
        <div class="col-md-6 col-xl-4">
            <div class="card card-sm">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-auto">
                            <span class="bg-primary text-white avatar">₹</span>
                        </div>
                        <div class="col">
                            <div class="font-weight-medium">₹<?= $avg_mrp ?></div>
                            <div class="text-secondary">Average MRP</div>
                            <div class="text-muted small"><?= count($products) ?> active products</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Average Dealer Price -->
        <div class="col-md-6 col-xl-4">
            <div class="card card-sm">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-auto">
                            <span class="bg-green text-white avatar">₹</span>
                        </div>
                        <div class="col">
                            <div class="font-weight-medium">₹<?= $avg_dealer ?></div>
                            <div class="text-secondary">Average Dealer Price</div>
                            <div class="text-muted small">Across all products</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Average Margin -->
        <div class="col-md-6 col-xl-4">
            <div class="card card-sm">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-auto">
                            <span class="bg-azure text-white avatar">%</span>
                        </div>
                        <div class="col">
                            <div class="font-weight-medium"><?= $avg_margin ?>%</div>
                            <div class="text-secondary">Average Margin</div>
                            <div class="text-muted small">MRP vs Dealer Price</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- CURRENT PRICING TABLE -->
    <div class="card mb-4">
        <div class="card-header">
            <h3 class="card-title">Current Pricing</h3>
            <div class="card-options">
                <input type="text" id="pricingSearch" class="form-control form-control-sm w-auto" placeholder="Search product...">
            </div>
        </div>
        <div class="table-responsive">
            <table id="pricingTable" class="table card-table table-vcenter table-striped">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Product Name</th>
                        <th>Category</th>
                        <th>SKU</th>
                        <th>Size / Unit</th>
                        <th>MRP</th>
                        <th>Dealer Price</th>
                        <th>Plant Price</th>
                        <th>Margin %</th>
                        <th>Stock</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($products)): ?>
                    <tr><td colspan="10" class="text-center text-muted py-4">No products found.</td></tr>
                    <?php else: ?>
                    <?php foreach ($products as $i => $p):
                        $mrp    = floatval($p['mrp']);
                        $dealer = floatval($p['dealer_price']);
                        $plant  = floatval($p['plant_price']);
                        $margin = $mrp > 0 ? (($mrp - $dealer) / $mrp) * 100 : 0;
                        $margin_color = $margin >= 20 ? 'text-green' : ($margin >= 10 ? 'text-yellow' : 'text-red');
                    ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><strong><?= htmlspecialchars($p['product_name'] ?? '—') ?></strong></td>
                        <td><span class="badge bg-blue-lt"><?= htmlspecialchars($p['category_name'] ?? '—') ?></span></td>
                        <td class="text-muted"><?= htmlspecialchars($p['sku_id'] ?? '—') ?></td>
                        <td class="text-muted"><?= htmlspecialchars($p['size'] ?? '—') ?> / <?= htmlspecialchars($p['unit'] ?? '—') ?></td>
                        <td><strong>₹<?= number_format($mrp, 2) ?></strong></td>
                        <td>₹<?= number_format($dealer, 2) ?></td>
                        <td>₹<?= number_format($plant, 2) ?></td>
                        <td class="<?= $margin_color ?> fw-bold">▲ <?= number_format($margin, 1) ?>%</td>
                        <td>
                            <?php
                            $stock = intval($p['stock_quantity']);
                            $stock_color = $stock > 100 ? 'bg-green-lt text-green' : ($stock > 0 ? 'bg-yellow-lt text-yellow' : 'bg-red-lt text-red');
                            ?>
                            <span class="badge <?= $stock_color ?>"><?= $stock ?> units</span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- PRICING HISTORY TABLE -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Recently Updated Pricing</h3>
        </div>
        <div class="table-responsive">
            <table class="table card-table table-vcenter">
                <thead>
                    <tr>
                        <th>Last Updated</th>
                        <th>Product</th>
                        <th>Category</th>
                        <th>MRP</th>
                        <th>Dealer Price</th>
                        <th>Plant Price</th>
                        <th>Margin %</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($history)): ?>
                    <tr><td colspan="8" class="text-center text-muted py-4">No data found.</td></tr>
                    <?php else: ?>
                    <?php foreach ($history as $p):
                        $mrp    = floatval($p['mrp']);
                        $dealer = floatval($p['dealer_price']);
                        $margin = $mrp > 0 ? (($mrp - $dealer) / $mrp) * 100 : 0;
                        $margin_color = $margin >= 20 ? 'text-green' : ($margin >= 10 ? 'text-yellow' : 'text-red');
                    ?>
                    <tr>
                        <td><?= date('d M Y', strtotime($p['updated_at'])) ?></td>
                        <td><strong><?= htmlspecialchars($p['product_name'] ?? '—') ?></strong></td>
                        <td><?= htmlspecialchars($p['category_name'] ?? '—') ?></td>
                        <td><strong>₹<?= number_format($mrp, 2) ?></strong></td>
                        <td>₹<?= number_format($dealer, 2) ?></td>
                        <td>₹<?= number_format(floatval($p['plant_price']), 2) ?></td>
                        <td class="<?= $margin_color ?> fw-bold">▲ <?= number_format($margin, 1) ?>%</td>
                        <td>
                            <?php $s_color = $p['status'] == 'active' ? 'bg-green-lt text-green' : 'bg-red-lt text-red'; ?>
                            <span class="badge <?= $s_color ?>"><?= ucfirst($p['status']) ?></span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<script>
// Live search for pricing table
document.getElementById('pricingSearch').addEventListener('keyup', function() {
    var value = this.value.toLowerCase();
    document.querySelectorAll('#pricingTable tbody tr').forEach(function(row) {
        row.style.display = row.textContent.toLowerCase().includes(value) ? '' : 'none';
    });
});

document.addEventListener("DOMContentLoaded", function() {
    var nav = document.getElementById("nav4");
    if (nav) nav.classList.add("active");
});
</script>

<?php include('footer.php'); ?>