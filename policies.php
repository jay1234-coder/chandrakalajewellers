<?php
require_once __DIR__ . '/includes/security.php';
require_once __DIR__ . '/includes/seo.php';

$activePage = '';
$b = cj_business_info();
$pol = cj_policies();

$seo = cj_merge_seo([
    'title' => 'Shipping, Exchange, Hallmark & Privacy Policies | ChandraKala Jewellers',
    'description' => 'Official shipping, no-return / 7-day online & 15-day in-store exchange policy, BIS 916 HUID hallmarking, and privacy details for ChandraKala Jewellers, Khedbrahma.',
    'keywords' => 'ChandraKala Jewellers policy, shipping policy, exchange policy, BIS 916 HUID, terms and conditions, privacy policy Khedbrahma',
    'canonical' => cj_abs_url('policies'),
    'schema' => [
        cj_local_business_schema(),
        cj_breadcrumb_schema([
            ['name' => 'Home', 'url' => cj_abs_url('index1')],
            ['name' => 'Policies', 'url' => cj_abs_url('policies')],
        ]),
    ],
]);
?>
<!DOCTYPE html>
<html lang="en-IN">
<head>
<?php include __DIR__ . '/includes/assets-head.php'; ?>
<?php include __DIR__ . '/includes/seo-head.php'; ?>
<style>
.cj-pol-wrap { max-width: 820px; margin: 0 auto; padding: 24px 16px 72px; line-height: 1.7; }
.cj-pol-card {
    background: var(--bg-card, #fff);
    border: 1px solid var(--border-color, #e5e7eb);
    border-radius: 12px;
    padding: 20px;
    margin-bottom: 16px;
}
.cj-pol-card h2 {
    font-family: 'Playfair Display', serif;
    font-size: 1.25rem;
    margin: 0 0 8px;
    color: var(--text-primary, #111827);
}
.cj-pol-card p, .cj-pol-card li {
    font-size: 0.94rem;
    color: var(--text-secondary, #4b5563);
}
</style>
</head>
<body>
<?php include __DIR__ . '/includes/header.php'; ?>

<main id="main-content" class="container cj-pol-wrap page-enter">
    <div style="text-align:center;margin-bottom:24px;">
        <h1 style="font-family:'Playfair Display',serif;font-size:clamp(1.7rem,4vw,2.2rem);margin:0 0 8px;">Showroom &amp; Online Store Policies</h1>
        <p style="font-size:0.95rem;color:var(--text-secondary);margin:0;">
            Clear, honest terms for ChandraKala Jewellers (operating under this name since 2014; <?= htmlspecialchars($pol['heritage']) ?>).
        </p>
    </div>

    <section class="cj-pol-card">
        <h2>1. Shipping &amp; Delivery Policy</h2>
        <p><?= htmlspecialchars($pol['shipping']) ?></p>
        <p>Before dispatch, our team can also share live digital scale weighing and hallmark photos/video via WhatsApp during showroom hours.</p>
    </section>

    <section class="cj-pol-card">
        <h2>2. Return &amp; Exchange Policy</h2>
        <p><?= htmlspecialchars($pol['exchange']) ?></p>
    </section>

    <section class="cj-pol-card">
        <h2>3. BIS 916 HUID Hallmarking, Silver Purity &amp; Rate Transparency</h2>
        <p>We offer <?= htmlspecialchars($pol['hallmark']) ?>. Lightweight gold items exempt under BIS weight thresholds are billed with exact declared purity. Customers can inspect the hallmark in-store or request verification on call/WhatsApp video.</p>
        <p>Daily showroom rates clearly distinguish between <strong>24K Pure Gold (999)</strong> (for investment coins/bars) and <strong>22K (916) Gold</strong> (<code>24K &times; 0.9166</code>, best for wearable ornaments). <?= htmlspecialchars($pol['making']) ?></p>
        <p><?= htmlspecialchars($pol['silver']) ?></p>
    </section>

    <section class="cj-pol-card">
        <h2>4. Old Gold Exchange &amp; Cash Buyback</h2>
        <p><?= htmlspecialchars($pol['old_gold']) ?></p>
    </section>

    <section class="cj-pol-card">
        <h2>5. Reservations, Hours &amp; Privacy</h2>
        <p>Unpaid online reservations are held for 24 hours unless confirmed earlier. <?= htmlspecialchars($pol['hours']) ?></p>
        <p>Customer name, mobile number, and delivery address collected during checkout or WhatsApp enquiry are used strictly for order processing, invoicing, and customer support.</p>
    </section>

    <section class="cj-pol-card">
        <h2>6. Billing, Custom Orders &amp; Showroom Repairs</h2>
        <ul>
            <li><strong>Itemized GST Invoice:</strong> Lists GSTIN, HSN code, invoice date, delivery/handover schedule, customer name &amp; contact, PAN details (where applicable), gross weight, net gold weight, purity (<code>22K916</code>), rate/gram, percentage making charges, HUID number, discount (if applied), 3% GST, and payment/exchange settlement details.</li>
            <li><strong>Custom Made-to-Order Jewellery:</strong> <?= htmlspecialchars($pol['custom_orders']) ?></li>
            <li><strong>Resizing, Repair &amp; Polishing:</strong> <?= htmlspecialchars($pol['repairs']) ?></li>
            <li><strong>Payment Modes:</strong> Verified UPI, NEFT/RTGS, bank transfer, online checkout, and showroom payments directly to the registered ChandraKala Jewellers business account.</li>
        </ul>
    </section>

    <section class="cj-pol-card">
        <h2>7. Contact &amp; Grievance Details</h2>
        <p>
            <strong><?= htmlspecialchars($b['name']) ?></strong><br>
            <?= htmlspecialchars($b['street']) ?>, <?= htmlspecialchars($b['locality']) ?>-<?= htmlspecialchars($b['postal']) ?>, <?= htmlspecialchars($b['district']) ?>, <?= htmlspecialchars($b['region']) ?><br>
            Showroom Hours: Tuesday – Sunday, 9:00 AM – 8:30 PM IST (Closed Monday)<br>
            Phone / WhatsApp: <a href="tel:<?= htmlspecialchars($b['phone']) ?>"><?= htmlspecialchars($b['phone_display']) ?></a><br>
            Email: <a href="mailto:<?= htmlspecialchars($b['email']) ?>"><?= htmlspecialchars($b['email']) ?></a>
        </p>
    </section>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
</body>
</html>
