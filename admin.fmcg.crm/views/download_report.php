<?php
require_once('../config/db.php');

$type  = $_GET['type']  ?? '';
$start = $_GET['start'] ?? '';
$end   = $_GET['end']   ?? '';

if (!$type || !$start || !$end) {
    die("Invalid request: type=$type start=$start end=$end");
}

$type  = preg_replace('/[^a-z_]/', '', $type);
$start = preg_replace('/[^0-9\-]/', '', $start);
$end   = preg_replace('/[^0-9\-]/', '', $end);

$start_dt = $start . ' 00:00:00';
$end_dt   = $end   . ' 23:59:59';

$filename = $type . "_report_" . $start . "_to_" . $end . ".csv";

header('Content-Type: text/csv; charset=UTF-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Pragma: no-cache');
header('Expires: 0');

echo "\xEF\xBB\xBF"; // UTF-8 BOM for Excel

$out = fopen("php://output", "w");

function writeHeader($out, $title, $start, $end) {
    fputcsv($out, [$title]);
    fputcsv($out, ['Generated On', date('d M Y, h:i A')]);
    fputcsv($out, ['Period', date('d M Y', strtotime($start)) . '  to  ' . date('d M Y', strtotime($end))]);
    fputcsv($out, []);
}

// ═══════════════════════════════════════
//  1. SALES REPORT
//     Filter: order_date BETWEEN start AND end
// ═══════════════════════════════════════
if ($type === 'sales') {

    writeHeader($out, 'Sales Report', $start, $end);

    $summary = mysqli_fetch_assoc(mysqli_query($con, "
        SELECT
            COUNT(*)                                                          AS total_orders,
            COALESCE(SUM(total_amount), 0)                                   AS total_revenue,
            COALESCE(SUM(subtotal), 0)                                       AS total_subtotal,
            COALESCE(SUM(tax_amount), 0)                                     AS total_tax,
            COALESCE(SUM(shipping_amount), 0)                                AS total_shipping,
            SUM(CASE WHEN order_status  = 'Pending'    THEN 1 ELSE 0 END)   AS pending,
            SUM(CASE WHEN order_status  = 'Confirmed'  THEN 1 ELSE 0 END)   AS confirmed,
            SUM(CASE WHEN order_status  = 'Processing' THEN 1 ELSE 0 END)   AS processing,
            SUM(CASE WHEN order_status  = 'Shipped'    THEN 1 ELSE 0 END)   AS shipped,
            SUM(CASE WHEN order_status  = 'Delivered'  THEN 1 ELSE 0 END)   AS delivered,
            SUM(CASE WHEN order_status  = 'Cancelled'  THEN 1 ELSE 0 END)   AS cancelled,
            SUM(CASE WHEN payment_status = 'Paid'      THEN 1 ELSE 0 END)   AS paid,
            SUM(CASE WHEN payment_status = 'Advance'   THEN 1 ELSE 0 END)   AS advance,
            SUM(CASE WHEN payment_status = 'Unpaid'    THEN 1 ELSE 0 END)   AS unpaid
        FROM orders_db
        WHERE order_date >= '$start' AND order_date <= '$end'
    "));

    fputcsv($out, ['--- SUMMARY ---']);
    fputcsv($out, ['Total Orders',      $summary['total_orders']]);
    fputcsv($out, ['Total Revenue',     '₹' . number_format($summary['total_revenue'], 2)]);
    fputcsv($out, ['Total Subtotal',    '₹' . number_format($summary['total_subtotal'], 2)]);
    fputcsv($out, ['Tax Collected',     '₹' . number_format($summary['total_tax'], 2)]);
    fputcsv($out, ['Shipping Charges',  '₹' . number_format($summary['total_shipping'], 2)]);
    fputcsv($out, []);
    fputcsv($out, ['--- ORDER STATUS ---']);
    fputcsv($out, ['Pending',    $summary['pending']]);
    fputcsv($out, ['Confirmed',  $summary['confirmed']]);
    fputcsv($out, ['Processing', $summary['processing']]);
    fputcsv($out, ['Shipped',    $summary['shipped']]);
    fputcsv($out, ['Delivered',  $summary['delivered']]);
    fputcsv($out, ['Cancelled',  $summary['cancelled']]);
    fputcsv($out, []);
    fputcsv($out, ['--- PAYMENT STATUS ---']);
    fputcsv($out, ['Paid',    $summary['paid']]);
    fputcsv($out, ['Advance', $summary['advance']]);
    fputcsv($out, ['Unpaid',  $summary['unpaid']]);
    fputcsv($out, []);

    // All order rows
    fputcsv($out, ['--- ORDER DETAILS ---']);
    fputcsv($out, [
        'Order ID', 'Order Date', 'Dealer', 'Plant', 'Salesman',
        'Subtotal (₹)', 'Tax (₹)', 'Shipping (₹)', 'Total (₹)',
        'Order Status', 'Payment Status', 'Shipping Method',
        'Shipping City', 'Expected Delivery', 'Notes', 'Created By'
    ]);

    $rows = mysqli_query($con, "
        SELECT
            o.order_id, o.order_date, o.subtotal, o.tax_amount,
            o.shipping_amount, o.total_amount, o.order_status, o.payment_status,
            o.shipping_method, o.shipping_city, o.expected_delivery,
            o.notes, o.created_by,
            d.dealer_name,
            p.plant_name,
            s.salesman_name
        FROM orders_db o
        LEFT JOIN dealers_db  d ON o.dealer_id   = d.id
        LEFT JOIN plants      p ON o.plant_id    = p.id
        LEFT JOIN salesmen_db s ON o.salesman_id = s.id
        WHERE o.order_date >= '$start' AND o.order_date <= '$end'
        ORDER BY o.order_date DESC, o.id DESC
    ");

    $count = 0;
    while ($r = mysqli_fetch_assoc($rows)) {
        $count++;
        fputcsv($out, [
            $r['order_id'],
            date('d M Y', strtotime($r['order_date'])),
            $r['dealer_name']   ?? '—',
            $r['plant_name']    ?? '—',
            $r['salesman_name'] ?? '—',
            number_format($r['subtotal'], 2),
            number_format($r['tax_amount'], 2),
            number_format($r['shipping_amount'], 2),
            number_format($r['total_amount'], 2),
            $r['order_status'],
            $r['payment_status'],
            $r['shipping_method']   ?? '—',
            $r['shipping_city']     ?? '—',
            $r['expected_delivery'] ? date('d M Y', strtotime($r['expected_delivery'])) : '—',
            $r['notes']    ?? '',
            $r['created_by'] ?? '—',
        ]);
    }

    if ($count === 0) {
        fputcsv($out, ['No orders found between ' . $start . ' and ' . $end]);
        fputcsv($out, ['Tip: Your orders may use different dates. Try selecting a wider range or use All Time.']);
    }
}

// ═══════════════════════════════════════
//  2. DEALER PERFORMANCE
//     Filter: orders placed in date range, grouped by dealer
// ═══════════════════════════════════════
elseif ($type === 'dealer') {

    writeHeader($out, 'Dealer Performance Report', $start, $end);

    fputcsv($out, ['--- DEALER-WISE PERFORMANCE ---']);
    fputcsv($out, [
        'Dealer ID', 'Dealer Name', 'Location', 'Contact', 'Email',
        'Total Orders', 'Total Revenue (₹)',
        'Delivered', 'Processing', 'Shipped', 'Cancelled',
        'Paid', 'Advance', 'Unpaid',
        'Credit Limit (₹)', 'Status'
    ]);

    $rows = mysqli_query($con, "
        SELECT
            d.dealer_id, d.dealer_name, d.location, d.contact_number, d.email,
            d.credit_limit, d.status,
            COUNT(o.id)                                                         AS total_orders,
            COALESCE(SUM(o.total_amount), 0)                                    AS total_revenue,
            SUM(CASE WHEN o.order_status  = 'Delivered'  THEN 1 ELSE 0 END)    AS delivered,
            SUM(CASE WHEN o.order_status  = 'Processing' THEN 1 ELSE 0 END)    AS processing,
            SUM(CASE WHEN o.order_status  = 'Shipped'    THEN 1 ELSE 0 END)    AS shipped,
            SUM(CASE WHEN o.order_status  = 'Cancelled'  THEN 1 ELSE 0 END)    AS cancelled,
            SUM(CASE WHEN o.payment_status = 'Paid'      THEN 1 ELSE 0 END)    AS paid,
            SUM(CASE WHEN o.payment_status = 'Advance'   THEN 1 ELSE 0 END)    AS advance,
            SUM(CASE WHEN o.payment_status = 'Unpaid'    THEN 1 ELSE 0 END)    AS unpaid
        FROM dealers_db d
        LEFT JOIN orders_db o
            ON o.dealer_id = d.id
            AND o.order_date >= '$start' AND o.order_date <= '$end'
        GROUP BY d.id
        ORDER BY total_revenue DESC
    ");

    $count = 0;
    while ($r = mysqli_fetch_assoc($rows)) {
        $count++;
        fputcsv($out, [
            $r['dealer_id'],
            $r['dealer_name'],
            $r['location'],
            $r['contact_number'],
            $r['email'],
            $r['total_orders'],
            number_format($r['total_revenue'], 2),
            $r['delivered'],
            $r['processing'],
            $r['shipped'],
            $r['cancelled'],
            $r['paid'],
            $r['advance'],
            $r['unpaid'],
            number_format($r['credit_limit'], 2),
            ucfirst($r['status']),
        ]);
    }

    fputcsv($out, []);

    // Per-dealer order details
    fputcsv($out, ['--- PER-DEALER ORDER DETAILS ---']);
    fputcsv($out, ['Dealer', 'Order ID', 'Date', 'Total (₹)', 'Order Status', 'Payment Status']);

    $detail = mysqli_query($con, "
        SELECT d.dealer_name, o.order_id, o.order_date,
               o.total_amount, o.order_status, o.payment_status
        FROM orders_db o
        LEFT JOIN dealers_db d ON o.dealer_id = d.id
        WHERE o.order_date >= '$start' AND o.order_date <= '$end'
        ORDER BY d.dealer_name, o.order_date DESC
    ");

    $dcount = 0;
    while ($r = mysqli_fetch_assoc($detail)) {
        $dcount++;
        fputcsv($out, [
            $r['dealer_name'] ?? '—',
            $r['order_id'],
            date('d M Y', strtotime($r['order_date'])),
            number_format($r['total_amount'], 2),
            $r['order_status'],
            $r['payment_status'],
        ]);
    }

    if ($dcount === 0) {
        fputcsv($out, ['No orders found between ' . $start . ' and ' . $end]);
    }
}

// ═══════════════════════════════════════
//  3. INVENTORY REPORT
//     Shows stock created or updated in range
// ═══════════════════════════════════════
elseif ($type === 'inventory') {

    writeHeader($out, 'Inventory Report', $start, $end);

    $summary = mysqli_fetch_assoc(mysqli_query($con, "
        SELECT
            COUNT(*)                                                           AS total_items,
            COALESCE(SUM(quantity), 0)                                         AS total_qty,
            SUM(CASE WHEN quantity = 0                   THEN 1 ELSE 0 END)   AS out_of_stock,
            SUM(CASE WHEN quantity > 0
                      AND quantity <= min_quantity       THEN 1 ELSE 0 END)   AS low_stock,
            SUM(CASE WHEN quantity > min_quantity        THEN 1 ELSE 0 END)   AS in_stock
        FROM stock_db
        WHERE status = 'active'
          AND (DATE(created_at) >= '$start' AND DATE(created_at) <= '$end'
            OR DATE(updated_at) >= '$start' AND DATE(updated_at) <= '$end')
    "));

    fputcsv($out, ['--- SUMMARY ---']);
    fputcsv($out, ['Total Entries',  $summary['total_items']]);
    fputcsv($out, ['Total Quantity', $summary['total_qty']]);
    fputcsv($out, ['In Stock',       $summary['in_stock']]);
    fputcsv($out, ['Low Stock',      $summary['low_stock']]);
    fputcsv($out, ['Out of Stock',   $summary['out_of_stock']]);
    fputcsv($out, []);

    fputcsv($out, ['--- STOCK DETAILS ---']);
    fputcsv($out, [
        'Stock ID', 'Product Name', 'Product Code', 'SKU', 'Unit', 'Plant',
        'Quantity', 'Min Quantity', 'Stock Level',
        'Batch No.', 'Mfg. Date', 'Expiry Date',
        'Status', 'Created', 'Last Updated'
    ]);

    $rows = mysqli_query($con, "
        SELECT s.stock_id, s.quantity, s.min_quantity, s.batch_number,
               s.manufacturing_date, s.expiry_date, s.status,
               s.created_at, s.updated_at,
               pr.product_name, pr.product_id AS product_code, pr.sku_id, pr.unit,
               pl.plant_name
        FROM stock_db s
        LEFT JOIN products_db pr ON s.product_id = pr.id
        LEFT JOIN plants      pl ON s.plant_id   = pl.id
        WHERE s.status = 'active'
          AND (DATE(s.created_at) >= '$start' AND DATE(s.created_at) <= '$end'
            OR DATE(s.updated_at) >= '$start' AND DATE(s.updated_at) <= '$end')
        ORDER BY pl.plant_name, pr.product_name
    ");

    $count = 0;
    while ($r = mysqli_fetch_assoc($rows)) {
        $count++;
        $qty   = intval($r['quantity']);
        $min   = intval($r['min_quantity']);
        $level = $qty === 0 ? 'Out of Stock' : ($qty <= $min ? 'Low Stock' : 'In Stock');

        fputcsv($out, [
            $r['stock_id'],
            $r['product_name']       ?? '—',
            $r['product_code']       ?? '—',
            $r['sku_id']             ?? '—',
            $r['unit']               ?? '—',
            $r['plant_name']         ?? '—',
            $qty,
            $min,
            $level,
            $r['batch_number']       ?? '—',
            $r['manufacturing_date'] ? date('d M Y', strtotime($r['manufacturing_date'])) : '—',
            $r['expiry_date']        ? date('d M Y', strtotime($r['expiry_date']))        : '—',
            ucfirst($r['status']),
            date('d M Y', strtotime($r['created_at'])),
            date('d M Y', strtotime($r['updated_at'])),
        ]);
    }

    if ($count === 0) {
        fputcsv($out, ['No stock entries found between ' . $start . ' and ' . $end]);
    }
}

// ═══════════════════════════════════════
//  4. REVENUE ANALYSIS
//     Filter: order_date BETWEEN start AND end
// ═══════════════════════════════════════
elseif ($type === 'revenue') {

    writeHeader($out, 'Revenue Analysis Report', $start, $end);

    $summary = mysqli_fetch_assoc(mysqli_query($con, "
        SELECT
            COALESCE(SUM(total_amount), 0)                                          AS gross_revenue,
            COALESCE(SUM(subtotal), 0)                                              AS net_sales,
            COALESCE(SUM(tax_amount), 0)                                            AS total_tax,
            COALESCE(SUM(shipping_amount), 0)                                       AS total_shipping,
            COUNT(*)                                                                AS total_orders,
            SUM(CASE WHEN payment_status = 'Paid'      THEN total_amount ELSE 0 END) AS paid_rev,
            SUM(CASE WHEN payment_status = 'Advance'   THEN total_amount ELSE 0 END) AS advance_rev,
            SUM(CASE WHEN payment_status = 'Unpaid'    THEN total_amount ELSE 0 END) AS unpaid_rev,
            SUM(CASE WHEN order_status   = 'Cancelled' THEN total_amount ELSE 0 END) AS cancelled_rev
        FROM orders_db
        WHERE order_date >= '$start' AND order_date <= '$end'
    "));

    fputcsv($out, ['--- OVERALL SUMMARY ---']);
    fputcsv($out, ['Gross Revenue',        '₹' . number_format($summary['gross_revenue'], 2)]);
    fputcsv($out, ['Net Sales (Subtotal)', '₹' . number_format($summary['net_sales'], 2)]);
    fputcsv($out, ['Tax Collected',        '₹' . number_format($summary['total_tax'], 2)]);
    fputcsv($out, ['Shipping Revenue',     '₹' . number_format($summary['total_shipping'], 2)]);
    fputcsv($out, ['Total Orders',         $summary['total_orders']]);
    fputcsv($out, ['Paid Revenue',         '₹' . number_format($summary['paid_rev'], 2)]);
    fputcsv($out, ['Advance Revenue',      '₹' . number_format($summary['advance_rev'], 2)]);
    fputcsv($out, ['Unpaid Revenue',       '₹' . number_format($summary['unpaid_rev'], 2)]);
    fputcsv($out, ['Cancelled Revenue',    '₹' . number_format($summary['cancelled_rev'], 2)]);
    fputcsv($out, []);

    // By Plant
    fputcsv($out, ['--- REVENUE BY PLANT ---']);
    fputcsv($out, ['Plant', 'City', 'Orders', 'Revenue (₹)']);
    $plant_rows = mysqli_query($con, "
        SELECT p.plant_name, p.city, COUNT(o.id) AS orders,
               COALESCE(SUM(o.total_amount), 0) AS revenue
        FROM orders_db o
        LEFT JOIN plants p ON o.plant_id = p.id
        WHERE o.order_date >= '$start' AND o.order_date <= '$end'
        GROUP BY o.plant_id ORDER BY revenue DESC
    ");
    while ($r = mysqli_fetch_assoc($plant_rows)) {
        fputcsv($out, [$r['plant_name'] ?? 'Unknown', $r['city'] ?? '—', $r['orders'], number_format($r['revenue'], 2)]);
    }
    fputcsv($out, []);

    // By Dealer
    fputcsv($out, ['--- REVENUE BY DEALER ---']);
    fputcsv($out, ['Dealer Name', 'Location', 'Orders', 'Revenue (₹)']);
    $dealer_rows = mysqli_query($con, "
        SELECT d.dealer_name, d.location, COUNT(o.id) AS orders,
               COALESCE(SUM(o.total_amount), 0) AS revenue
        FROM orders_db o
        LEFT JOIN dealers_db d ON o.dealer_id = d.id
        WHERE o.order_date >= '$start' AND o.order_date <= '$end'
        GROUP BY o.dealer_id ORDER BY revenue DESC
    ");
    while ($r = mysqli_fetch_assoc($dealer_rows)) {
        fputcsv($out, [$r['dealer_name'] ?? 'Unknown', $r['location'] ?? '—', $r['orders'], number_format($r['revenue'], 2)]);
    }
    fputcsv($out, []);

    // Daily breakdown
    fputcsv($out, ['--- DAILY REVENUE BREAKDOWN ---']);
    fputcsv($out, ['Date', 'Orders', 'Revenue (₹)', 'Tax (₹)', 'Shipping (₹)']);
    $daily_rows = mysqli_query($con, "
        SELECT order_date,
               COUNT(*) AS orders,
               COALESCE(SUM(total_amount), 0)    AS revenue,
               COALESCE(SUM(tax_amount), 0)       AS tax,
               COALESCE(SUM(shipping_amount), 0)  AS shipping
        FROM orders_db
        WHERE order_date >= '$start' AND order_date <= '$end'
        GROUP BY order_date ORDER BY order_date ASC
    ");
    $count = 0;
    while ($r = mysqli_fetch_assoc($daily_rows)) {
        $count++;
        fputcsv($out, [
            date('d M Y', strtotime($r['order_date'])),
            $r['orders'],
            number_format($r['revenue'], 2),
            number_format($r['tax'], 2),
            number_format($r['shipping'], 2),
        ]);
    }

    if ($count === 0) {
        fputcsv($out, ['No revenue data found between ' . $start . ' and ' . $end]);
    }
}

// ═══════════════════════════════════════
//  5. RETURNS SUMMARY
//     Filter: returns_db.created_at in range
// ═══════════════════════════════════════
elseif ($type === 'returns') {

    writeHeader($out, 'Returns Summary Report', $start, $end);

    $summary = mysqli_fetch_assoc(mysqli_query($con, "
        SELECT
            COUNT(*)                                                           AS total_returns,
            SUM(CASE WHEN status = 'Approved' THEN 1 ELSE 0 END)             AS approved,
            SUM(CASE WHEN status = 'Pending'  THEN 1 ELSE 0 END)             AS pending,
            SUM(CASE WHEN status = 'Rejected' THEN 1 ELSE 0 END)             AS rejected,
            COALESCE(SUM(items_count), 0)                                     AS total_items
        FROM returns_db
        WHERE DATE(created_at) >= '$start' AND DATE(created_at) <= '$end'
    "));

    fputcsv($out, ['--- SUMMARY ---']);
    fputcsv($out, ['Total Returns', $summary['total_returns']]);
    fputcsv($out, ['Approved',      $summary['approved']]);
    fputcsv($out, ['Pending',       $summary['pending']]);
    fputcsv($out, ['Rejected',      $summary['rejected']]);
    fputcsv($out, ['Total Items',   $summary['total_items']]);
    fputcsv($out, []);

    fputcsv($out, ['--- RETURN DETAILS ---']);
    fputcsv($out, [
        'Return ID', 'Order ID', 'Dealer', 'Plant',
        'Reason', 'Items Count', 'Reviewed By',
        'Reviewed At', 'Status', 'Created Date'
    ]);

    $rows = mysqli_query($con, "
        SELECT r.return_id, r.order_id, r.reason, r.items_count,
               r.reviewed_by, r.reviewed_at, r.status, r.created_at,
               d.dealer_name,
               p.plant_name
        FROM returns_db r
        LEFT JOIN dealers_db d ON r.dealer_id = d.id
        LEFT JOIN plants     p ON r.plant_id  = p.id
        WHERE DATE(r.created_at) >= '$start' AND DATE(r.created_at) <= '$end'
        ORDER BY r.created_at DESC
    ");

    $count = 0;
    while ($r = mysqli_fetch_assoc($rows)) {
        $count++;
        fputcsv($out, [
            $r['return_id'],
            $r['order_id'],
            $r['dealer_name']  ?? '—',
            $r['plant_name']   ?? '—',
            $r['reason']       ?? '—',
            $r['items_count'],
            $r['reviewed_by']  ?? '—',
            $r['reviewed_at']  ? date('d M Y', strtotime($r['reviewed_at'])) : '—',
            $r['status'],
            date('d M Y', strtotime($r['created_at'])),
        ]);
    }

    if ($count === 0) {
        fputcsv($out, ['No returns found between ' . $start . ' and ' . $end]);
    }
}

else {
    fputcsv($out, ['Error', 'Unknown report type: ' . $type]);
}

fclose($out);
exit;
?>