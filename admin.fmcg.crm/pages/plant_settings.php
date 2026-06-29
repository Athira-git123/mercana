<?php 
require_once(dirname(__DIR__) . '/config/db.php');
require_once('plant_header.php'); 

$plant_id = intval($_SESSION['plant_id']);
$plant = mysqli_fetch_assoc(mysqli_query($con, "SELECT * FROM plants WHERE id = $plant_id"));
?>

<!-- PAGE HEADER -->
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Home</div>
                <h2 class="page-title">Settings</h2>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
<div class="container-xl">
<div class="row justify-content-center">
<div class="col-12">

    <!-- PROFILE CARD -->
    <div class="card mb-4">
        <div class="card-header">
            <h3 class="card-title">
                <i class="ti ti-building-factory-2 me-2 text-blue"></i> Plant Profile
            </h3>
        </div>
        <div class="card-body">

            <div class="d-flex align-items-center mb-4 p-3 rounded"
                 style="background:#eff6ff; border:1px solid #bfdbfe;">
                <span class="avatar avatar-lg me-3 text-white fw-bold"
                      style="background:#206bc4; font-size:22px; width:56px; height:56px; border-radius:14px;">
                    <?= strtoupper(substr($plant['plant_name'] ?? 'P', 0, 2)) ?>
                </span>
                <div>
                    <div class="fw-bold fs-4"><?= htmlspecialchars($plant['plant_name'] ?? '') ?></div>
                    <div class="text-muted small">@<?= htmlspecialchars($plant['username'] ?? '') ?></div>
                    <div class="mt-1 d-flex gap-2">
                        <span class="badge" style="background:#dbeafe; color:#1d4ed8;">
                            <?= htmlspecialchars($plant['plant_id_code'] ?? '') ?>
                        </span>
                        <span class="badge <?= ($plant['status'] ?? '') === 'active' ? 'bg-success' : 'bg-danger' ?>">
                            <?= ucfirst($plant['status'] ?? '') ?>
                        </span>
                    </div>
                </div>
            </div>

            <form id="formProfile">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Plant Name</label>
                        <input type="text" class="form-control" name="plant_name"
                               value="<?= htmlspecialchars($plant['plant_name'] ?? '') ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Username</label>
                        <div class="input-group">
                            <span class="input-group-text">@</span>
                            <input type="text" class="form-control" name="username"
                                   value="<?= htmlspecialchars($plant['username'] ?? '') ?>" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Admin Name</label>
                        <input type="text" class="form-control" name="admin_name"
                               value="<?= htmlspecialchars($plant['admin_name'] ?? '') ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Admin Contact</label>
                        <input type="text" class="form-control" name="admin_contact"
                               value="<?= htmlspecialchars($plant['admin_contact'] ?? '') ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Admin Email</label>
                        <input type="email" class="form-control" name="admin_email"
                               value="<?= htmlspecialchars($plant['admin_email'] ?? '') ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">GST Number</label>
                        <input type="text" class="form-control" name="gst_number"
                               value="<?= htmlspecialchars($plant['gst_number'] ?? '') ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">PAN Number</label>
                        <input type="text" class="form-control" name="pan_number"
                               value="<?= htmlspecialchars($plant['pan_number'] ?? '') ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">City</label>
                        <input type="text" class="form-control" name="city"
                               value="<?= htmlspecialchars($plant['city'] ?? '') ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">State</label>
                        <input type="text" class="form-control" name="state"
                               value="<?= htmlspecialchars($plant['state'] ?? '') ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Full Address</label>
                        <input type="text" class="form-control" name="full_address"
                               value="<?= htmlspecialchars($plant['full_address'] ?? '') ?>">
                    </div>
                </div>
                <div class="mt-4">
                    <button type="submit" class="btn btn-primary px-5">
                        <i class="ti ti-device-floppy me-1"></i> Save Profile
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- SECURITY CARD -->
    <div class="card mb-4">
        <div class="card-header">
            <h3 class="card-title">
                <i class="ti ti-shield-lock me-2 text-blue"></i> Security — Change Password
            </h3>
        </div>
        <div class="card-body">
            <form id="formSecurity">
                <div class="row g-3">

                    <div class="col-12">
                        <label class="form-label fw-bold">Current Password</label>
                        <div class="input-group">
                            <input type="password" class="form-control" name="current_password"
                                   id="currentPass" placeholder="Enter your current password">
                            <button type="button" class="btn btn-outline-secondary toggle-pass"
                                    data-target="currentPass">
                                <i class="ti ti-eye"></i>
                            </button>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">New Password</label>
                        <div class="input-group">
                            <input type="password" class="form-control" name="new_password"
                                   id="newPass" placeholder="Enter new password">
                            <button type="button" class="btn btn-outline-secondary toggle-pass"
                                    data-target="newPass">
                                <i class="ti ti-eye"></i>
                            </button>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Confirm New Password</label>
                        <div class="input-group">
                            <input type="password" class="form-control" name="confirm_password"
                                   id="confirmPass" placeholder="Confirm new password">
                            <button type="button" class="btn btn-outline-secondary toggle-pass"
                                    data-target="confirmPass">
                                <i class="ti ti-eye"></i>
                            </button>
                        </div>
                        <div id="passMatchMsg" class="form-text mt-1"></div>
                    </div>

                    <div class="col-12">
                        <label class="form-label text-muted small">Password Strength</label>
                        <div class="progress mb-1" style="height:6px; border-radius:4px;">
                            <div id="strengthBar" class="progress-bar" style="width:0%; transition:width 0.3s;"></div>
                        </div>
                        <small id="strengthText" class="text-muted"></small>
                    </div>

                </div>
                <div class="mt-4">
                    <button type="submit" id="btnUpdatePassword" class="btn btn-primary px-5">
                        <i class="ti ti-lock me-1"></i> Update Password
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- SIGN OUT CARD -->
    <div class="card border-danger mb-4">
        <div class="card-header" style="border-color: #f5c6cb;">
            <h3 class="card-title text-danger">
                <i class="ti ti-logout me-2"></i> Sign Out
            </h3>
        </div>
        <div class="card-body">
            <p class="text-secondary mb-3">
                You will be logged out of the plant panel and redirected to the login page.
            </p>
            <a href="<?= $base_url ?>views/plant_logout.php"
               class="btn btn-danger px-5"
               onclick="return confirm('Are you sure you want to sign out?')">
                <i class="ti ti-logout me-2"></i> Sign Out Now
            </a>
        </div>
    </div>

</div>
</div>
</div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {

    // Highlight active nav
    var nav = document.getElementById("nav12");
    if (nav) nav.classList.add("active");

    const handlerURL = '<?= $base_url ?>views/plant_settings_handler.php';

    function showToast(msg, success) {
        Swal.fire({
            title: success ? 'Success!' : 'Error!',
            text: msg,
            icon: success ? 'success' : 'error',
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3500,
            timerProgressBar: true
        });
    }

    // Toggle password visibility
    document.querySelectorAll(".toggle-pass").forEach(function(btn) {
        btn.addEventListener("click", function() {
            var input = document.getElementById(this.getAttribute("data-target"));
            var icon  = this.querySelector("i");
            if (input.type === "password") {
                input.type = "text";
                icon.classList.replace("ti-eye", "ti-eye-off");
            } else {
                input.type = "password";
                icon.classList.replace("ti-eye-off", "ti-eye");
            }
        });
    });

    // Password strength meter
    document.getElementById("newPass").addEventListener("input", function() {
        var val = this.value, strength = 0;
        if (val.length >= 6)           strength++;
        if (val.length >= 10)          strength++;
        if (/[A-Z]/.test(val))         strength++;
        if (/[0-9]/.test(val))         strength++;
        if (/[^A-Za-z0-9]/.test(val))  strength++;

        var colors = ["","bg-danger","bg-danger","bg-warning","bg-info","bg-success"];
        var labels = ["","Very Weak","Weak","Fair","Strong","Very Strong"];
        var bar    = document.getElementById("strengthBar");
        bar.style.width = (strength * 20) + "%";
        bar.className   = "progress-bar " + (colors[strength] || "");
        document.getElementById("strengthText").textContent = labels[strength] || "";
    });

    // Password match indicator
    document.getElementById("confirmPass").addEventListener("input", function() {
        var msg = document.getElementById("passMatchMsg");
        if (this.value === document.getElementById("newPass").value) {
            msg.textContent = "✔ Passwords match";
            msg.className   = "form-text text-success";
        } else {
            msg.textContent = "✘ Passwords do not match";
            msg.className   = "form-text text-danger";
        }
    });

    // ── Profile form submit ───────────────────────────────────────────────────
    document.getElementById("formProfile").addEventListener("submit", function(e) {
        e.preventDefault();
        var data = new FormData(this);
        data.append("action", "update_profile");

        fetch(handlerURL, { method: "POST", body: data })
            .then(function(r) {
                var ct = r.headers.get("content-type") || "";
                if (!ct.includes("application/json")) {
                    return r.text().then(function(t) {
                        throw new Error("Server error: " + t.substring(0, 200));
                    });
                }
                return r.json();
            })
            .then(function(res) { showToast(res.message, res.success); })
            .catch(function(err) { showToast(err.message || "Request failed.", false); });
    });

    // ── Password form submit ──────────────────────────────────────────────────
    document.getElementById("formSecurity").addEventListener("submit", function(e) {
        e.preventDefault();

        var newPass     = document.getElementById("newPass").value;
        var confirmPass = document.getElementById("confirmPass").value;

        if (!document.querySelector('[name="current_password"]').value) {
            showToast("Please enter your current password.", false);
            return;
        }
        if (!newPass) {
            showToast("Please enter a new password.", false);
            return;
        }
        if (newPass !== confirmPass) {
            showToast("New passwords do not match.", false);
            return;
        }

        var btn = document.getElementById("btnUpdatePassword");
        btn.disabled  = true;
        btn.innerHTML = '<i class="ti ti-loader me-1"></i> Updating...';

        var data = new FormData(this);
        data.append("action", "update_password");

        fetch(handlerURL, { method: "POST", body: data })
            .then(function(r) {
                var ct = r.headers.get("content-type") || "";
                if (!ct.includes("application/json")) {
                    return r.text().then(function(t) {
                        throw new Error("Server error: " + t.substring(0, 300));
                    });
                }
                return r.json();
            })
            .then(function(res) {
                if (res.success) {
                    Swal.fire({
                        title: 'Password Updated!',
                        text: 'Please log in again with your new password.',
                        icon: 'success',
                        confirmButtonText: 'Go to Login',
                        confirmButtonColor: '#206bc4',
                        allowOutsideClick: false,
                        allowEscapeKey: false
                    }).then(function() {
                        window.location.href = '<?= $base_url ?>views/plant_logout.php';
                    });
                } else {
                    showToast(res.message, false);
                    btn.disabled  = false;
                    btn.innerHTML = '<i class="ti ti-lock me-1"></i> Update Password';
                }
            })
            .catch(function(err) {
                showToast(err.message || "Request failed.", false);
                btn.disabled  = false;
                btn.innerHTML = '<i class="ti ti-lock me-1"></i> Update Password';
            });
    });

});
</script>

<?php require_once('footer.php'); ?>