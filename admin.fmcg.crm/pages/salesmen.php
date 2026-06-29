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

// Fetch all salesmen from database
$query_salesmen = "SELECT * FROM salesmen_db ORDER BY id DESC";
$result_salesmen = mysqli_query($con, $query_salesmen);

if (!$result_salesmen) {
    die('Error: ' . mysqli_error($con));
}

// Calculate counts
$query_counts = "
SELECT 
    COUNT(*) AS total_count,
    SUM(CASE WHEN status = 'active' THEN 1 ELSE 0 END) AS active_count,
    SUM(CASE WHEN status = 'inactive' THEN 1 ELSE 0 END) AS inactive_count
FROM salesmen_db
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
                <h2 class="page-title">Salesmen</h2>
            </div>
            <div class="col-auto ms-auto d-print-none">
                <div class="btn-list">
                    <a href="#" class="btn btn-primary btn-5 d-none d-sm-inline-block" data-bs-toggle="modal"
                        data-bs-target="#modal-salesman">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            class="icon icon-2">
                            <path d="M12 5l0 14"></path>
                            <path d="M5 12l14 0"></path>
                        </svg>Add Salesman
                    </a>
                    <a href="#" class="btn btn-primary btn-6 d-sm-none btn-icon" data-bs-toggle="modal"
                        data-bs-target="#modal-salesman" aria-label="Create new report">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            class="icon icon-2">
                            <path d="M12 5l0 14"></path>
                            <path d="M5 12l14 0"></path>
                        </svg>
                    </a>
                </div>

                <div class="modal modal-blur fade" id="modal-salesman" tabindex="-1" role="dialog" aria-hidden="true">
                    <div class="modal-dialog modal-lg" role="document">
                        <div class="modal-content">
                            <form action="<?= $base_url ?>views/manage_salesmen.php?source=add-salesman" method="post">
                                <div class="modal-header">
                                    <h5 class="modal-title">Add New Salesman</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
<!--                                     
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
                                    </div> -->
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <div class="mb-3">
                                        <label class="form-label">Full Name</label>
                                        <input type="text" class="form-control" name="salesman_name" required
                                            placeholder="Enter Full Name">
                                    </div>
                                            <!-- <div class="mb-3">
                                                <label class="form-label">Employee ID</label>
                                                <input type="text" class="form-control" name="employee_id" required
                                                    placeholder="Enter Employee ID">
                                            </div> -->
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="mb-3">
                                                <label class="form-label">Contact Number</label>
                                                <input type="text" class="form-control" name="contact_number" required
                                                    placeholder="Enter Contact Number">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <div class="mb-3">
                                                <label class="form-label">Email Address</label>
                                                <input type="email" class="form-control" name="email" required
                                                    placeholder="Email Address" autocomplete="off">
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="mb-3">
                                                <label class="form-label">Location</label>
                                                <input type="text" class="form-control" name="location" required
                                                    placeholder="Enter Location / Area">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <div class="mb-3">
                                                <label class="form-label">Joining Date</label>
                                                <input type="date" class="form-control" name="joining_date" required>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="mb-3">
                                                <label class="form-label">Monthly Target (₹)</label>
                                                <input type="number" class="form-control" name="target_amount" required
                                                    placeholder="Enter Monthly Target (₹)">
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
                                        Add Salesman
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
                                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                                        <circle cx="9" cy="7" r="4" />
                                        <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                                        <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                                    </svg>
                                </span>
                            </div>
                            <div class="col">
                                <div class="font-weight-medium"><?= $total ?></div>
                                <div class="text-secondary">Total Salesmen</div>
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
                                <div class="text-secondary">Active Salesmen</div>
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
                                <div class="text-secondary">Inactive Salesmen</div>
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
                        <th>Salesman ID</th>
                        <th>Salesman Name</th>
                        <!-- <th>Employee ID</th> -->
                        <!-- <th>Username</th> -->
                        <th>Location</th>
                        <th>Contact</th>
                        <th>Target</th>
                        <th>Achieved</th>
                        <th>Performance</th>
                        <th>Status</th>
                        <!-- <th>Actions</th> -->
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    mysqli_data_seek($result_salesmen, 0);
                    while($salesman = mysqli_fetch_assoc($result_salesmen)) { 
                        // Format amounts
                        $target = '₹' . number_format($salesman['target_amount'], 0);
                        $achieved = '₹' . number_format($salesman['achieved_amount'], 0);
                        
                        // Calculate performance percentage
                        $performance = 0;
                        if ($salesman['target_amount'] > 0) {
                            $performance = ($salesman['achieved_amount'] / $salesman['target_amount']) * 100;
                        }
                        
                        $performance_text_class = 'text-secondary';
                        if ($performance >= 100) $performance_text_class = 'text-success fw-bold';
                        elseif ($performance >= 80) $performance_text_class = 'text-info fw-bold';
                        elseif ($performance >= 60) $performance_text_class = 'text-warning fw-bold';
                        else $performance_text_class = 'text-danger fw-bold';
                        
                        // Status text class
                        $status_text_class = $salesman['status'] == 'active' ? 'text-success fw-bold' : 'text-danger fw-bold';
                        $status_text = ucfirst($salesman['status']);
                    ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($salesman['salesman_id']) ?></strong></td>
                        <td>
                            <div class="fw-bold"><?= htmlspecialchars($salesman['salesman_name']) ?></div>
                            <div class="text-secondary"><small><?= htmlspecialchars($salesman['email']) ?></small></div>
                        </td>
                       
                   
                        <td><?= htmlspecialchars($salesman['location']) ?></td>
                        <td>
                            <a href="tel:<?= $salesman['contact_number'] ?>" class="text-decoration-none">
                                <i class="ti ti-phone me-1"></i><?= htmlspecialchars($salesman['contact_number']) ?>
                            </a>
                        </td>
                        <td><strong><?= $target ?></strong></td>
                        <td><strong><?= $achieved ?></strong></td>
                        <td>
                            <span class="<?= $performance_text_class ?>">
                                <?= number_format($performance, 1) ?>%
                            </span>
                        </td>
                        <td>
                            <span class="<?= $status_text_class ?>"><?= $status_text ?></span>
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

    function confirmDelete(salesmanId, salesmanName) {
        Swal.fire({
            title: 'Are you sure?',
            html: `You want to delete salesman <strong>${salesmanName}</strong>?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = '<?= $base_url ?>views/manage_salesmen.php?source=delete-salesman&salesman_id=' + salesmanId;
            }
        });
    }
</script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        var nav = document.getElementById("nav6");
        if (nav) nav.classList.add("active");
    });
</script>

<?php
require_once('footer.php');
?>