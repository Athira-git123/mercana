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


$query_categories = "SELECT * FROM categories_db";
$categories = mysqli_query($con, $query_categories);




?>



<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>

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
                <h2 class="page-title">Categories</h2>
            </div>
            <!-- Page title actions -->
            <div class="col-auto ms-auto d-print-none">
                <div class="btn-list">
                    <a href="#" class="btn btn-primary btn-5 d-none d-sm-inline-block" data-bs-toggle="modal"
                        data-bs-target="#modal-categories">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            class="icon icon-2">
                            <path d="M12 5l0 14"></path>
                            <path d="M5 12l14 0"></path>
                        </svg>
                        Add Categories
                    </a>
                    <a href="#" class="btn btn-primary btn-6 d-sm-none btn-icon" data-bs-toggle="modal"
                        data-bs-target="#modal-categories" aria-label="Create new report">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            class="icon icon-2">
                            <path d="M12 5l0 14"></path>
                            <path d="M5 12l14 0"></path>
                        </svg>
                    </a>
                </div>

                <div class="modal modal-blur fade" id="modal-categories" tabindex="-1" role="dialog" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <form action="<?= $base_url ?>views/manage_categories.php?source=add-category"
                                method="post">

                                <div class="modal-header">
                                    <h5 class="modal-title">Add New Category</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label class="form-label">Category Name</label>
                                        <input type="text" class="form-control" name="category-name"
                                            placeholder="Enter Category Name">
                                    </div>


                                    <div class="mb-3">
                                        <label class="form-label">Select Icon</label>

                                        <div class="form-selectgroup">


                                            <label class="form-selectgroup-item">
                                                <input type="radio" name="icons" value="fa-solid fa-bowl-rice"
                                                    class="form-selectgroup-input">
                                                <span class="form-selectgroup-label fs-3" title="Rice / Staples">
                                                    <i class="fa-solid fa-bowl-rice"></i>
                                                </span>
                                            </label>

                                            <label class="form-selectgroup-item">
                                                <input type="radio" name="icons" value="fa-solid fa-wheat-awn"
                                                    class="form-selectgroup-input">
                                                <span class="form-selectgroup-label fs-3" title="Grains / Cereals">
                                                    <i class="fa-solid fa-wheat-awn"></i>
                                                </span>
                                            </label>

                                            <label class="form-selectgroup-item">
                                                <input type="radio" name="icons" value="fa-solid fa-bread-slice"
                                                    class="form-selectgroup-input">
                                                <span class="form-selectgroup-label fs-3" title="Bread / Bakery">
                                                    <i class="fa-solid fa-bread-slice"></i>
                                                </span>
                                            </label>

                                            <label class="form-selectgroup-item">
                                                <input type="radio" name="icons" value="fa-solid fa-burger"
                                                    class="form-selectgroup-input">
                                                <span class="form-selectgroup-label fs-3" title="Bakery / Fast Food">
                                                    <i class="fa-solid fa-burger"></i>
                                                </span>
                                            </label>

                                            <label class="form-selectgroup-item">
                                                <input type="radio" name="icons" value="fa-solid fa-bowl-food"
                                                    class="form-selectgroup-input">
                                                <span class="form-selectgroup-label fs-3" title="Instant Food">
                                                    <i class="fa-solid fa-bowl-food"></i>
                                                </span>
                                            </label>

                                            <label class="form-selectgroup-item">
                                                <input type="radio" name="icons" value="fa-solid fa-cookie-bite"
                                                    class="form-selectgroup-input">
                                                <span class="form-selectgroup-label fs-3" title="Snacks / Biscuits">
                                                    <i class="fa-solid fa-cookie-bite"></i>
                                                </span>
                                            </label>

                                            <label class="form-selectgroup-item">
                                                <input type="radio" name="icons" value="fa-solid fa-candy-cane"
                                                    class="form-selectgroup-input">
                                                <span class="form-selectgroup-label fs-3" title="Sweets / Candy">
                                                    <i class="fa-solid fa-candy-cane"></i>
                                                </span>
                                            </label>

                                            <!-- DAIRY & BEVERAGES -->
                                            <label class="form-selectgroup-item">
                                                <input type="radio" name="icons" value="fa-solid fa-glass-water"
                                                    class="form-selectgroup-input">
                                                <span class="form-selectgroup-label fs-3" title="Milk / Dairy">
                                                    <i class="fa-solid fa-glass-water"></i>
                                                </span>
                                            </label>

                                            <label class="form-selectgroup-item">
                                                <input type="radio" name="icons" value="fa-solid fa-mug-hot"
                                                    class="form-selectgroup-input">
                                                <span class="form-selectgroup-label fs-3" title="Tea / Coffee">
                                                    <i class="fa-solid fa-mug-hot"></i>
                                                </span>
                                            </label>

                                            <label class="form-selectgroup-item">
                                                <input type="radio" name="icons" value="fa-solid fa-glass-whiskey"
                                                    class="form-selectgroup-input">
                                                <span class="form-selectgroup-label fs-3" title="Soft Drinks / Juice">
                                                    <i class="fa-solid fa-glass-whiskey"></i>
                                                </span>
                                            </label>

                                            <!-- MEAT & FROZEN -->
                                            <label class="form-selectgroup-item">
                                                <input type="radio" name="icons" value="fa-solid fa-drumstick-bite"
                                                    class="form-selectgroup-input">
                                                <span class="form-selectgroup-label fs-3" title="Poultry / Meat">
                                                    <i class="fa-solid fa-drumstick-bite"></i>
                                                </span>
                                            </label>

                                            <label class="form-selectgroup-item">
                                                <input type="radio" name="icons" value="fa-solid fa-fish"
                                                    class="form-selectgroup-input">
                                                <span class="form-selectgroup-label fs-3" title="Fish / Seafood">
                                                    <i class="fa-solid fa-fish"></i>
                                                </span>
                                            </label>

                                            <!-- PRODUCE -->
                                            <label class="form-selectgroup-item">
                                                <input type="radio" name="icons" value="fa-solid fa-carrot"
                                                    class="form-selectgroup-input">
                                                <span class="form-selectgroup-label fs-3" title="Vegetables">
                                                    <i class="fa-solid fa-carrot"></i>
                                                </span>
                                            </label>

                                            <label class="form-selectgroup-item">
                                                <input type="radio" name="icons" value="fa-solid fa-apple-whole"
                                                    class="form-selectgroup-input">
                                                <span class="form-selectgroup-label fs-3" title="Fruits">
                                                    <i class="fa-solid fa-apple-whole"></i>
                                                </span>
                                            </label>

                                            <!-- PERSONAL CARE -->
                                            <label class="form-selectgroup-item">
                                                <input type="radio" name="icons" value="fa-solid fa-pump-soap"
                                                    class="form-selectgroup-input">
                                                <span class="form-selectgroup-label fs-3" title="Personal Care">
                                                    <i class="fa-solid fa-pump-soap"></i>
                                                </span>
                                            </label>

                                            <label class="form-selectgroup-item">
                                                <input type="radio" name="icons" value="fa-solid fa-tooth"
                                                    class="form-selectgroup-input">
                                                <span class="form-selectgroup-label fs-3" title="Oral Care">
                                                    <i class="fa-solid fa-tooth"></i>
                                                </span>
                                            </label>

                                            <!-- HOME CARE -->
                                            <label class="form-selectgroup-item">
                                                <input type="radio" name="icons" value="fa-solid fa-broom"
                                                    class="form-selectgroup-input">
                                                <span class="form-selectgroup-label fs-3" title="Cleaning">
                                                    <i class="fa-solid fa-broom"></i>
                                                </span>
                                            </label>

                                            <label class="form-selectgroup-item">
                                                <input type="radio" name="icons" value="fa-solid fa-jug-detergent"
                                                    class="form-selectgroup-input">
                                                <span class="form-selectgroup-label fs-3" title="Laundry / Detergent">
                                                    <i class="fa-solid fa-jug-detergent"></i>
                                                </span>
                                            </label>

                                            <!-- BABY -->
                                            <label class="form-selectgroup-item">
                                                <input type="radio" name="icons" value="fa-solid fa-baby"
                                                    class="form-selectgroup-input">
                                                <span class="form-selectgroup-label fs-3" title="Baby Care">
                                                    <i class="fa-solid fa-baby"></i>
                                                </span>
                                            </label>

                                            <!-- HEALTH -->
                                            <label class="form-selectgroup-item">
                                                <input type="radio" name="icons" value="fa-solid fa-pills"
                                                    class="form-selectgroup-input">
                                                <span class="form-selectgroup-label fs-3" title="Medicines">
                                                    <i class="fa-solid fa-pills"></i>
                                                </span>
                                            </label>

                                            <!-- OTHER -->
                                            <label class="form-selectgroup-item">
                                                <input type="radio" name="icons" value="fa-solid fa-box"
                                                    class="form-selectgroup-input">
                                                <span class="form-selectgroup-label fs-3" title="General FMCG">
                                                    <i class="fa-solid fa-box"></i>
                                                </span>
                                            </label>

                                        </div>


                                    </div>





                                    <div class="row">
                                        <div class="col-lg-8">
                                            <div class="mb-3">
                                                <label class="form-label">Description (Optional)</label>
                                                <input type="text" class="form-control " name="description"
                                                    placeholder="Brief description" autocomplete="off">
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="mb-3">
                                                <label class="form-label">Status</label>
                                                <select name="status" class="form-select">
                                                    <option value="active" selected="">Active</option>
                                                    <option value="inactive">Inactive</option>
                                                    <option value="draft">Draft</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="modal-footer">
                                    <a href="#" class="btn btn-link link-secondary btn-3" data-bs-dismiss="modal">
                                        Cancel </a>
                                    <button href="#" class="btn btn-primary btn-5 ms-auto">
                                        Save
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
<!-- END PAGE HEADER -->
<!-- BEGIN PAGE BODY -->
<div class="page-body">
    <div class="container-xl">
        <div class="row row-deck row-cards">
            <?php foreach ($categories as $category) { ?>

                <div class="col-md-6 col-lg-3">
                    <div class="card">
                        <div class="card-body p-4 text-center">
                            <span class="avatar avatar-xl mb-3"><i class="<?= $category['icon']; ?>"></i></span>
                            <h3 class="m-0 mb-1"><a href="#"><?= $category['category_name']; ?></a></h3>
                            <div class="text-secondary"><?= $category['description']; ?></div>
                            <div class="mt-3">
                                <?php if ($category['status'] == 'active') { ?>
                                    <span class="badge bg-green-lt">Active</span>
                                <?php } elseif ($category['status'] == 'inactive') { ?>
                                    <span class="badge bg-red-lt">Inactive</span>
                                <?php } elseif ($category['status'] == 'draft') { ?>
                                    <span class="badge bg-yellow-lt">Draft</span>
                                <?php } ?>

                            </div>
                        </div>
                        <div class="d-flex">
                            <a type="button" data-bs-toggle="modal"
                                data-bs-target="#modal-edit-categories-<?= $category['id']; ?>"
                                class="card-btn text-primary"> <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-edit me-1"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1" /><path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415" /><path d="M16 5l3 3" /></svg> Edit</a>
                            <a data-href="<?= $base_url ?>views/manage_categories.php?source=delete-category&cid=<?= $category['id']; ?>"
                                class="card-btn text-danger  delete-btn"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-trash me-1"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 7l16 0" /><path d="M10 11l0 6" /><path d="M14 11l0 6" /><path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" /><path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" /></svg> Delete</a>
                        </div>
                    </div>
                </div>


                <div class="modal modal-blur fade" id="modal-edit-categories-<?= $category['id']; ?>" tabindex="-1"
                    role="dialog" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <form
                                action="<?= $base_url ?>views/manage_categories.php?source=edit-category&cid=<?= $category['id']; ?>"
                                method="post">

                                <div class="modal-header">
                                    <h5 class="modal-title">Add New Category</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label class="form-label">Category Name</label>
                                        <input type="text" value="<?= $category['category_name']; ?>" class="form-control"
                                            name="category-name" placeholder="Enter Category Name">
                                    </div>


                                    <div class="mb-3">
                                        <label class="form-label">Select Icon</label>

                                        <div class="form-selectgroup">

                                            <label class="form-selectgroup-item">
                                                <input type="radio" name="icons" value="fa-solid fa-bowl-rice"
                                                    <?= $category['icon'] == 'fa-solid fa-bowl-rice' ? 'checked' : '' ?>
                                                    class="form-selectgroup-input">
                                                <span class="form-selectgroup-label fs-3" title="Rice / Staples">
                                                    <i class="fa-solid fa-bowl-rice"></i>
                                                </span>
                                            </label>

                                            <label class="form-selectgroup-item">
                                                <input type="radio" name="icons" value="fa-solid fa-wheat-awn"
                                                    <?= $category['icon'] == 'fa-solid fa-wheat-awn' ? 'checked' : '' ?>
                                                    class="form-selectgroup-input">
                                                <span class="form-selectgroup-label fs-3" title="Grains / Cereals">
                                                    <i class="fa-solid fa-wheat-awn"></i>
                                                </span>
                                            </label>

                                            <label class="form-selectgroup-item">
                                                <input type="radio" name="icons" value="fa-solid fa-bread-slice"
                                                    <?= $category['icon'] == 'fa-solid fa-bread-slice' ? 'checked' : '' ?>
                                                    class="form-selectgroup-input">
                                                <span class="form-selectgroup-label fs-3" title="Bread / Bakery">
                                                    <i class="fa-solid fa-bread-slice"></i>
                                                </span>
                                            </label>

                                            <label class="form-selectgroup-item">
                                                <input type="radio" name="icons" value="fa-solid fa-burger"
                                                    <?= $category['icon'] == 'fa-solid fa-burger' ? 'checked' : '' ?>
                                                    class="form-selectgroup-input">
                                                <span class="form-selectgroup-label fs-3" title="Bakery / Fast Food">
                                                    <i class="fa-solid fa-burger"></i>
                                                </span>
                                            </label>

                                            <label class="form-selectgroup-item">
                                                <input type="radio" name="icons" value="fa-solid fa-bowl-food"
                                                    <?= $category['icon'] == 'fa-solid fa-bowl-food' ? 'checked' : '' ?>
                                                    class="form-selectgroup-input">
                                                <span class="form-selectgroup-label fs-3" title="Instant Food">
                                                    <i class="fa-solid fa-bowl-food"></i>
                                                </span>
                                            </label>

                                            <label class="form-selectgroup-item">
                                                <input type="radio" name="icons" value="fa-solid fa-cookie-bite"
                                                    <?= $category['icon'] == 'fa-solid fa-cookie-bite' ? 'checked' : '' ?>
                                                    class="form-selectgroup-input">
                                                <span class="form-selectgroup-label fs-3" title="Snacks / Biscuits">
                                                    <i class="fa-solid fa-cookie-bite"></i>
                                                </span>
                                            </label>

                                            <label class="form-selectgroup-item">
                                                <input type="radio" name="icons" value="fa-solid fa-candy-cane"
                                                    <?= $category['icon'] == 'fa-solid fa-candy-cane' ? 'checked' : '' ?>
                                                    class="form-selectgroup-input">
                                                <span class="form-selectgroup-label fs-3" title="Sweets / Candy">
                                                    <i class="fa-solid fa-candy-cane"></i>
                                                </span>
                                            </label>

                                            <!-- DAIRY & BEVERAGES -->
                                            <label class="form-selectgroup-item">
                                                <input type="radio" name="icons" value="fa-solid fa-glass-water"
                                                    <?= $category['icon'] == 'fa-solid fa-glass-water' ? 'checked' : '' ?>
                                                    class="form-selectgroup-input">
                                                <span class="form-selectgroup-label fs-3" title="Milk / Dairy">
                                                    <i class="fa-solid fa-glass-water"></i>
                                                </span>
                                            </label>

                                            <label class="form-selectgroup-item">
                                                <input type="radio" name="icons" value="fa-solid fa-mug-hot"
                                                    <?= $category['icon'] == 'fa-solid fa-mug-hot' ? 'checked' : '' ?>
                                                    class="form-selectgroup-input">
                                                <span class="form-selectgroup-label fs-3" title="Tea / Coffee">
                                                    <i class="fa-solid fa-mug-hot"></i>
                                                </span>
                                            </label>

                                            <label class="form-selectgroup-item">
                                                <input type="radio" name="icons" value="fa-solid fa-glass-whiskey"
                                                    <?= $category['icon'] == 'fa-solid fa-glass-whiskey' ? 'checked' : '' ?>
                                                    class="form-selectgroup-input">
                                                <span class="form-selectgroup-label fs-3" title="Soft Drinks / Juice">
                                                    <i class="fa-solid fa-glass-whiskey"></i>
                                                </span>
                                            </label>

                                            <!-- MEAT & FROZEN -->
                                            <label class="form-selectgroup-item">
                                                <input type="radio" name="icons" value="fa-solid fa-drumstick-bite"
                                                    <?= $category['icon'] == 'fa-solid fa-drumstick-bite' ? 'checked' : '' ?>
                                                    class="form-selectgroup-input">
                                                <span class="form-selectgroup-label fs-3" title="Poultry / Meat">
                                                    <i class="fa-solid fa-drumstick-bite"></i>
                                                </span>
                                            </label>

                                            <label class="form-selectgroup-item">
                                                <input type="radio" name="icons" value="fa-solid fa-fish"
                                                    <?= $category['icon'] == 'fa-solid fa-fish' ? 'checked' : '' ?>
                                                    class="form-selectgroup-input">
                                                <span class="form-selectgroup-label fs-3" title="Fish / Seafood">
                                                    <i class="fa-solid fa-fish"></i>
                                                </span>
                                            </label>

                                            <!-- PRODUCE -->
                                            <label class="form-selectgroup-item">
                                                <input type="radio" name="icons" value="fa-solid fa-carrot"
                                                    <?= $category['icon'] == 'fa-solid fa-carrot' ? 'checked' : '' ?>
                                                    class="form-selectgroup-input">
                                                <span class="form-selectgroup-label fs-3" title="Vegetables">
                                                    <i class="fa-solid fa-carrot"></i>
                                                </span>
                                            </label>

                                            <label class="form-selectgroup-item">
                                                <input type="radio" name="icons" value="fa-solid fa-apple-whole"
                                                    <?= $category['icon'] == 'fa-solid fa-apple-whole' ? 'checked' : '' ?>
                                                    class="form-selectgroup-input">
                                                <span class="form-selectgroup-label fs-3" title="Fruits">
                                                    <i class="fa-solid fa-apple-whole"></i>
                                                </span>
                                            </label>

                                            <!-- PERSONAL CARE -->
                                            <label class="form-selectgroup-item">
                                                <input type="radio" name="icons" value="fa-solid fa-pump-soap"
                                                    <?= $category['icon'] == 'fa-solid fa-pump-soap' ? 'checked' : '' ?>
                                                    class="form-selectgroup-input">
                                                <span class="form-selectgroup-label fs-3" title="Personal Care">
                                                    <i class="fa-solid fa-pump-soap"></i>
                                                </span>
                                            </label>

                                            <label class="form-selectgroup-item">
                                                <input type="radio" name="icons" value="fa-solid fa-tooth"
                                                    <?= $category['icon'] == 'fa-solid fa-tooth' ? 'checked' : '' ?>
                                                    class="form-selectgroup-input">
                                                <span class="form-selectgroup-label fs-3" title="Oral Care">
                                                    <i class="fa-solid fa-tooth"></i>
                                                </span>
                                            </label>

                                            <!-- HOME CARE -->
                                            <label class="form-selectgroup-item">
                                                <input type="radio" name="icons" value="fa-solid fa-broom"
                                                    <?= $category['icon'] == 'fa-solid fa-broom' ? 'checked' : '' ?>
                                                    class="form-selectgroup-input">
                                                <span class="form-selectgroup-label fs-3" title="Cleaning">
                                                    <i class="fa-solid fa-broom"></i>
                                                </span>
                                            </label>

                                            <label class="form-selectgroup-item">
                                                <input type="radio" name="icons" value="fa-solid fa-jug-detergent"
                                                    <?= $category['icon'] == 'fa-solid fa-jug-detergent' ? 'checked' : '' ?>
                                                    class="form-selectgroup-input">
                                                <span class="form-selectgroup-label fs-3" title="Laundry / Detergent">
                                                    <i class="fa-solid fa-jug-detergent"></i>
                                                </span>
                                            </label>

                                            <!-- BABY -->
                                            <label class="form-selectgroup-item">
                                                <input type="radio" name="icons" value="fa-solid fa-baby"
                                                    <?= $category['icon'] == 'fa-solid fa-baby' ? 'checked' : '' ?>
                                                    class="form-selectgroup-input">
                                                <span class="form-selectgroup-label fs-3" title="Baby Care">
                                                    <i class="fa-solid fa-baby"></i>
                                                </span>
                                            </label>

                                            <!-- HEALTH -->
                                            <label class="form-selectgroup-item">
                                                <input type="radio" name="icons" value="fa-solid fa-pills"
                                                    <?= $category['icon'] == 'fa-solid fa-pills' ? 'checked' : '' ?>
                                                    class="form-selectgroup-input">
                                                <span class="form-selectgroup-label fs-3" title="Medicines">
                                                    <i class="fa-solid fa-pills"></i>
                                                </span>
                                            </label>

                                            <!-- OTHER -->
                                            <label class="form-selectgroup-item">
                                                <input type="radio" name="icons" value="fa-solid fa-box"
                                                    <?= $category['icon'] == 'fa-solid fa-box' ? 'checked' : '' ?>
                                                    class="form-selectgroup-input">
                                                <span class="form-selectgroup-label fs-3" title="General FMCG">
                                                    <i class="fa-solid fa-box"></i>
                                                </span>
                                            </label>

                                        </div>



                                    </div>





                                    <div class="row">
                                        <div class="col-lg-8">
                                            <div class="mb-3">
                                                <label class="form-label">Description (Optional)</label>
                                                <input type="text" value="<?= $category['description']; ?>"
                                                    class="form-control " name="description" placeholder="Brief description"
                                                    autocomplete="off">
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="mb-3">
                                                <label class="form-label">Status</label>
                                                <select name="status" class="form-select">
                                                    <option <?= $category['status'] == 'active' ? 'selected' : '' ?>
                                                        value="active" selected="">Active</option>
                                                    <option <?= $category['status'] == 'inactive' ? 'selected' : '' ?>
                                                        value="inactive">Inactive</option>
                                                    <option <?= $category['status'] == 'draft' ? 'selected' : '' ?>
                                                        value="draft">Draft</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="modal-footer">
                                    <a href="#" class="btn btn-link link-secondary btn-3 " data-bs-dismiss="modal"> Cancel
                                    </a>
                                    <button href="#" class="btn btn-primary btn-5 ms-auto">
                                        Save
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

            <?php } ?>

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
        var nav = document.getElementById("nav3");
        // var navXa = document.getElementById("nav2a");
        if (nav) nav.classList.add("active");
        // if (navXa) nav2a.classList.add("active-page");
    });
</script>

<?php
require_once('footer.php');
?>