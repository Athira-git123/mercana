<?php
require_once('header.php');

$saved_success = "";
if (isset($_SESSION['saved_success'])) { $saved_success = $_SESSION['saved_success']; unset($_SESSION['saved_success']); }
$error_success = "";
if (isset($_SESSION['error_success'])) { $error_success = $_SESSION['error_success']; unset($_SESSION['error_success']); }

$return_id_param = isset($_GET['return_id']) ? intval($_GET['return_id']) : 0;

// Fetch return with dealer and plant info
$return_res = mysqli_query($con, "
    SELECT r.*,
           d.dealer_name, d.location AS dealer_location, d.contact_number AS dealer_contact, d.full_address AS dealer_address,
           p.plant_name
    FROM returns_db r
    LEFT JOIN dealers_db d ON r.dealer_id = d.id
    LEFT JOIN plants p ON r.plant_id = p.id
    WHERE r.id = '$return_id_param'
");

if (!$return_res || mysqli_num_rows($return_res) == 0) {
    header('Location: ' . $base_url . 'returns');
    exit;
}
$return = mysqli_fetch_assoc($return_res);

// Fetch return items
$items_res = mysqli_query($con, "
    SELECT ri.*, p.product_name, p.sku_id, p.unit
    FROM return_items_db ri
    LEFT JOIN products_db p ON ri.product_id = p.id
    WHERE ri.return_id = '{$return['id']}'
");
$return_items = [];
while ($row = mysqli_fetch_assoc($items_res)) $return_items[] = $row;

// Status colors
$status_colors = [
    'Pending'  => 'bg-warning-lt text-warning',
    'Approved' => 'bg-success-lt text-success',
    'Rejected' => 'bg-danger-lt text-danger',
];
$status_color = $status_colors[$return['status']] ?? 'bg-secondary-lt';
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
                    <a href="<?= $base_url ?>returns" class="text-decoration-none">← Returns</a>
                </div>
                <h2 class="page-title">
                    <?= htmlspecialchars($return['return_id']) ?>
                    <span class="badge <?= $status_color ?> ms-2"><?= $return['status'] ?></span>
                </h2>
                <div class="text-muted small">Created on <?= date('d M Y', strtotime($return['created_at'])) ?></div>
            </div>
            <div class="col-auto ms-auto d-print-none">
                <div class="btn-list">
                    <?php if ($return['status'] == 'Pending'): ?>
                    <!-- Approve -->
                    <form action="<?= $base_url ?>views/manage_returns.php?source=approve" method="post" style="display:inline;">
                        <input type="hidden" name="return_db_id" value="<?= $return['id'] ?>">
                        <button type="submit" class="btn btn-success"
                            onclick="return confirm('Approve this return?')">
                            <i class="ti ti-check"></i> Approve
                        </button>
                    </form>
                    <!-- Reject -->
                    <form action="<?= $base_url ?>views/manage_returns.php?source=reject" method="post" style="display:inline;">
                        <input type="hidden" name="return_db_id" value="<?= $return['id'] ?>">
                        <button type="submit" class="btn btn-danger"
                            onclick="return confirm('Reject this return?')">
                            <i class="ti ti-x"></i> Reject
                        </button>
                    </form>
                    <?php endif; ?>
                    <!-- Update Status Modal -->
                    <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modal-update-status">
                        <i class="ti ti-edit"></i> Update Status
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
            <form action="<?= $base_url ?>views/manage_returns.php?source=update-status" method="post">
                <input type="hidden" name="return_db_id" value="<?= $return['id'] ?>">
                <div class="modal-header">
                    <h5 class="modal-title">Update Return Status</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select class="form-select" name="status" required>
                            <?php foreach (['Pending', 'Approved', 'Rejected'] as $s): ?>
                            <option value="<?= $s ?>" <?= $return['status'] == $s ? 'selected' : '' ?>><?= $s ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Reviewed By</label>
                        <input type="text" class="form-control" name="reviewed_by"
                            value="<?= htmlspecialchars($return['reviewed_by'] ?? '') ?>"
                            placeholder="Enter reviewer name">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Note (Optional)</label>
                        <textarea class="form-control" name="note" rows="3"
                            placeholder="Add any notes..."><?= htmlspecialchars($return['note'] ?? '') ?></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <a href="#" class="btn btn-link link-secondary" data-bs-dismiss="modal">Cancel</a>
                    <button type="submit" class="btn btn-primary ms-auto">Update</button>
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
                            <div class="col-auto"><span class="bg-primary text-white avatar"><i class="ti ti-arrow-back-up"></i></span></div>
                            <div class="col">
                                <div class="font-weight-medium">Return ID</div>
                                <div class="h3 mb-0"><?= htmlspecialchars($return['return_id']) ?></div>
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
                                <div class="font-weight-medium">Items Count</div>
                                <div class="h3 mb-0"><?= $return['items_count'] ?></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card card-sm">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-auto"><span class="bg-green text-white avatar"><i class="ti ti-receipt"></i></span></div>
                            <div class="col">
                                <div class="font-weight-medium">Order ID</div>
                                <div class="h3 mb-0" style="font-size:14px;"><?= htmlspecialchars($return['order_id']) ?></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card card-sm">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-auto"><span class="<?= $status_color ?> avatar"><i class="ti ti-flag"></i></span></div>
                            <div class="col">
                                <div class="font-weight-medium">Status</div>
                                <div class="h3 mb-0"><?= $return['status'] ?></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Info Row -->
        <div class="row row-cards mb-3">

            <!-- Dealer Info -->
            <div class="col-lg-4">
                <div class="card h-100">
                    <div class="card-header"><h3 class="card-title"><i class="ti ti-user me-2"></i>Dealer Information</h3></div>
                    <div class="card-body">
                        <div class="mb-3">
                            <div class="text-muted small">Dealer Name</div>
                            <div class="fw-bold"><?= htmlspecialchars($return['dealer_name'] ?? '—') ?></div>
                        </div>
                        <div class="mb-3">
                            <div class="text-muted small">Location</div>
                            <div><?= htmlspecialchars($return['dealer_location'] ?? '—') ?></div>
                        </div>
                        <div class="mb-3">
                            <div class="text-muted small">Contact</div>
                            <div><?= htmlspecialchars($return['dealer_contact'] ?? '—') ?></div>
                        </div>
                        <div class="mb-0">
                            <div class="text-muted small">Plant</div>
                            <div><?= htmlspecialchars($return['plant_name'] ?? '—') ?></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Return Info -->
            <div class="col-lg-4">
                <div class="card h-100">
                    <div class="card-header"><h3 class="card-title"><i class="ti ti-info-circle me-2"></i>Return Details</h3></div>
                    <div class="card-body">
                        <div class="mb-3">
                            <div class="text-muted small">Reason</div>
                            <div class="fw-bold"><?= htmlspecialchars($return['reason'] ?? '—') ?></div>
                        </div>
                        <div class="mb-3">
                            <div class="text-muted small">Items Count</div>
                            <div><?= $return['items_count'] ?></div>
                        </div>
                        <div class="mb-3">
                            <div class="text-muted small">Created At</div>
                            <div><?= date('d M Y, h:i A', strtotime($return['created_at'])) ?></div>
                        </div>
                        <div class="mb-0">
                            <div class="text-muted small">Last Updated</div>
                            <div><?= date('d M Y, h:i A', strtotime($return['updated_at'])) ?></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Review Info -->
            <div class="col-lg-4">
                <div class="card h-100">
                    <div class="card-header"><h3 class="card-title"><i class="ti ti-notes me-2"></i>Review Info</h3></div>
                    <div class="card-body">
                        <div class="mb-3">
                            <div class="text-muted small">Reviewed By</div>
                            <div class="fw-bold"><?= htmlspecialchars($return['reviewed_by'] ?? '—') ?></div>
                        </div>
                        <div class="mb-3">
                            <div class="text-muted small">Reviewed At</div>
                            <div><?= $return['reviewed_at'] ? date('d M Y, h:i A', strtotime($return['reviewed_at'])) : '—' ?></div>
                        </div>
                        <hr>
                        <div class="text-muted small">Notes</div>
                        <?php if (!empty($return['note'])): ?>
                            <p><?= nl2br(htmlspecialchars($return['note'])) ?></p>
                        <?php else: ?>
                            <p class="text-muted">No notes added.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Return Items Table -->
        <div class="card">
            <div class="card-header"><h3 class="card-title">Returned Items</h3></div>
            <div class="card-body">
                <?php if (empty($return_items)): ?>
                    <div class="text-muted text-center py-4">No items found for this return.</div>
                <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-vcenter">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Product</th>
                                <th>SKU</th>
                                <th>Unit</th>
                                <th class="text-center">Qty</th>
                                <th>Condition</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($return_items as $i => $item): ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td><strong><?= htmlspecialchars($item['product_name'] ?? '—') ?></strong></td>
                                <td class="text-muted"><?= htmlspecialchars($item['sku'] ?? $item['sku_id'] ?? '—') ?></td>
                                <td class="text-muted"><?= htmlspecialchars($item['unit'] ?? '—') ?></td>
                                <td class="text-center"><?= $item['qty'] ?></td>
                                <td>
                                    <?php
                                    $cond_color = match($item['item_condition']) {
                                        'Damaged', 'Leaking', 'Expired' => 'bg-red-lt text-red',
                                        'Unopened - Wrong Item', 'Missing from shipment' => 'bg-yellow-lt text-yellow',
                                        'Crushed' => 'bg-orange-lt text-orange',
                                        default => 'bg-secondary-lt text-secondary'
                                    };
                                    ?>
                                    <span class="badge <?= $cond_color ?>"><?= htmlspecialchars($item['item_condition'] ?? '—') ?></span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?>
            </div>
        </div>

    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    var nav = document.getElementById("nav10");
    if (nav) nav.classList.add("active");
});
</script>

<?php require_once('footer.php'); ?>