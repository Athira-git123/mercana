<?php

require_once(__DIR__ . '/../config/db.php');

// Ensure session is started before reading session variables
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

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

$base_url = 'http://localhost/admin.fmcg.crm/';
$author   = $_SESSION['name'] ?? '';

// Indian states list
$indian_states = [
    'Andhra Pradesh', 'Arunachal Pradesh', 'Assam', 'Bihar', 'Chhattisgarh',
    'Goa', 'Gujarat', 'Haryana', 'Himachal Pradesh', 'Jharkhand',
    'Karnataka', 'Kerala', 'Madhya Pradesh', 'Maharashtra', 'Manipur',
    'Meghalaya', 'Mizoram', 'Nagaland', 'Odisha', 'Punjab',
    'Rajasthan', 'Sikkim', 'Tamil Nadu', 'Telangana', 'Tripura',
    'Uttar Pradesh', 'Uttarakhand', 'West Bengal',
    'Andaman and Nicobar Islands', 'Chandigarh', 'Dadra and Nagar Haveli',
    'Daman and Diu', 'Delhi', 'Jammu and Kashmir', 'Ladakh',
    'Lakshadweep', 'Puducherry'
];

// Fetch all plants from DB
$all_plants = [];
$result = $con->query("SELECT * FROM plants ORDER BY id DESC");
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        // Combine city and state for location display
        $row['location'] = $row['city'] . ', ' . $row['state'];
        $all_plants[] = $row;
    }
}

// Calculate counts
$total    = count($all_plants);
$active   = count(array_filter($all_plants, fn($p) => $p['status'] == 'active'));
$inactive = count(array_filter($all_plants, fn($p) => $p['status'] == 'inactive'));

?>

<!DOCTYPE html>
<html>
<?php require_once(__DIR__ . '/../pages/header.php'); ?>
<body>

<?php if ($saved_success !== "") { ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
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
        });
    </script>
<?php } ?>

<?php if ($error_success !== "") { ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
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
        });
    </script>
<?php } ?>

<!-- PAGE HEADER -->
<div class="page-header d-print-none" aria-label="Page header">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Dashboard</div>
                <h2 class="page-title">Plants</h2>
            </div>
            <div class="col-auto ms-auto d-print-none">
                <div class="btn-list">
                    <a href="#" class="btn btn-primary btn-5 d-none d-sm-inline-block" data-bs-toggle="modal"
                        data-bs-target="#modal-plant">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            class="icon icon-2">
                            <path d="M12 5l0 14"></path>
                            <path d="M5 12l14 0"></path>
                        </svg>Add Plant
                    </a>
                    <a href="#" class="btn btn-primary btn-6 d-sm-none btn-icon" data-bs-toggle="modal"
                        data-bs-target="#modal-plant" aria-label="Add Plant">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            class="icon icon-2">
                            <path d="M12 5l0 14"></path>
                            <path d="M5 12l14 0"></path>
                        </svg>
                    </a>
                </div>

                <!-- Add Plant Modal -->
                <div class="modal modal-blur fade" id="modal-plant" tabindex="-1" role="dialog" aria-hidden="true">
                    <div class="modal-dialog modal-lg" role="document">
                        <div class="modal-content">
                            <form action="<?= $base_url ?>views/manage_plants.php?source=add-plant" method="post">
                                <div class="modal-header">
                                    <h5 class="modal-title">Add New Plant</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <div class="modal-body">

                                    <div class="mb-3">
                                        <label class="form-label">Plant Name</label>
                                        <input type="text" class="form-control" name="plant_name" required
                                            placeholder="e.g., Plant G - Pune">
                                    </div>

                                    <div class="row">
                                        <div class="col-lg-6">
                                            <div class="mb-3">
                                                <label class="form-label">City</label>
                                                <input type="text" class="form-control" name="city" required
                                                    placeholder="Enter city">
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="mb-3">
                                                <label class="form-label">State</label>
                                                <select class="form-select" name="state" required>
                                                    <option value="">Select state</option>
                                                    <?php foreach ($indian_states as $state) { ?>
                                                    <option value="<?= $state ?>"><?= $state ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <p class="text-muted small mb-3">Plant Administrator</p>

                                    <div class="mb-3">
                                        <label class="form-label">Admin Name</label>
                                        <input type="text" class="form-control" name="admin_name" required
                                            placeholder="Enter admin name">
                                    </div>

                                    <div class="row">
                                        <div class="col-lg-6">
                                            <div class="mb-3">
                                                <label class="form-label">Contact Number</label>
                                                <input type="text" class="form-control" name="contact_number" required
                                                    placeholder="+91 98765 43210">
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="mb-3">
                                                <label class="form-label">Email Address</label>
                                                <input type="email" class="form-control" name="email" required
                                                    placeholder="admin@example.com" autocomplete="off">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Production Capacity (Units/Month)</label>
                                        <input type="number" class="form-control" name="capacity"
                                            placeholder="100000">
                                    </div>

                                </div>
                                <div class="modal-footer">
                                    <a href="#" class="btn btn-link link-secondary btn-3" data-bs-dismiss="modal">
                                        Cancel
                                    </a>
                                    <button type="submit" class="btn btn-primary btn-5 ms-auto">
                                        Add Plant
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <!-- End Modal -->

            </div>
        </div>
    </div>
</div>

<!-- PAGE BODY -->
<div class="page-body">
    <div class="container-xl">

        <!-- Stat Cards -->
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
                                        <path d="M3 21l18 0" /><path d="M3 10l18 0" /><path d="M5 6l7 -3l7 3" />
                                        <path d="M4 10l0 11" /><path d="M20 10l0 11" /><path d="M8 14l0 3" />
                                        <path d="M12 14l0 3" /><path d="M16 14l0 3" />
                                    </svg>
                                </span>
                            </div>
                            <div class="col">
                                <div class="font-weight-medium"><?= $total ?></div>
                                <div class="text-secondary">Total Plants</div>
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
                                <div class="text-secondary">Active Plants</div>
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
                                        <path d="M18 6l-12 12" /><path d="M6 6l12 12" />
                                    </svg>
                                </span>
                            </div>
                            <div class="col">
                                <div class="font-weight-medium"><?= $inactive ?></div>
                                <div class="text-secondary">Inactive Plants</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- DataTable -->
        <div class="table-responsive">
            <table id="example" class="table table-striped table-bordered" style="width:100%">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Plant Code</th>
                        <th>Plant Name</th>
                        <th>Admin Name</th>
                        <th>Location</th>
                        <th>Contact</th>
                        <th>Capacity</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($all_plants as $plant) {
                        $status_color = $plant['status'] == 'active' ? 'text-success fw-bold' : 'text-danger fw-bold';
                        $status_text  = ucfirst($plant['status']);
                    ?>
                    <tr>
                        <td><?= $plant['id'] ?></td>
                        <td><span class="badge bg-blue-lt"><?= htmlspecialchars($plant['plant_id_code']) ?></span></td>
                        <td><div class="fw-bold"><?= htmlspecialchars($plant['plant_name']) ?></div></td>
                        <td><?= htmlspecialchars($plant['admin_name']) ?></td>
                        <td><?= htmlspecialchars($plant['location']) ?></td>
                        <td>
                            <a href="tel:<?= $plant['admin_contact'] ?>" class="text-decoration-none">
                                <i class="ti ti-phone me-1"></i><?= htmlspecialchars($plant['admin_contact']) ?>
                            </a>
                        </td>
                        <td><?= number_format($plant['production_capacity']) ?> u/mo</td>
                        <td><span class="<?= $status_color ?>"><?= $status_text ?></span></td>
                        <td>
                            <a href="<?= $base_url ?>plant/view?plant_id=<?= $plant['id'] ?>"
                                class="btn btn-sm btn-primary">
                                <i class="ti ti-eye me-1"></i>View
                            </a>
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
        $('#example').DataTable({
            pageLength: 10,
            lengthChange: true,
            ordering: true,
            info: true,
            order: [[0, 'desc']]
        });
    });
</script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        var nav = document.getElementById("nav7");
        if (nav) nav.classList.add("active");
    });
</script>

<?php require_once(__DIR__ . '/../pages/footer.php'); ?>
</body>
</html>