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



$query_categories_db = "SELECT * FROM categories_db WHERE status = 'active'";
$categories = mysqli_query($con, $query_categories_db);

if (!$categories) {
    die('Error: ' . mysqli_error($con));
}



$query_products_db = "SELECT p.* , c.category_name, c.icon FROM products_db p LEFT JOIN categories_db c ON c.id = p.category_id";
$all_products = mysqli_query($con, $query_products_db);

if (!$all_products) {
    die('Error: ' . mysqli_error($con));
}


$query_counts = "
SELECT 
    COUNT(*) AS total_count,
    SUM(CASE WHEN p.status = 'active' THEN 1 ELSE 0 END) AS active_count,
    SUM(CASE WHEN p.status = 'inactive' THEN 1 ELSE 0 END) AS inactive_count
FROM products_db p
LEFT JOIN categories_db c ON c.id = p.category_id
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
                <!-- Page pre-title -->
                <div class="page-pretitle">Dashboard</div>
                <h2 class="page-title">Products</h2>
            </div>
            <!-- Page title actions -->
            <div class="col-auto ms-auto d-print-none">
                <div class="btn-list">
                    <a href="#" class="btn btn-primary btn-5 d-none d-sm-inline-block" data-bs-toggle="modal"
                        data-bs-target="#modal-product"> <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            class="icon icon-2">
                            <path d="M12 5l0 14"></path>
                            <path d="M5 12l14 0"></path>
                        </svg>Add Product
                    </a>
                    <a href="#" class="btn btn-primary btn-6 d-sm-none btn-icon" data-bs-toggle="modal"
                        data-bs-target="#modal-product" aria-label="Create new report">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            class="icon icon-2">
                            <path d="M12 5l0 14"></path>
                            <path d="M5 12l14 0"></path>
                        </svg>
                    </a>
                </div>

                <div class="modal modal-blur fade" id="modal-product" tabindex="-1" role="dialog" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <form action="<?= $base_url ?>views/manage_products.php?source=add-product"
                                method="post">

                                <div class="modal-header">
                                    <h5 class="modal-title">Add New Product</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label class="form-label">Product Name</label>
                                        <input type="text" class="form-control" name="product-name" required
                                            placeholder="Enter Product Name">
                                    </div> 
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <div class="mb-3">
                                                <label class="form-label">Category</label>
                                                <select name="category" class="form-select" required>
                                                    <option selected disabled>Select category</option>
                                                    <?php foreach ($categories as $category) { ?>
                                                    <option value="<?= $category['id'] ?>"><?= $category['category_name'] ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="mb-3">
                                                <label class="form-label">SKU</label>
                                                <input type="text" class="form-control " name="skuid" required
                                                    placeholder="SKU" autocomplete="off">
                                            </div>
                                        </div>
                                    </div>


                                    <div class="row">
                                        <div class="col-lg-4">
                                            <div class="mb-3">
                                                <label class="form-label">Size</label>
                                                <input type="number" class="form-control" required name="size" placeholder="0" autocomplete="off">
                                            </div>
                                        </div>
                                        <div class="col-lg-8">
                                            <div class="mb-3">
                                                <label class="form-label">Unit</label>
                                                <select name="unit" class="form-select" required>
                                                    <option selected disabled>Select unit</option>
                                                    <option value="kg">kg</option>
                                                    <option value="gm">gm</option>
                                                    <option value="litre">litre</option>
                                                    <option value="ml">ml</option>
                                                    <option value="pcs">pcs</option>
                                                    <option value="pack">pack</option> 
                                                </select>
                                            </div>
                                        </div> 
                                    </div>

                                    <div class="row"> 
                                        <div class="col-lg-4">
                                            <div class="mb-3">
                                                <label class="form-label">MRP (₹)</label>
                                                <input type="number" class="form-control " required name="mrp" placeholder="0.00" autocomplete="off">
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="mb-3">
                                                <label class="form-label">Dealer Price (₹)</label>
                                                <input type="number" class="form-control "  name="dealer-price" placeholder="0.00" autocomplete="off">
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="mb-3">
                                                <label class="form-label">Plant Price (₹)</label>
                                                <input type="number" class="form-control " name="plant-price" placeholder="0.00" autocomplete="off">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Initial Stock Quantity</label>
                                        <input type="number" class="form-control" name="initial-stock-quantity" 
                                            placeholder="Enter Initial Stock Quantity">
                                    </div> 
                                </div> 
                                <div class="modal-footer">
                                    <a href="#" class="btn btn-link link-secondary btn-3" data-bs-dismiss="modal">
                                        Cancel </a>
                                    <button href="#" class="btn btn-primary btn-5 ms-auto">
                                        Add Product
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
                                <span
                                    class="bg-primary text-white avatar"><!-- Download SVG icon from http://tabler.io/icons/icon/currency-dollar -->
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" class="icon icon-1">
                                        <path d="M6 19m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" />
                                        <path d="M17 19m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" />
                                        <path d="M17 17h-11v-14h-2" />
                                        <path d="M6 5l14 1l-1 7h-13" />
                                    </svg></span>
                            </div>
                            <div class="col">
                                <div class="font-weight-medium"><?= $total  ?></div>
                                <div class="text-secondary">Total Products</div>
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
                                <span
                                    class="bg-green text-white avatar"><!-- Download SVG icon from http://tabler.io/icons/icon/shopping-cart -->
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" class="icon icon-1">
                                        <path d="M6 19m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" />
                                        <path d="M17 19m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" />
                                        <path d="M17 17h-11v-14h-2" />
                                        <path d="M6 5l14 1l-1 7h-13" />
                                    </svg></span>
                            </div>
                            <div class="col">
                                <div class="font-weight-medium"><?= $active  ?></div>
                                <div class="text-secondary">Active Products</div>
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
                                <span
                                    class="bg-red text-white avatar"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" class="icon icon-1">
                                        <path d="M6 19m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" />
                                        <path d="M17 19m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" />
                                        <path d="M17 17h-11v-14h-2" />
                                        <path d="M6 5l14 1l-1 7h-13" />
                                    </svg></span>
                            </div>
                            <div class="col">
                                <div class="font-weight-medium"><?= $inactive ?></div>
                                <div class="text-secondary">Out of Stock</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- <div class="col-md-6 col-xl-4">
                <div class="card card-sm">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-auto">
                                <span
                                    class="bg-yellow text-white avatar"> </span>
                            </div>
                            <div class="col">
                                <div class="font-weight-medium">132 Comments</div>
                                <div class="text-secondary">16 waitings</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div> -->

        </div>




        <div class="text-end">
            <div class="row mb-3"> <div class="col-md-6"></div>
                <div class="col-md-3">
                    <select id="categoryFilter" class="form-select">
                        <option value="">All Categories</option>
                        <?php foreach ($categories as $category) { ?>
                            <option value="<?= $category['category_name'] ?>"> <?= $category['category_name'] ?></option>
                        <?php } ?>
                    </select>
                </div>

                <div class="col-md-3">
                    <select id="stockFilter" class="form-select">
                        <option value="">All Stock</option>
                        <option value="active">Active</option>
                        <option value="inactive">inactive</option>
                        <option value="draft">Draft</option>
                    </select>
                </div>
            </div>
        </div>


        <div class="table-responsive">
            <table id="example" class="table table-striped table-bordered" style="width:100%">
                <thead>
                    <tr>
                        <th text-ce>ID</th>
                        <th>Product Name</th>
                        <th>Category</th>
                        <th>SKU</th>
                        <th>Unit</th>
                        <th>Price</th>
                        <th>Stock Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($all_products as $product) { ?>
               
                    <tr>
                        <td><?= $product['product_id'] ?></td>
                        <td> <i class="<?= $product['icon'] ?> me-2"></i> <?= $product['product_name'] ?></td>
                        <td><?= $product['category_name'] ?></td> 
                        <td><?= $product['sku_id'] ?></td>
                        <td><?= $product['size'] ?> <?= $product['unit'] ?></td>
                        <td>₹<?= $product['mrp'] ?></td>
                        <td class="text-capitalize"><?= $product['status'] ?></td>
                        <td>
                            <a href="<?= $base_url ?>/product/view?product_id=<?= $product['id'] ?>" class="btn btn-sm btn-primary"><i class="ti ti-eye me-1"></i>View</a>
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
            info: true
        });

        // Category filter
        $('#categoryFilter').on('change', function() {
            table.column(2).search(this.value).draw();
        });

        // Stock filter
        $('#stockFilter').on('change', function() {
            table.column(6).search(this.value).draw();
        });
    });
</script>


<script>
    document.addEventListener("DOMContentLoaded", function() {
        var nav = document.getElementById("nav2");
        // var navXa = document.getElementById("nav2a");
        if (nav) nav.classList.add("active");
        // if (navXa) nav2a.classList.add("active-page");
    });
</script>

<?php
require_once('footer.php');
?>