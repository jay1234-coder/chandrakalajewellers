<?php
require_once __DIR__ . '/includes/security.php';
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/orders.php';
require_once __DIR__ . '/includes/payments.php';
require_once __DIR__ . '/includes/img-helper.php';
require_once __DIR__ . '/includes/seo.php';

cj_ensure_orders_schema($conn);
cj_expire_reservations($conn);

$activePage = 'track';
$prefillRef = preg_replace('/[^A-Za-z0-9\-]/', '', (string)($_GET['ref'] ?? $_POST['ref'] ?? '')) ?? '';
$inputPhone = trim((string)($_POST['phone'] ?? ''));

$errorMsg = '';
$trackedOrder = null;
$trackedItems = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!function_exists('cj_validate_csrf') || !cj_validate_csrf()) {
        $errorMsg = 'Session expired. Please refresh and try again.';
    } else {
        $cleanRef = preg_replace('/[^A-Za-z0-9\-]/', '', (string)($_POST['ref'] ?? '')) ?? '';
        $cleanDigits = preg_replace('/\D+/', '', $inputPhone);
        $last10 = strlen($cleanDigits) >= 10 ? substr($cleanDigits, -10) : $cleanDigits;

        if ($cleanRef === '' || strlen($last10) < 10) {
            $errorMsg = 'Please enter both your Receipt / Order Number and your 10-digit Mobile Number.';
        } else {
            $packed = cj_fetch_order_by_no($conn, $cleanRef);
            if ($packed && !empty($packed['order'])) {
                $dbPhoneDigits = preg_replace('/\D+/', '', (string)($packed['order']['customer_phone'] ?? ''));
                $dbLast10 = strlen($dbPhoneDigits) >= 10 ? substr($dbPhoneDigits, -10) : $dbPhoneDigits;
                if ($dbLast10 !== '' && hash_equals($dbLast10, $last10)) {
                    $trackedOrder = $packed['order'];
                    $trackedItems = $packed['items'];
                } else {
                    $errorMsg = 'No matching order found for that Receipt Number and Mobile Number.';
                }
            } else {
                $errorMsg = 'No matching order found for that Receipt Number and Mobile Number.';
            }
        }
    }
}

$seo = cj_merge_seo([
    'title' => 'Track Order | ChandraKala Jewellers',
    'description' => 'Track your ChandraKala Jewellers reservation or confirmed order status using your Receipt Number and Mobile Number.',
    'canonical' => cj_abs_url('track-order'),
    'robots' => 'noindex, nofollow',
]);
?>
<!DOCTYPE html>
<html lang="en-IN">
<head>
<?php include __DIR__ . '/includes/assets-head.php'; ?>
<?php include __DIR__ . '/includes/seo-head.php'; ?>
<style>
.cj-track-wrap {
    max-width: 620px;
    margin: 0 auto;
    padding: 24px 16px 72px;
}
.cj-track-card {
    background: var(--bg-card, #fff);
    border: 1px solid var(--border-color, #e5e7eb);
    border-radius: 12px;
    padding: 22px 18px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04);
}
.cj-track-input {
    width: 100%;
    padding: 11px 13px;
    border: 1px solid var(--border-color, #d1d5db);
    border-radius: 8px;
    font-size: 14px;
    background: var(--bg-light, #f9fafb);
    color: var(--text-primary, #111827);
    box-sizing: border-box;
}
.cj-track-badge {
    display: inline-block;
    font-size: 11px;
    font-weight: 700;
    padding: 4px 10px;
    border-radius: 6px;
    text-transform: uppercase;
    letter-spacing: 0.4px;
}
.cj-track-badge.is-confirmed { background: rgba(16,185,129,0.14); color: #047857; }
.cj-track-badge.is-reserved { background: rgba(212,175,55,0.16); color: #92400e; }
.cj-track-badge.is-closed { background: rgba(239,68,68,0.12); color: #b91c1c; }
</style>
</head>
<body>
<?php include __DIR__ . '/includes/header.php'; ?>

<main id="main-content" class="container cj-track-wrap page-enter">
    <div style="text-align:center;margin-bottom:20px;">
        <h1 style="font-family:'Playfair Display',serif;font-size:clamp(1.6rem,4vw,2.1rem);margin:0 0 6px;">Track Your Order</h1>
        <p style="font-size:13.5px;color:var(--text-secondary);margin:0;">
            Enter your <strong>Receipt / Order Number</strong> and <strong>Mobile Number</strong> to check live status—no account needed.
        </p>
    </div>

    <section class="cj-track-card">
        <form method="post" action="track-order" style="display:grid;gap:14px;">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
            <div>
                <label for="track-ref" style="display:block;font-size:12px;font-weight:700;margin-bottom:5px;color:var(--text-primary);">Receipt / Order Number</label>
                <input id="track-ref" name="ref" type="text" required maxlength="40" class="cj-track-input" placeholder="e.g. CJ-20261209-1234" value="<?= htmlspecialchars($prefillRef, ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <div>
                <label for="track-phone" style="display:block;font-size:12px;font-weight:700;margin-bottom:5px;color:var(--text-primary);">10-Digit Mobile Number</label>
                <input id="track-phone" name="phone" type="tel" required maxlength="16" class="cj-track-input" placeholder="Mobile number used at checkout" value="<?= htmlspecialchars($inputPhone, ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <?php if ($errorMsg !== ''): ?>
                <div role="alert" style="padding:10px 12px;border-radius:8px;background:rgba(239,68,68,0.1);border:1px solid rgba(239,68,68,0.25);color:#b91c1c;font-size:13px;font-weight:600;">
                    <?= htmlspecialchars($errorMsg) ?>
                </div>
            <?php endif; ?>
            <button type="submit" class="btn" style="width:100%;padding:12px;border-radius:8px;">Check Order Status</button>
        </form>
    </section>

    <?php if ($trackedOrder):
        $st = (string)($trackedOrder['status'] ?? 'reserved');
        $paySt = (string)($trackedOrder['payment_status'] ?? 'unpaid');
        $ordNo = (string)($trackedOrder['order_no'] ?? '');
        $badgeClass = $st === 'confirmed' ? 'is-confirmed' : (in_array($st, ['cancelled', 'expired', 'refunded'], true) ? 'is-closed' : 'is-reserved');
        $grandTotal = function_exists('cj_order_payable_rupees') ? cj_order_payable_rupees($trackedOrder) : (float)($trackedOrder['subtotal'] ?? 0);
        $waUrl = cj_whatsapp_order_url($trackedOrder, $trackedItems);

        // Fetch thumbnails cleanly
        $thumbMap = [];
        $pids = array_values(array_unique(array_filter(array_map(static fn($it) => (int)($it['product_id'] ?? 0), $trackedItems))));
        if (!empty($pids)) {
            $in = implode(',', $pids);
            $iq = $conn->query("SELECT id, image FROM jewellery_items WHERE id IN ({$in})");
            if ($iq) {
                while ($ir = $iq->fetch_assoc()) {
                    $thumbMap[(int)$ir['id']] = cj_img_url((string)$ir['image'], 120);
                }
            }
        }
    ?>
    <section class="cj-track-card" style="margin-top:20px;">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:10px;border-bottom:1px solid var(--border-color,#e5e7eb);padding-bottom:12px;">
            <div>
                <p style="margin:0;font-size:12px;color:var(--text-secondary);">Receipt Number</p>
                <p style="margin:2px 0 0;font-size:17px;font-weight:800;font-family:monospace;"><?= htmlspecialchars($ordNo) ?></p>
            </div>
            <span class="cj-track-badge <?= $badgeClass ?>"><?= htmlspecialchars($st) ?></span>
        </div>

        <div style="margin:14px 0;padding:12px;border-radius:8px;background:var(--bg-light,#f9fafb);border:1px solid var(--border-color,#e5e7eb);font-size:13px;line-height:1.55;">
            <?php if ($st === 'confirmed'): ?>
                <strong style="color:#047857;">Order Confirmed by Showroom</strong><br>
                Your order is confirmed. Our team will contact you on call/WhatsApp to coordinate shipping or pickup details.
            <?php elseif ($st === 'reserved'): ?>
                <strong style="color:#92400e;">Order Reserved (24-Hour Hold)</strong><br>
                <?php if (!empty($trackedOrder['reserved_until'])): ?>
                    Held until <strong><?= htmlspecialchars(cj_format_ist($trackedOrder['reserved_until'])) ?></strong>.
                <?php endif; ?>
                Complete payment online, at our Khedbrahma showroom, or via WhatsApp to confirm.
            <?php elseif ($st === 'expired'): ?>
                <strong style="color:#b91c1c;">Reservation Expired</strong><br>
                The 24-hour reservation window ended and the piece was released back to stock.
            <?php elseif ($st === 'cancelled'): ?>
                <strong style="color:#b91c1c;">Order Cancelled</strong><br>
                This order has been cancelled and stock released.
            <?php elseif ($st === 'refunded'): ?>
                <strong style="color:#b91c1c;">Order Refunded</strong><br>
                This order has been marked as refunded.
            <?php endif; ?>
        </div>

        <div style="margin:14px 0;">
            <p style="font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:0.5px;color:var(--text-secondary);margin:0 0 8px;">Items</p>
            <div style="display:grid;gap:10px;">
                <?php foreach ($trackedItems as $it):
                    $pid = (int)($it['product_id'] ?? 0);
                    $thumb = $thumbMap[$pid] ?? '';
                ?>
                <div style="display:flex;align-items:center;justify-content:space-between;gap:10px;padding:8px 10px;border:1px solid var(--border-color,#e5e7eb);border-radius:8px;">
                    <div style="display:flex;align-items:center;gap:10px;min-width:0;">
                        <?php if ($thumb !== ''): ?>
                            <img src="<?= htmlspecialchars($thumb, ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars((string)$it['product_name']) ?>" width="44" height="44" style="width:44px;height:44px;object-fit:cover;border-radius:6px;">
                        <?php endif; ?>
                        <div style="min-width:0;">
                            <?php if ($pid > 0): ?>
                                <a href="product?id=<?= $pid ?>" style="font-weight:600;font-size:13.5px;color:var(--text-primary);text-decoration:underline;"><?= htmlspecialchars((string)$it['product_name']) ?></a>
                            <?php else: ?>
                                <span style="font-weight:600;font-size:13.5px;"><?= htmlspecialchars((string)$it['product_name']) ?></span>
                            <?php endif; ?>
                            <div style="font-size:12px;color:var(--text-secondary);"><?= htmlspecialchars((string)$it['weight']) ?> g</div>
                        </div>
                    </div>
                    <strong style="font-size:13.5px;white-space:nowrap;">₹<?= number_format((float)$it['unit_price'], 0) ?></strong>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div style="display:flex;justify-content:space-between;align-items:center;padding-top:12px;border-top:1px solid var(--border-color,#e5e7eb);font-size:14px;">
            <span>Total (<?= htmlspecialchars(ucfirst($paySt)) ?>)</span>
            <strong style="font-size:16px;color:var(--primary-gold-dark,#b45309);">₹<?= number_format($grandTotal, 0) ?></strong>
        </div>

        <div style="display:flex;flex-wrap:wrap;gap:10px;margin-top:16px;">
            <?php if ($st === 'reserved' && $paySt !== 'paid' && cj_razorpay_configured()): ?>
                <a href="pay?ref=<?= urlencode($ordNo) ?>" class="btn" style="flex:1;text-align:center;border-radius:8px;">Pay Online Now</a>
            <?php endif; ?>
            <a href="<?= htmlspecialchars($waUrl, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener" class="btn" style="flex:1;text-align:center;background:#16a34a;border-color:#16a34a;color:#fff !important;border-radius:8px;">WhatsApp Shop</a>
            <a href="tel:+919427080359" class="btn btn-secondary" style="flex:1;text-align:center;border-radius:8px;">Call Showroom</a>
        </div>
    </section>
    <?php endif; ?>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
</body>
</html>
