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

$product_id = isset($_GET['product_id']) ? mysqli_real_escape_string($con, $_GET['product_id']) : '';



$query_categories_db = "SELECT * FROM categories_db WHERE status = 'active'";
$categories = mysqli_query($con, $query_categories_db);

if (!$categories) {
    die('Error: ' . mysqli_error($con));
}


$query_products_db = "SELECT  p.*,  c.category_name, c.icon FROM products_db p LEFT JOIN categories_db c ON c.id = p.category_id WHERE p.id = $product_id";
$products = mysqli_query($con, $query_products_db);
$product = mysqli_fetch_assoc($products);

if (!$product) {
    die('Error: ' . mysqli_error($con));
}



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
                <!-- Page pre-title -->
                <div class="page-pretitle">Product</div>
                <h2 class="page-title"><?= $product['product_name'] ?></h2>
            </div>
            <!-- Page title actions -->
            <div class="col-auto ms-auto d-print-none">
                <div class="btn-list">
                    <a href="#" class="btn btn-warning btn-5 d-none d-sm-inline-block" data-bs-toggle="modal"
                        data-bs-target="#modal-edit-product"> <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-highlight"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 19h4l10.5 -10.5a2.828 2.828 0 1 0 -4 -4l-10.5 10.5v4" /><path d="M12.5 5.5l4 4" /><path d="M4.5 13.5l4 4" /><path d="M21 15v4h-8l4 -4l4 0" /></svg>Edit
                    </a>
                    <a href="#" class="btn btn-warning btn-6 d-sm-none btn-icon" data-bs-toggle="modal"
                        data-bs-target="#modal-edit-product" aria-label="Create new report"> <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-highlight"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 19h4l10.5 -10.5a2.828 2.828 0 1 0 -4 -4l-10.5 10.5v4" /><path d="M12.5 5.5l4 4" /><path d="M4.5 13.5l4 4" /><path d="M21 15v4h-8l4 -4l4 0" /></svg>
                    </a>
 
                                                   
                    <a type="button" data-href="<?= $base_url ?>views/manage_products.php?source=delete-product&product_id=<?= $product['id'] ?>"  class="btn btn-danger btn-5 d-none d-sm-inline-block delete-btn" ><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-trash"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 7l16 0" /><path d="M10 11l0 6" /><path d="M14 11l0 6" /><path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" /><path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" /></svg>Delete</a>
                </div>

                <div class="modal modal-blur fade" id="modal-edit-product" tabindex="-1" role="dialog" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <form action="<?= $base_url ?>views/manage_products.php?source=edit-product&product_id=<?= $product['id'] ?>" method="post">

                                <div class="modal-header">
                                    <h5 class="modal-title">Add New Product</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label class="form-label">Product Name</label>
                                        <input type="text" class="form-control" name="product-name" value="<?= $product['product_name'] ?>"required
                                            placeholder="Enter Product Name">
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <div class="mb-3">
                                                <label class="form-label">Category</label>
                                                <select name="category" class="form-select">
                                                    <option selected disabled>Select category</option>
                                                    <?php foreach ($categories as $category) { ?>
                                                        <option <?= ($product['category_id'] == $category['id']) ? 'selected' : '' ?> value="<?= $category['id'] ?>"> <?= $category['category_name'] ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="mb-3">
                                                <label class="form-label">SKU</label>
                                                <input type="text" class="form-control " name="skuid" placeholder="SKU" value="<?= $product['sku_id'] ?>"
                                                    autocomplete="off">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-4">
                                            <div class="mb-3">
                                                <label class="form-label">Size</label>
                                                <input type="number" class="form-control" name="size" placeholder="0" value="<?= $product['size'] ?>"
                                                    autocomplete="off">
                                            </div>
                                        </div>
                                        <div class="col-lg-8">
                                            <div class="mb-3">
                                                <label class="form-label">Unit</label>
                                                <select name="unit" class="form-select">
                                                    <option selected disabled>Select unit</option>
                                                    <option <?= ($product['unit'] == 'kg') ? 'selected' : '' ?> value="kg">kg</option>
                                                    <option <?= ($product['unit'] == 'gm') ? 'selected' : '' ?> value="gm">gm</option>
                                                    <option <?= ($product['unit'] == 'litre') ? 'selected' : '' ?> value="litre">litre</option>
                                                    <option <?= ($product['unit'] == 'ml') ? 'selected' : '' ?> value="ml">ml</option>
                                                    <option <?= ($product['unit'] == 'pcs') ? 'selected' : '' ?> value="pcs">pcs</option>
                                                    <option <?= ($product['unit'] == 'pack') ? 'selected' : '' ?> value="pack">pack</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-lg-4">
                                            <div class="mb-3">
                                                <label class="form-label">MRP (₹)</label>
                                                <input type="number" class="form-control " name="mrp" placeholder="0.00" value="<?= $product['mrp'] ?>"
                                                    autocomplete="off">
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="mb-3">
                                                <label class="form-label">Dealer Price (₹)</label>
                                                <input type="number" class="form-control " name="dealer-price" value="<?= $product['dealer_price'] ?>"
                                                    placeholder="0.00" autocomplete="off">
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="mb-3">
                                                <label class="form-label">Plant Price (₹)</label>
                                                <input type="number" class="form-control " name="plant-price" value="<?= $product['plant_price'] ?>"
                                                    placeholder="0.00" autocomplete="off">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-lg-8">
                                    <div class="mb-3">
                                        <label class="form-label">Initial Stock Quantity</label>
                                        <input type="number" class="form-control" name="initial-stock-quantity" value="<?= $product['stock_quantity'] ?>"
                                            placeholder="Enter Initial Stock Quantity">
                                    </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="mb-3">
                                                <label class="form-label">Status</label>
                                                <select name="status" class="form-select">
                                                    <option <?= ($product['status'] == 'active') ? 'selected' : '' ?> value="active">Active</option>
                                                    <option <?= ($product['status'] == 'inactive') ? 'selected' : '' ?> value="inactive">Inactive</option>
                                                    <option <?= ($product['status'] == 'draft') ? 'selected' : '' ?> value="draft">Draft</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    
                                </div>
                                <div class="modal-footer">
                                    <a href="#" class="btn btn-link link-secondary btn-3" data-bs-dismiss="modal">
                                        Cancel </a>
                                    <button href="#" class="btn btn-warning btn-5 ms-auto">
                                        Update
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


            <div class="col-md-6 col-xl-3">
                <div class="card card-sm">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-auto">
                                <span class="bg-primary text-white avatar">
                                    <i class="<?= $product['icon'] ?>"></i>
                                </span>
                            </div>
                            <div class="col">
                                <div class="font-weight-medium mb-2">Category</div>
                                <div class="text-secondary fs-2 fw-bold"><?= $product['category_name'] ?></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="card card-sm">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-auto">
                                <span class="bg-green text-white avatar"> 
                                    <i class="ti ti-weight"></i>
                                </span>
                            </div>
                            <div class="col">
                                <div class="font-weight-medium mb-2">Unit Size</div>
                                <div class="text-secondary fs-2 fw-bold"><?= $product['size'] ?> <?= $product['unit'] ?></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="card card-sm">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-auto">
                                <span
                                    class="bg-red text-white avatar"><i class="ti ti-currency-rupee"></i></span>
                            </div>
                            <div class="col">
                                <div class="font-weight-medium mb-2">MRP</div>
                                <div class="text-secondary fs-2 fw-bold">₹<?= $product['mrp'] ?></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="card card-sm">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-auto">
                                <span
                                    class="bg-yellow text-white avatar"><i class="ti ti-progress"></i></span>
                            </div>
                            <div class="col">
                                <div class="font-weight-medium mb-2">Stock Status</div>
                                <div class="text-uppercase text-secondary fs-2 fw-bold"><?= $product['status'] ?></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>





        <div class="row row-cards"> 
            <div class="col-6">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Product Information</h3>
                    </div>
                    <div class="card-body">
                        <dl class="row">
                            <dt class="col-5 mb-3 fs-4">Product ID:</dt>
                            <dd class="col-7  fs-4 text-end"><?= $product['product_id'] ?></dd>
                            <dt class="col-5 mb-3 fs-4">SKU:</dt>
                            <dd class="col-7  fs-4 text-end"><?= $product['sku_id'] ?></dd>
                            <dt class="col-5 mb-3 fs-4">Category:</dt>
                            <dd class="col-7  fs-4 text-end"><?= $product['category_name'] ?></dd>
                            <dt class="col-5 mb-3 fs-4">Unit:</dt>
                            <dd class="col-7  fs-4 text-end"><?= $product['unit'] ?></dd>
                            <dt class="col-5 mb-3 fs-4">Created Date:</dt>
                            <dd class="col-7  fs-4 text-end"><?= $product['created_at'] ?></dd>
                        </dl>
                    </div>
                </div>
            </div>

            <div class="col-6">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Pricing Details</h3>
                    </div>
                    <div class="card-body">
                        <dl class="row">
                            <dt class="col-5 mb-3 fs-4">MRP:</dt>
                            <dd class="col-7  fs-4 text-end">₹<?= $product['mrp'] ?>.00</dd>
                            <dt class="col-5 mb-3 fs-4">Dealer Price:</dt>
                            <dd class="col-7  fs-4 text-end">₹<?= $product['dealer_price'] ?>.00</dd>
                            <dt class="col-5 mb-3 fs-4">Plant Price:</dt>
                            <dd class="col-7  fs-4 text-end">₹<?= $product['plant_price'] ?>.00</dd>
                             
                        </dl>
                    </div>
                </div>
            </div>


            <div class="col-6">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Stock Information</h3>
                    </div>
                    <div class="card-body">
                        <dl class="row">
                            <dt class="col-5 mb-3 fs-4">Total Quantity:</dt>
                            <dd class="col-7  fs-4 text-end"><?= $product['stock_quantity'] ?></dd>
                            <dt class="col-5 mb-3 fs-4">Current Quantity:</dt>
                            <dd class="col-7  fs-4 text-end">-</dd>
                            <dt class="col-5 mb-3 fs-4">Stock Status:</dt>
                            <dd class="col-7  fs-4 text-end"><?= $product['status'] ?></dd> 
                        </dl>
                    </div>
                </div>
            </div>

            <div class="col-6">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Recent Activity</h3>
                    </div>
                    <div class="card-body">
                        <div class="row">
                          <div class="col-auto"> <div class="badge bg-primary"></div>
                          </div>
                          <div class="col">
                            <div class="text-truncate"><strong>Maryjo Lebarree</strong> liked your photo.</div>
                            <div class="text-secondary">now</div>
                          </div>
                        </div>
                    </div>
                </div>
            </div>


        </div>
















    </div>
</div>


<script>
    document.addEventListener("DOMContentLoaded", function () {
        document.querySelectorAll(".delete-btn").forEach(function (btn) {
            btn.addEventListener("click", function (e) {
                e.preventDefault();

                let deleteUrl = this.getAttribute("data-href");

                Swal.fire({
                    title: "Are you sure?",
                    text: "This item will be permanently deleted!",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#d33",
                    cancelButtonColor: "#3085d6",
                    confirmButtonText: "Yes, Delete",
                    cancelButtonText: "Cancel"
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = deleteUrl;
                    }
                });
            });
        });
    });
</script>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        var nav = document.getElementById("nav2");
        // var navXa = document.getElementById("nav2a");
        if (nav) nav.classList.add("active");
        // if (navXa) nav2a.classList.add("active-page");
    });
</script>

<?php
require_once('footer.php');
?>