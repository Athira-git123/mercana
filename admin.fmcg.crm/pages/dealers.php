<?php
require_once('header.php');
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

$author = $_SESSION['name'];

// Fetch products for agreement selection
$query_products = "SELECT * FROM products_db WHERE status = 'active'";
$all_products = mysqli_query($con, $query_products);

if (!$all_products) {
    die('Error: ' . mysqli_error($con));
}

// Fetch all dealers from database
$query_dealers = "SELECT * FROM dealers_db ORDER BY id DESC";
$result_dealers = mysqli_query($con, $query_dealers);

if (!$result_dealers) {
    die('Error: ' . mysqli_error($con));
}

// Calculate counts
$query_counts = "
SELECT 
    COUNT(*) AS total_count,
    SUM(CASE WHEN status = 'active' THEN 1 ELSE 0 END) AS active_count,
    SUM(CASE WHEN status = 'inactive' THEN 1 ELSE 0 END) AS inactive_count
FROM dealers_db
";

$result = mysqli_query($con, $query_counts);
$counts = mysqli_fetch_assoc($result);

$total     = $counts['total_count'];
$active    = $counts['active_count'];
$inactive  = $counts['inactive_count'];

?>

<?php if ($saved_success !== "") { ?>
    <script>
        Swal.fire({
            title: 'Success!',
            text: '<?= $saved_success ?>',
            icon: 'success',
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
        });
    </script>
<?php } ?>
<?php if ($error_success !== "") { ?>
    <script>
        Swal.fire({
            title: 'Error!',
            text: '<?= $error_success ?>',
            icon: 'error',
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true
        });
    </script>
<?php } ?>

<!-- BEGIN PAGE HEADER -->
<div class="page-header d-print-none" aria-label="Page header">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Dashboard</div>
                <h2 class="page-title">Dealers</h2>
            </div>
            <div class="col-auto ms-auto d-print-none">
                <div class="btn-list">
                    <a href="#" class="btn btn-primary btn-5 d-none d-sm-inline-block" data-bs-toggle="modal"
                        data-bs-target="#modal-dealer">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            class="icon icon-2">
                            <path d="M12 5l0 14"></path>
                            <path d="M5 12l14 0"></path>
                        </svg>Add Dealer
                    </a>
                    <a href="#" class="btn btn-primary btn-6 d-sm-none btn-icon" data-bs-toggle="modal"
                        data-bs-target="#modal-dealer" aria-label="Create new report">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            class="icon icon-2">
                            <path d="M12 5l0 14"></path>
                            <path d="M5 12l14 0"></path>
                        </svg>
                    </a>
                </div>

                <div class="modal modal-blur fade" id="modal-dealer" tabindex="-1" role="dialog" aria-hidden="true">
                    <div class="modal-dialog modal-lg" role="document">
                        <div class="modal-content">
                            <form action="<?= $base_url ?>views/manage_dealers.php?source=add-dealer" method="post">
                                <div class="modal-header">
                                    <h5 class="modal-title">Add New Dealer</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label class="form-label">Dealer/Company Name</label>
                                        <input type="text" class="form-control" name="dealer_name" required
                                            placeholder="Enter Dealer/Company Name">
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <div class="mb-3">
                                                <label class="form-label">Username</label>
                                                <input type="text" class="form-control" name="username" required
                                                    placeholder="Enter Username">
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="mb-3">
                                                <label class="form-label">Password</label>
                                                <input type="password" class="form-control" name="password" required
                                                    placeholder="Enter Password">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <div class="mb-3">
                                                <label class="form-label">Contact Number</label>
                                                <input type="text" class="form-control" name="contact_number" required
                                                    placeholder="Enter Contact Number">
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="mb-3">
                                                <label class="form-label">Email Address</label>
                                                <input type="email" class="form-control" name="email" required
                                                    placeholder="Email Address" autocomplete="off">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <div class="mb-3">
                                                <label class="form-label">Location</label>
                                                <input type="text" class="form-control" name="location" required
                                                    placeholder="Enter Location / Area">
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="mb-3">
                                                <label class="form-label">Credit Limit (₹)</label>
                                                <input type="number" class="form-control" name="credit_limit" required
                                                    placeholder="Enter Credit Limit (₹)">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="mb-3">
                                            <label class="form-label">Agreement Products</label>
                                            <div class="form-selectgroup">
                                                <?php 
                                                mysqli_data_seek($all_products, 0);
                                                foreach ($all_products as $product) { 
                                                ?>
                                                <label class="form-selectgroup-item">
                                                    <input type="checkbox" name="products[]" value="<?= $product['id'] ?>" class="form-selectgroup-input">
<span class="form-selectgroup-label"><?= $product['product_name'] ?></span>
                                                </label> 
                                                <?php } ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Full Address</label>
                                        <textarea class="form-control" name="full_address" rows="3"
                                            placeholder="Enter Full Address"></textarea>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <a href="#" class="btn btn-link link-secondary btn-3" data-bs-dismiss="modal">
                                        Cancel
                                    </a>
                                    <button type="submit" class="btn btn-primary btn-5 ms-auto">
                                        Add Dealer
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">

        <div class="row row-cards mb-3">
            <div class="col-md-6 col-xl-4">
                <div class="card card-sm">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-auto">
                                <span class="bg-primary text-white avatar">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" class="icon icon-1">
                                        <path d="M9 7m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0" />
                                        <path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" />
                                        <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                                        <path d="M21 21v-2a4 4 0 0 0 -3 -3.85" />
                                    </svg>
                                </span>
                            </div>
                            <div class="col">
                                <div class="font-weight-medium"><?= $total ?></div>
                                <div class="text-secondary">Total Dealers</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl-4">
                <div class="card card-sm">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-auto">
                                <span class="bg-green text-white avatar">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" class="icon icon-1">
                                        <path d="M5 12l5 5l10 -10" />
                                    </svg>
                                </span>
                            </div>
                            <div class="col">
                                <div class="font-weight-medium"><?= $active ?></div>
                                <div class="text-secondary">Active Dealers</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl-4">
                <div class="card card-sm">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-auto">
                                <span class="bg-red text-white avatar">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" class="icon icon-1">
                                        <path d="M18 6l-12 12" />
                                        <path d="M6 6l12 12" />
                                    </svg>
                                </span>
                            </div>
                            <div class="col">
                                <div class="font-weight-medium"><?= $inactive ?></div>
                                <div class="text-secondary">Inactive Dealers</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table id="example" class="table table-striped table-bordered" style="width:100%">
                <thead>
                    <tr>
                        <th>Dealer ID</th>
                        <th>Dealer Name</th>
                        <th>Username</th>
                        <th>Location</th>
                        <th>Contact</th>
                        <th>Credit Limit</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    mysqli_data_seek($result_dealers, 0);
                    while($dealer = mysqli_fetch_assoc($result_dealers)) { 
                        // Format credit limit
                        $credit_limit = '₹' . number_format($dealer['credit_limit'], 2);
                        
                        // Status text color
                        $status_color = $dealer['status'] == 'active' ? 'text-success' : 'text-danger';
                        $status_text = ucfirst($dealer['status']);
                    ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($dealer['dealer_id']) ?></strong></td>
                        <td>
                            <div class="fw-bold"><?= htmlspecialchars($dealer['dealer_name']) ?></div>
                            <div class="text-secondary"><small><?= htmlspecialchars($dealer['email']) ?></small></div>
                        </td>
                        <td><?= htmlspecialchars($dealer['username']) ?></td>
                        <td><?= htmlspecialchars($dealer['location']) ?></td>
                        <td>
                            <a href="tel:<?= $dealer['contact_number'] ?>" class="text-decoration-none">
                                <i class="ti ti-phone me-1"></i><?= htmlspecialchars($dealer['contact_number']) ?>
                            </a>
                        </td>
                        <td><strong><?= $credit_limit ?></strong></td>
                        <td>
                            <span class="fw-bold <?= $status_color ?>"><?= $status_text ?></span>
                        </td>
                        <td>
                            <div class="btn-group" role="group">
                                <a  href="<?= $base_url ?>dealer/view?dealer_id=<?= $dealer['id'] ?>"
                                    class="btn btn-sm btn-primary" title="View">
                                    <i class="ti ti-eye"></i> View
                                </a>
                                
                            </div>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>

    </div>
</div>

<script>
    $(document).ready(function() {
        var table = $('#example').DataTable({
            pageLength: 10,
            lengthChange: true,
            ordering: true,
            info: true,
            order: [[0, 'desc']]
        });
    });

    function confirmDelete(dealerId, dealerName) {
        Swal.fire({
            title: 'Are you sure?',
            html: `You want to delete dealer <strong>${dealerName}</strong>?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = '<?= $base_url ?>views/manage_dealers.php?source=delete-dealer&dealer_id=' + dealerId;
            }
        });
    }
</script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        var nav = document.getElementById("nav5");
        if (nav) nav.classList.add("active");
    });
</script>

<?php
require_once('footer.php');
?>