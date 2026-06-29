<?php
// require_once(__DIR__ . '/../../config/db.php');
require_once(__DIR__ . '/../config/db.php');
if (session_status() === PHP_SESSION_NONE) session_start();

$order_id_param = isset($_GET['order_id']) ? intval($_GET['order_id']) : 0;

$order_res = mysqli_query($con, "
    SELECT o.*,
           d.dealer_name, d.location AS dealer_location, d.contact_number AS dealer_contact,
           d.email AS dealer_email, d.full_address AS dealer_address,
           p.plant_name, p.city AS plant_city, p.state AS plant_state,
           p.gst_number AS plant_gst
    FROM orders_db o
    LEFT JOIN dealers_db d ON o.dealer_id = d.id
    LEFT JOIN plants p ON o.plant_id = p.id
    WHERE o.id = '$order_id_param'
");

if (!$order_res || mysqli_num_rows($order_res) == 0) {
    die('Order not found.');
}
$order = mysqli_fetch_assoc($order_res);

$items_res = mysqli_query($con, "
    SELECT oi.*, p.product_name, p.sku_id, p.unit
    FROM order_items_db oi
    LEFT JOIN products_db p ON oi.product_id = p.id
    WHERE oi.order_id = '{$order['id']}'
");
$order_items = [];
while ($row = mysqli_fetch_assoc($items_res)) $order_items[] = $row;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Invoice — <?= htmlspecialchars($order['order_id']) ?></title>
<style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: Arial, sans-serif; font-size: 13px; color: #222; background: #f5f5f5; }

    /* Screen toolbar */
    .toolbar {
        background: #206bc4; color: #fff; padding: 10px 24px;
        display: flex; align-items: center; justify-content: space-between;
        position: sticky; top: 0; z-index: 999;
    }
    .toolbar h1 { font-size: 15px; }
    .btn-print {
        background: #fff; color: #206bc4; border: none;
        padding: 7px 18px; border-radius: 6px; font-size: 13px;
        font-weight: bold; cursor: pointer;
    }
    .btn-close-tab {
        background: transparent; color: #fff;
        border: 1px solid rgba(255,255,255,.5);
        padding: 7px 14px; border-radius: 6px; font-size: 12px;
        cursor: pointer; margin-right: 8px;
    }

    /* Invoice wrapper */
    .invoice-wrap { max-width: 860px; margin: 30px auto; background: #fff; box-shadow: 0 2px 20px rgba(0,0,0,.1); }

    /* Header */
    .inv-header { background: #206bc4; color: #fff; padding: 28px 32px; display: flex; justify-content: space-between; align-items: flex-start; }
    .inv-header .company { font-size: 22px; font-weight: bold; letter-spacing: 1px; }
    .inv-header .company small { display: block; font-size: 11px; font-weight: normal; opacity: .8; margin-top: 3px; }
    .inv-header .inv-meta { text-align: right; }
    .inv-header .inv-meta .inv-number { font-size: 18px; font-weight: bold; }
    .inv-header .inv-meta small { opacity: .8; font-size: 11px; }

    /* Status badge */
    .status-bar { background: #f0f6ff; border-bottom: 2px solid #206bc4; padding: 10px 32px; display: flex; gap: 24px; align-items: center; }
    .status-pill { padding: 3px 12px; border-radius: 20px; font-size: 11px; font-weight: bold; }
    .status-Delivered  { background: #d1fae5; color: #065f46; }
    .status-Shipped    { background: #ede9fe; color: #5b21b6; }
    .status-Processing { background: #cffafe; color: #164e63; }
    .status-Confirmed  { background: #dbeafe; color: #1e40af; }
    .status-Pending    { background: #fef9c3; color: #713f12; }
    .status-Cancelled  { background: #fee2e2; color: #991b1b; }
    .pay-Paid    { background: #d1fae5; color: #065f46; }
    .pay-Advance { background: #fef9c3; color: #713f12; }
    .pay-Unpaid  { background: #fee2e2; color: #991b1b; }

    /* Body */
    .inv-body { padding: 28px 32px; }

    /* Bill to / Ship from grid */
    .addr-grid { display: flex; gap: 0; margin-bottom: 24px; }
    .addr-box { flex: 1; padding: 16px; border: 1px solid #e5e7eb; border-radius: 6px; margin-right: 12px; }
    .addr-box:last-child { margin-right: 0; }
    .addr-box h4 { font-size: 10px; text-transform: uppercase; letter-spacing: 1px; color: #6b7280; margin-bottom: 8px; }
    .addr-box p { font-size: 12px; line-height: 1.7; }
    .addr-box .name { font-size: 14px; font-weight: bold; color: #111; }

    /* Items table */
    table.items { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
    table.items thead th {
        background: #206bc4; color: #fff;
        padding: 9px 10px; font-size: 11px; text-align: left;
        border: 1px solid #1a5aa0;
    }
    table.items thead th.right { text-align: right; }
    table.items tbody tr:nth-child(even) td { background: #f8fafc; }
    table.items tbody td { padding: 8px 10px; border: 1px solid #e5e7eb; font-size: 12px; vertical-align: middle; }
    table.items tbody td.right { text-align: right; }

    /* Totals */
    .totals { display: flex; justify-content: flex-end; margin-bottom: 24px; }
    .totals-box { width: 280px; }
    .totals-row { display: flex; justify-content: space-between; padding: 5px 0; font-size: 12px; border-bottom: 1px solid #f0f0f0; }
    .totals-row.grand { font-size: 15px; font-weight: bold; color: #206bc4; border-bottom: none; padding-top: 10px; }

    /* Footer */
    .inv-footer { background: #f8fafc; border-top: 2px solid #e5e7eb; padding: 16px 32px; display: flex; justify-content: space-between; align-items: center; }
    .inv-footer .thank { font-size: 13px; font-weight: bold; color: #206bc4; }
    .inv-footer small { font-size: 10px; color: #9ca3af; }

    /* Print */
    @media print {
        .toolbar { display: none !important; }
        body { background: #fff; }
        .invoice-wrap { box-shadow: none; margin: 0; max-width: 100%; }
        .inv-header { background: #206bc4 !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        table.items thead th { background: #206bc4 !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        .status-bar, .addr-box { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        tbody tr:nth-child(even) td { background: #f8fafc !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        .status-pill { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
    }
</style>
</head>
<body>

<!-- Toolbar (hidden on print) -->
<div class="toolbar">
    <h1>Invoice — <?= htmlspecialchars($order['order_id']) ?></h1>
    <div>
        <button class="btn-close-tab" onclick="window.close()">← Close</button>
        <button class="btn-print" onclick="window.print()">🖨&nbsp; Print / Save as PDF</button>
    </div>
</div>

<div class="invoice-wrap">

    <!-- Invoice Header -->
    <div class="inv-header">
        <div class="company">
            FMCG CRM
            <small><?= htmlspecialchars($order['plant_name'] ?? 'Head Office') ?><?= $order['plant_city'] ? ', ' . $order['plant_city'] : '' ?></small>
            <?php if ($order['plant_gst']): ?>
            <small style="font-size:10px;">GST: <?= htmlspecialchars($order['plant_gst']) ?></small>
            <?php endif; ?>
        </div>
        <div class="inv-meta">
            <div class="inv-number">INVOICE</div>
            <div style="margin-top:4px;"><?= htmlspecialchars($order['order_id']) ?></div>
            <small>Date: <?= date('d M Y', strtotime($order['order_date'])) ?></small><br>
            <?php if ($order['expected_delivery']): ?>
            <small>Expected: <?= date('d M Y', strtotime($order['expected_delivery'])) ?></small>
            <?php endif; ?>
        </div>
    </div>

    <!-- Status Bar -->
    <div class="status-bar">
        <div>
            <span style="font-size:11px; color:#6b7280; margin-right:6px;">Order Status</span>
            <span class="status-pill status-<?= $order['order_status'] ?>"><?= $order['order_status'] ?></span>
        </div>
        <div>
            <span style="font-size:11px; color:#6b7280; margin-right:6px;">Payment</span>
            <span class="status-pill pay-<?= $order['payment_status'] ?>"><?= $order['payment_status'] ?></span>
        </div>
        <div style="margin-left:auto; font-size:11px; color:#6b7280;">
            Generated: <?= date('d M Y, h:i A') ?>
        </div>
    </div>

    <div class="inv-body">

        <!-- Addresses -->
        <div class="addr-grid">
            <div class="addr-box">
                <h4>Bill To</h4>
                <p class="name"><?= htmlspecialchars($order['dealer_name'] ?? '—') ?></p>
                <p>
                    <?= htmlspecialchars($order['dealer_location'] ?? '') ?><br>
                    <?= htmlspecialchars($order['dealer_contact'] ?? '') ?><br>
                    <?= htmlspecialchars($order['dealer_email'] ?? '') ?>
                </p>
            </div>
            <div class="addr-box">
                <h4>Ship To</h4>
                <p class="name"><?= htmlspecialchars($order['dealer_name'] ?? '—') ?></p>
                <p>
                    <?= htmlspecialchars($order['shipping_address'] ?? '—') ?><br>
                    <?= htmlspecialchars($order['shipping_city'] ?? '') ?>
                    <?= $order['shipping_pin'] ? ' — ' . $order['shipping_pin'] : '' ?><br>
                    <?= htmlspecialchars($order['shipping_method'] ?? 'Standard Delivery') ?>
                </p>
            </div>
            <div class="addr-box">
                <h4>From</h4>
                <p class="name"><?= htmlspecialchars($order['plant_name'] ?? 'Head Office') ?></p>
                <p>
                    <?= htmlspecialchars(($order['plant_city'] ?? '') . ($order['plant_state'] ? ', ' . $order['plant_state'] : '')) ?>
                    <?php if ($order['plant_gst']): ?>
                    <br>GST: <?= htmlspecialchars($order['plant_gst']) ?>
                    <?php endif; ?>
                </p>
            </div>
        </div>

        <!-- Items Table -->
        <table class="items">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Product</th>
                    <th>SKU</th>
                    <th>Unit</th>
                    <th class="right">Qty</th>
                    <th class="right">Unit Price</th>
                    <th class="right">Total</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($order_items)): ?>
                <tr><td colspan="7" style="text-align:center; color:#888; padding:20px;">No items found.</td></tr>
                <?php else: ?>
                <?php foreach ($order_items as $i => $item): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><strong><?= htmlspecialchars($item['product_name'] ?? '—') ?></strong></td>
                    <td style="color:#6b7280;"><?= htmlspecialchars($item['sku_id'] ?? '—') ?></td>
                    <td style="color:#6b7280;"><?= htmlspecialchars($item['unit'] ?? '—') ?></td>
                    <td class="right"><?= $item['quantity'] ?></td>
                    <td class="right">₹<?= number_format($item['unit_price'], 2) ?></td>
                    <td class="right"><strong>₹<?= number_format($item['total_price'], 2) ?></strong></td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>

        <!-- Totals -->
        <div class="totals">
            <div class="totals-box">
                <div class="totals-row">
                    <span>Subtotal</span>
                    <span>₹<?= number_format($order['subtotal'], 2) ?></span>
                </div>
                <div class="totals-row">
                    <span>Tax</span>
                    <span>₹<?= number_format($order['tax_amount'], 2) ?></span>
                </div>
                <div class="totals-row">
                    <span>Shipping</span>
                    <span><?= $order['shipping_amount'] == 0 ? 'Free' : '₹' . number_format($order['shipping_amount'], 2) ?></span>
                </div>
                <div class="totals-row grand">
                    <span>Grand Total</span>
                    <span>₹<?= number_format($order['total_amount'], 2) ?></span>
                </div>
            </div>
        </div>

        <?php if (!empty($order['notes'])): ?>
        <div style="background:#f8fafc; border:1px solid #e5e7eb; border-radius:6px; padding:14px; margin-top:8px;">
            <div style="font-size:11px; text-transform:uppercase; letter-spacing:1px; color:#6b7280; margin-bottom:6px;">Notes</div>
            <p style="font-size:12px;"><?= nl2br(htmlspecialchars($order['notes'])) ?></p>
        </div>
        <?php endif; ?>
    </div>

    <!-- Invoice Footer -->
    <div class="inv-footer">
        <div class="thank">Thank you for your business!</div>
        <small>This is a computer-generated invoice. No signature required.</small>
    </div>

</div>

<script>
    // Auto-trigger print when opened
    window.addEventListener('load', function() {
        setTimeout(() => window.print(), 500);
    });
</script>
</body>
</html>