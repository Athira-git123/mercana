<?php
require_once('header.php');

$saved_success = "";
if (isset($_SESSION['saved_success'])) { $saved_success = $_SESSION['saved_success']; unset($_SESSION['saved_success']); }
$error_success = "";
if (isset($_SESSION['error_success'])) { $error_success = $_SESSION['error_success']; unset($_SESSION['error_success']); }

// ==============================
// REAL DATA - Return Statistics
// ==============================
$total_returns    = mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(*) AS c FROM returns_db"))['c'];
$pending_returns  = mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(*) AS c FROM returns_db WHERE status='Pending'"))['c'];
$approved_returns = mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(*) AS c FROM returns_db WHERE status='Approved'"))['c'];
$rejected_returns = mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(*) AS c FROM returns_db WHERE status='Rejected'"))['c'];

// ==============================
// REAL DATA - Returns List
// ==============================
$all_returns_res = mysqli_query($con, "
    SELECT r.*,
           d.dealer_name,
           p.plant_name
    FROM returns_db r
    LEFT JOIN dealers_db d ON r.dealer_id = d.id
    LEFT JOIN plants p ON r.plant_id = p.id
    ORDER BY r.created_at DESC
");
$all_returns = [];
while ($row = mysqli_fetch_assoc($all_returns_res)) $all_returns[] = $row;
?>

<!-- Sweet Alerts -->
<?php if ($saved_success !== ""): ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    Swal.fire({ title:'Success!', text:'<?= $saved_success ?>', icon:'success', toast:true, position:'top-end', showConfirmButton:false, timer:3000, timerProgressBar:true });
});
</script>
<?php endif; ?>
<?php if ($error_success !== ""): ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    Swal.fire({ title:'Error!', text:'<?= $error_success ?>', icon:'error', toast:true, position:'top-end', showConfirmButton:false, timer:3000, timerProgressBar:true });
});
</script>
<?php endif; ?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<!-- PAGE HEADER -->
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Dashboard</div>
                <h2 class="page-title">Returns</h2>
            </div>
            
        </div>
    </div>
</div>

<div class="page-body">
<div class="container-xl">

<!-- ============================== -->
<!-- STATISTICS CARDS -->
<!-- ============================== -->
<div class="row row-cards mb-3">

    <div class="col-sm-6 col-lg-3">
        <div class="card card-sm">
            <div class="card-body d-flex align-items-center">
                <div class="me-3">
                    <span class="bg-primary text-white avatar"><i class="fas fa-undo"></i></span>
                </div>
                <div>
                    <div class="font-weight-medium"><?= $total_returns ?></div>
                    <div class="text-secondary">Total Returns</div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-lg-3">
        <div class="card card-sm">
            <div class="card-body d-flex align-items-center">
                <div class="me-3">
                    <span class="bg-warning text-white avatar"><i class="fas fa-clock"></i></span>
                </div>
                <div>
                    <div class="font-weight-medium"><?= $pending_returns ?></div>
                    <div class="text-secondary">Pending</div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-lg-3">
        <div class="card card-sm">
            <div class="card-body d-flex align-items-center">
                <div class="me-3">
                    <span class="bg-success text-white avatar"><i class="fas fa-check-circle"></i></span>
                </div>
                <div>
                    <div class="font-weight-medium"><?= $approved_returns ?></div>
                    <div class="text-secondary">Approved</div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-lg-3">
        <div class="card card-sm">
            <div class="card-body d-flex align-items-center">
                <div class="me-3">
                    <span class="bg-danger text-white avatar"><i class="fas fa-times-circle"></i></span>
                </div>
                <div>
                    <div class="font-weight-medium"><?= $rejected_returns ?></div>
                    <div class="text-secondary">Rejected</div>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- ============================== -->
<!-- FILTERS -->
<!-- ============================== -->
<div class="card mb-3">
    <div class="card-header">
        <h3 class="card-title">Filters</h3>
    </div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Return Status</label>
                <select class="form-select" id="returnStatusFilter">
                    <option value="">All</option>
                    <option value="Pending">Pending</option>
                    <option value="Approved">Approved</option>
                    <option value="Rejected">Rejected</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Plant</label>
                <select class="form-select" id="plantFilter">
                    <option value="">All Plants</option>
                    <?php
                    $plants_res = mysqli_query($con, "SELECT id, plant_name FROM plants WHERE status='active' ORDER BY plant_name");
                    while ($pl = mysqli_fetch_assoc($plants_res)):
                    ?>
                    <option value="<?= htmlspecialchars($pl['plant_name']) ?>"><?= htmlspecialchars($pl['plant_name']) ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Search</label>
                <input type="text" class="form-control" id="searchFilter" placeholder="Return ID, Order ID, Dealer...">
            </div>
        </div>
    </div>
</div>

<!-- ============================== -->
<!-- RETURNS TABLE -->
<!-- ============================== -->
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
        <table id="returnsTable" class="table table-striped table-bordered table-vcenter">
        <thead>
        <tr>
            <th>Return ID</th>
            <th>Date</th>
            <th>Order ID</th>
            <th>Dealer</th>
            <th>Plant</th>
            <th>Reason</th>
            <th class="text-center">Items</th>
            <th>Status</th>
            <!-- <th>Reviewed By</th> -->
            <th>Action</th>
        </tr>
        </thead>
        <tbody>
        <?php if (empty($all_returns)): ?>
        <tr><td colspan="10" class="text-center text-muted py-4">No returns found.</td></tr>
        <?php else: ?>
        <?php foreach ($all_returns as $return):
            $status_color = match($return['status']) {
                'Approved' => 'bg-success-lt text-success',
                'Pending'  => 'bg-warning-lt text-warning',
                'Rejected' => 'bg-danger-lt text-danger',
                default    => 'bg-secondary-lt'
            };
        ?>
        <tr>
            <td><strong><?= htmlspecialchars($return['return_id']) ?></strong></td>
            <td><?= date('d M Y', strtotime($return['created_at'])) ?></td>
            <td><?= htmlspecialchars($return['order_id'] ?? '—') ?></td>
            <td><?= htmlspecialchars($return['dealer_name'] ?? '—') ?></td>
            <td><?= htmlspecialchars($return['plant_name'] ?? '—') ?></td>
            <td><?= htmlspecialchars($return['reason'] ?? '—') ?></td>
            <td class="text-center"><?= $return['items_count'] ?></td>
            <td><span class="badge <?= $status_color ?>"><?= $return['status'] ?></span></td>
           
            <td>
                <a href="<?= $base_url ?>return/view?return_id=<?= $return['id'] ?>" class="btn btn-sm btn-primary">
                    <i class="ti ti-eye"></i> View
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

<script>
$(document).ready(function() {
    let table= null;
    var table = $('#returnsTable').DataTable({
        pageLength: 10,
        order: [[1, 'desc']]
    });

    // Status filter
    $('#returnStatusFilter').on('change', function() {
        table.column(7).search(this.value).draw();
    });

    // Plant filter
    $('#plantFilter').on('change', function() {
        table.column(4).search(this.value).draw();
    });

    // Search filter
    $('#searchFilter').on('keyup', function() {
        table.search(this.value).draw();
    });
});
</script>

<script>
document.addEventListener("DOMContentLoaded", function() {
    var nav = document.getElementById("nav10");
    if (nav) nav.classList.add("active");
});
</script>

<?php require_once('footer.php'); ?>