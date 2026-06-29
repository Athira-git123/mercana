<?php require_once('header.php'); ?>

<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Home</div>
                <h2 class="page-title">Reports</h2>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
<div class="container-xl">

<!-- DATE RANGE -->
<div class="card mb-4">
    <div class="card-body">
        <h3 class="card-title mb-3">Report Date Range</h3>
        <div class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label">Start Date</label>
                <!-- Default: 2020-01-01 to catch all historical data -->
                <input type="date" id="start_date" class="form-control" value="2020-01-01">
            </div>
            <div class="col-md-4">
                <label class="form-label">End Date</label>
                <input type="date" id="end_date" class="form-control" value="<?php echo date('Y-m-d'); ?>">
            </div>
            
        </div>
        <!-- Show selected range info -->
        <div class="mt-3 text-muted small" id="rangeInfo"></div>
    </div>
</div>

<!-- REPORT CARDS -->
<div class="row row-cards">

<?php
$reports = [
    ['sales',     'Sales Report',         'ti-trending-up',       'Orders placed in date range with full breakdown'],
    ['dealer',    'Dealer Performance',   'ti-users',             'Per-dealer order count and revenue'],
    ['inventory', 'Inventory Report',     'ti-package',           'Stock levels updated in date range'],
    ['revenue',   'Revenue Analysis',     'ti-currency-rupee',    'Revenue by plant, dealer and daily'],
    ['returns',   'Returns Summary',      'ti-rotate-clockwise',  'Returns raised in date range'],
];

foreach($reports as $r):
?>
<div class="col-md-6 col-lg-4">
    <div class="card">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <span class="avatar bg-green-lt text-green">
                    <i class="ti <?php echo $r[2]; ?>"></i>
                </span>
                <small class="text-muted">CSV</small>
            </div>
            <h3 class="card-title"><?php echo $r[1]; ?></h3>
            <p class="text-secondary"><?php echo $r[3]; ?></p>
            <hr>
            <div class="d-flex justify-content-between align-items-center">
                <small class="text-muted">Auto Generated</small>
                <a href="#" onclick="downloadReport('<?php echo $r[0]; ?>')" class="text-green fw-bold">
                    <i class="ti ti-download"></i> Download
                </a>
            </div>
        </div>
    </div>
</div>
<?php endforeach; ?>

</div>
</div>
</div>

<script>
function setRange(type) {
    var today = new Date();
    var start, end = today.toISOString().split('T')[0];

    if (type === 'this_month') {
        start = today.getFullYear() + '-' + String(today.getMonth()+1).padStart(2,'0') + '-01';
    } else if (type === 'this_year') {
        start = today.getFullYear() + '-01-01';
    } else { // all time
        start = '2020-01-01';
    }

    document.getElementById('start_date').value = start;
    document.getElementById('end_date').value   = end;
    updateRangeInfo();
}

function updateRangeInfo() {
    var s = document.getElementById('start_date').value;
    var e = document.getElementById('end_date').value;
    if (s && e) {
        document.getElementById('rangeInfo').textContent =
            'Showing data from ' + s + ' to ' + e;
    }
}

function downloadReport(type) {
    var start = document.getElementById('start_date').value;
    var end   = document.getElementById('end_date').value;

    if (!start || !end) {
        alert('Please select a date range');
        return;
    }

    if (start > end) {
        alert('Start date cannot be after end date');
        return;
    }

    window.location.href = '../views/download_report.php?type='
        + type + '&start=' + start + '&end=' + end;
}

document.addEventListener('DOMContentLoaded', function() {
    updateRangeInfo();
    document.getElementById('start_date').addEventListener('change', updateRangeInfo);
    document.getElementById('end_date').addEventListener('change',   updateRangeInfo);

    var nav = document.getElementById('nav11');
    if (nav) nav.classList.add('active');
});
</script>

<?php require_once('footer.php'); ?>