<?php
require 'config/db.php';
require_once 'includes/img-helper.php';
require_once 'includes/pricing.php';
require_once 'includes/orders.php';
require_once 'includes/catalog.php';
require_once 'includes/recommend.php';
require_once 'includes/customers.php';

if (function_exists('cj_is_local_host') && cj_is_local_host()) {
    ini_set('display_errors', '1');
    ini_set('display_startup_errors', '1');
} else {
    ini_set('display_errors', '0');
    ini_set('display_startup_errors', '0');
}
error_reporting(E_ALL);
ini_set('log_errors', '1');

cj_expire_reservations($conn);

// Validate and get product ID
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    http_response_code(410);
    header('X-Robots-Tag: noindex, nofollow');
    if (file_exists(__DIR__ . '/404.php')) {
        include __DIR__ . '/404.php';
    } else {
        echo "410 - Product No Longer Available";
    }
    exit;
}

// Fetch product details
$product = $conn->query("SELECT * FROM jewellery_items WHERE id = $id")->fetch_assoc();
if (!$product) {
    http_response_code(410);
    header('X-Robots-Tag: noindex, nofollow');
    if (file_exists(__DIR__ . '/404.php')) {
        include __DIR__ . '/404.php';
    } else {
        echo "410 - Product No Longer Available";
    }
    exit;
}

$extras = cj_product_extra_images($conn, $id);
$gallery = cj_product_gallery_filenames($product, $extras);
$related = [];
$relatedHeading = 'Related pieces';
if (cj_feature('feat_ai_recs')) {
    $related = cj_recommend_products($conn, $product, cj_recs_limit());
    $relatedHeading = 'You may also like';
} elseif (cj_feature('feat_related')) {
    $related = cj_related_products($conn, $product, 4);
}
$reviews = cj_feature('feat_reviews') ? cj_approved_reviews($conn, $id) : [];
$reviewStats = cj_feature('feat_reviews') ? cj_review_stats($conn, $id) : ['count' => 0, 'avg' => 0.0];
$reviewFlash = (string) ($_SESSION['review_flash'] ?? '');
unset($_SESSION['review_flash']);
$cjCustomer = cj_customer_session();

// Fetch latest rates (cached)
$standard_rates = cj_get_standard_rates($conn);
$manual_rates = cj_get_manual_rates($conn);
$rates_to_use = $product['use_manual_rates'] ? $manual_rates : $standard_rates;

// Assign readable metal name
$metal_display = '';
switch ($product['metal_type']) {
    case 'gold':
        $metal_display = 'Gold';
        break;
    case 'silver':
        $metal_display = 'Silver';
        break;
    case 'silver_925':
        $metal_display = '925 Silver';
        break;
    default:
        $metal_display = 'Unknown';
}

// Price from shared includes/pricing.php (per 1g, same as gallery/cart)

// Calculate Auto Price (using standard rates for comparison)
$auto_price = calculate_price(
    $product['metal_type'],
    $product['weight'],
    $standard_rates
);
$rounded_auto_price = round($auto_price ?? 0);

// Determine the final price to display
$final_price_data = calculate_price(
    $product['metal_type'],
    $product['weight'],
    $rates_to_use
);
$final_price = round($final_price_data ?? 0);

// Display logic
$is_manual_rate = $product['use_manual_rates'];
$is_discounted = false;
$displayed_price = $final_price;

// If manual rates are used, check if the calculated manual price is less than the auto price
if ($is_manual_rate) {
    if ($final_price < $rounded_auto_price) {
        $is_discounted = true;
    }
}

require_once 'includes/seo.php';
$productUrl = cj_abs_url('product?id=' . (int)$product['id']);
$rawImage = trim((string)($product['image'] ?? ''));
$productImage = $rawImage !== ''
    ? cj_img_url($rawImage, 1200, 'uploads')
    : cj_abs_url('images/logo.png');

// Schema price: prefer display price, then auto rate price, then stored manual_price.
$manualDbPrice = isset($product['manual_price']) ? (float)$product['manual_price'] : 0;
$schemaPrice = (float)$final_price;
if ($schemaPrice <= 0 && $rounded_auto_price > 0) {
    $schemaPrice = (float)$rounded_auto_price;
}
if ($schemaPrice <= 0 && $manualDbPrice > 0) {
    $schemaPrice = $manualDbPrice;
}
$schemaFallbackPrice = max((float)$rounded_auto_price, $manualDbPrice, (float)$final_price);

$seoDesc = trim(preg_replace('/\s+/', ' ', strip_tags($product['description'] ?? '')));
$priceSnippet = $final_price > 0 ? ('₹' . number_format($final_price, 0)) : 'live showroom rate';
$metaDescBuilt = "Buy {$product['name']} ({$product['weight']}g {$metal_display}, {$priceSnippet}) at ChandraKala Jewellers, Civil Road, Khedbrahma.";
if ($seoDesc !== '') {
    $metaDescBuilt .= ' ' . rtrim($seoDesc, '.') . '.';
}
$metaDescBuilt .= ' Live IST rates & WhatsApp order.';
$seo = cj_merge_seo([
    'title' => $product['name'] . ' (' . $product['weight'] . 'g ' . $metal_display . ') | ChandraKala Jewellers Khedbrahma',
    'description' => $metaDescBuilt,
    'keywords' => $product['name'] . ', ' . $metal_display . ' jewellery Khedbrahma, ' . $product['weight'] . 'g ' . strtolower($metal_display) . ', buy ' . strtolower($metal_display) . ' jewellery Sabarkantha Gujarat, 916 hallmark gold, ChandraKala Jewellers',
    'canonical' => $productUrl,
    'modified_iso' => cj_format_ist_iso($standard_rates['updated_at'] ?? ($product['created_at'] ?? null)),
    'og_type' => 'product',
    'og_image' => $productImage,
    'schema' => [
        cj_product_schema([
            'id' => $product['id'],
            'name' => $product['name'],
            'description' => $seoDesc,
            'metal' => $metal_display,
            'price' => $schemaPrice,
            'fallback_price' => $schemaFallbackPrice,
            'url' => $productUrl,
            'image' => $productImage,
            'weight' => $product['weight'] ?? null,
            'sku' => $product['sku'] ?? '',
            'availability' => !empty($product['is_sold_out'])
                ? 'https://schema.org/OutOfStock'
                : ($schemaPrice > 0
                    ? 'https://schema.org/InStock'
                    : 'https://schema.org/PreOrder'),
            'aggregate_count' => $reviewStats['count'],
            'aggregate_avg' => $reviewStats['avg'],
            'reviews' => $reviews ?? [],
        ]),
        cj_breadcrumb_schema([
            ['name' => 'Home', 'url' => cj_abs_url('index1')],
            ['name' => 'Shop', 'url' => cj_abs_url('gallery')],
            ['name' => $product['name'], 'url' => $productUrl],
        ]),
        cj_local_business_schema(),
    ],
]);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<?php include 'includes/assets-head.php'; ?>
<?php include 'includes/seo-head.php'; ?>
    <style>
        .product-details-container {
            display: grid;
            grid-template-columns: 1fr;
            gap: 40px;
            padding: 20px 0;
        }
        @media (min-width: 768px) {
            .product-details-container {
                grid-template-columns: 1fr 1fr;
                text-align: left;
                align-items: start;
            }
        }
        .image-wrapper {
            background-color: #f9fafb;
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 20px;
            text-align: center;
            box-shadow: var(--shadow-sm);
        }
        .image-wrapper img {
            max-width: 100%;
            max-height: 420px;
            object-fit: contain;
            border-radius: 8px;
            cursor: zoom-in;
        }
        .product-thumbs {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 12px;
            justify-content: center;
        }
        .product-thumbs button {
            border: 2px solid var(--border-color);
            background: #fff;
            padding: 0;
            border-radius: 8px;
            cursor: pointer;
        }
        .product-thumbs button.is-active,
        .product-thumbs button:focus-visible {
            border-color: var(--primary-gold);
        }
        .product-thumbs img {
            width: 56px;
            height: 56px;
            object-fit: cover;
            border-radius: 6px;
            display: block;
        }
        .product-zoom-dialog {
            border: 0;
            padding: 0;
            background: transparent;
            max-width: min(92vw, 900px);
        }
        .product-zoom-dialog::backdrop {
            background: rgba(0,0,0,.72);
        }
        .product-zoom-dialog img {
            max-width: 92vw;
            max-height: 88vh;
            display: block;
            margin: 0 auto;
            border-radius: 8px;
        }
        .specs-table {
            width: 100%;
            font-size: 14px;
            border-collapse: collapse;
        }
        .specs-table th,
        .specs-table td {
            text-align: left;
            padding: 8px 0;
            border-bottom: 1px solid var(--border-color);
        }
        .related-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
            gap: 16px;
            margin-top: 16px;
        }
        .details-info {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }
        .product-title {
            font-family: 'Playfair Display', serif;
            font-size: 32px;
            font-weight: 700;
            color: var(--text-primary);
            margin: 0;
        }
        .product-meta {
            font-size: 14px;
            color: var(--text-secondary);
            display: flex;
            gap: 12px;
        }
        .product-description {
            font-size: 15px;
            color: var(--text-secondary);
            line-height: 1.6;
            margin: 10px 0;
            border-top: 1px solid var(--border-color);
            border-bottom: 1px solid var(--border-color);
            padding: 16px 0;
        }
        .price-badge {
            display: flex;
            align-items: baseline;
            gap: 10px;
        }
        .price-current {
            font-size: 28px;
            font-weight: 700;
            color: var(--text-primary);
        }
        .price-old {
            font-size: 20px;
            text-decoration: line-through;
            color: var(--text-light);
        }
        .discount-badge {
            background-color: #def7ec;
            color: #03543f;
            font-size: 12px;
            font-weight: 600;
            padding: 4px 8px;
            border-radius: 6px;
            margin-left: 8px;
        }
    </style>
</head>
<body class="has-sticky-cta">

<?php $activePage = 'shop'; include 'includes/header.php'; ?>

<main id="main-content" class="container page-enter">
    <nav class="page-trail" aria-label="Breadcrumb">
        <a href="index1">Home</a>
        <span aria-hidden="true">/</span>
        <a href="gallery">Shop</a>
        <span aria-hidden="true">/</span>
        <span><?= htmlspecialchars($product['name']) ?></span>
    </nav>
    <a href="gallery" class="back-link">&larr; Back to Shop</a>
    <div class="product-details-container reveal<?= !empty($product['is_sold_out']) ? ' is-sold-out' : '' ?>">
        <div class="image-wrapper">
            <?php if (!empty($product['is_sold_out'])): ?>
                <span class="sold-out-badge sold-out-badge-lg">Sold Out</span>
            <?php endif; ?>
            <span class="metal-badge metal-badge-<?= htmlspecialchars($product['metal_type']) ?>"><?= $metal_display ?></span>
            <?php $hero = $gallery[0] ?? $product['image']; ?>
            <img
                id="product-hero"
                class="product-hero<?= cj_feature('feat_zoom') ? ' is-zoomable' : '' ?>"
                src="<?= htmlspecialchars(cj_img_url($hero, 900)) ?>"
                data-full="<?= htmlspecialchars(cj_img_url($hero, 1400)) ?>"
                alt="<?= htmlspecialchars($product['name']) ?> — <?= htmlspecialchars($metal_display) ?> jewellery Khedbrahma"
                width="600"
                height="600"
                decoding="async"
                fetchpriority="high"
            >
            <?php if (count($gallery) > 1): ?>
            <div class="product-thumbs" role="list">
                <?php foreach ($gallery as $i => $fn): ?>
                    <button type="button" class="<?= $i === 0 ? 'is-active' : '' ?>" data-src="<?= htmlspecialchars(cj_img_url($fn, 900)) ?>" data-full="<?= htmlspecialchars(cj_img_url($fn, 1400)) ?>" aria-label="View photo <?= $i + 1 ?>">
                        <img src="<?= htmlspecialchars(cj_img_url($fn, 200)) ?>" alt="" width="56" height="56" loading="lazy" decoding="async">
                    </button>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
            <?php if (cj_feature('feat_zoom')): ?>
            <p class="text-xs text-gray-400 mt-2">Tap the photo to zoom</p>
            <?php endif; ?>
        </div>

        <div class="details-info">
            <h1 class="product-title"><?= htmlspecialchars($product['name']) ?></h1>
            <div class="product-meta">
                <span>Metal: <strong><?= $metal_display ?></strong></span>
                <span>&bull;</span>
                <span>Weight: <strong><?= htmlspecialchars($product['weight']) ?> g</strong></span>
                <?php if (!empty($product['is_sold_out'])): ?>
                    <span>&bull;</span>
                    <span class="text-sold-out"><strong>Sold Out</strong></span>
                <?php endif; ?>
            </div>

            <p class="product-description"><?= nl2br(htmlspecialchars($product['description'])) ?></p>

            <?php if (cj_feature('feat_product_specs')): ?>
            <table class="specs-table" aria-label="Product specifications">
                <tr><th>Metal</th><td><?= htmlspecialchars($metal_display) ?></td></tr>
                <tr><th>Weight</th><td><?= htmlspecialchars((string) $product['weight']) ?> g</td></tr>
                <?php if (trim((string) ($product['purity'] ?? '')) !== ''): ?>
                <tr><th>Purity</th><td><?= htmlspecialchars($product['purity']) ?></td></tr>
                <?php endif; ?>
                <?php if (trim((string) ($product['stone'] ?? '')) !== ''): ?>
                <tr><th>Stone</th><td><?= htmlspecialchars($product['stone']) ?></td></tr>
                <?php endif; ?>
                <?php if (trim((string) ($product['category'] ?? '')) !== ''): ?>
                <tr><th>Type</th><td><?= htmlspecialchars($product['category']) ?></td></tr>
                <?php endif; ?>
                <?php if (trim((string) ($product['dimensions'] ?? '')) !== ''): ?>
                <tr><th>Size</th><td><?= htmlspecialchars($product['dimensions']) ?></td></tr>
                <?php endif; ?>
                <?php if (trim((string) ($product['sku'] ?? '')) !== ''): ?>
                <tr><th>SKU</th><td><?= htmlspecialchars($product['sku']) ?></td></tr>
                <?php endif; ?>
                <?php if (!empty($product['created_at'])): ?>
                <tr><th>Listed On</th><td><?= htmlspecialchars(cj_format_ist($product['created_at'])) ?></td></tr>
                <?php endif; ?>
            </table>
            <?php endif; ?>

            <div class="price-badge">
                <?php if ($final_price > 0): ?>
                    <span class="price-current">₹<?= number_format($final_price, 0) ?></span>
                <?php else: ?>
                    <span class="price-current">Price not available</span>
                <?php endif; ?>
            </div>
            <?php
            $activeRateUpdated = $is_manual_rate ? ($manual_rates['updated_at'] ?? null) : ($standard_rates['updated_at'] ?? null);
            if (!empty($activeRateUpdated)):
            ?>
            <p style="font-size:12px;color:var(--text-secondary,#666);margin:-8px 0 0;">Live rate updated: <strong><?= htmlspecialchars(cj_format_ist($activeRateUpdated)) ?></strong></p>
            <?php endif; ?>

            <div class="product-actions" style="margin-top: 20px;">
                <?php if (!empty($product['is_sold_out'])): ?>
                    <span class="btn btn-sold-out" aria-disabled="true">Sold Out</span>
                    <a href="contact" class="btn btn-secondary">Ask for similar piece</a>
                <?php else: ?>
                    <button type="button" class="btn btn-secondary" onclick="addToCart(<?= (int)$product['id'] ?>, '<?= htmlspecialchars($product['name'], ENT_QUOTES) ?>')">Add to Cart</button>
                    <?php if (cj_feature('feat_wishlist')): ?>
                    <button type="button" id="wishlist-btn-detail" data-product-id="<?= (int)$product['id'] ?>" class="btn btn-secondary" onclick="toggleWishlist(<?= (int)$product['id'] ?>, '<?= htmlspecialchars($product['name'], ENT_QUOTES) ?>')">Wishlist</button>
                    <?php endif; ?>
                    <a href="buynow?id=<?= (int)$product['id'] ?>" class="btn">Buy Now!</a>
                <?php endif; ?>
            </div>
            <?php
                $waDigits = function_exists('cj_shop_whatsapp_digits') ? cj_shop_whatsapp_digits() : '919427080359';
                $phoneHref = '+' . $waDigits;
                $phoneDisplay = function_exists('cj_shop_phone_display') ? cj_shop_phone_display() : '+91 9427080359';
                $waPriceText = $final_price > 0 ? ('₹' . number_format($final_price, 0)) : 'Live Rate';
                $waMsg = rawurlencode("Namaste ChandraKala Jewellers! I am interested in:\n*Item:* {$product['name']}\n*Metal:* {$metal_display} ({$product['weight']}g)\n*Price:* {$waPriceText}\n*Link:* {$productUrl}\nPlease share video inspection / booking details.");
            ?>
            <div class="product-concierge-actions" style="display:flex;flex-wrap:wrap;gap:10px;margin-top:12px;">
                <a href="https://wa.me/<?= htmlspecialchars($waDigits, ENT_QUOTES, 'UTF-8') ?>?text=<?= $waMsg ?>" target="_blank" rel="noopener" data-track-cta="whatsapp" class="btn" style="background:#16a34a;color:#fff !important;border-color:#16a34a;border-radius:6px;display:inline-flex;align-items:center;gap:6px;text-decoration:none;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>
                    Enquire / Video Call on WhatsApp
                </a>
                <a href="tel:<?= htmlspecialchars($phoneHref, ENT_QUOTES, 'UTF-8') ?>" data-track-cta="call" class="btn btn-secondary" style="border-radius:6px;display:inline-flex;align-items:center;gap:6px;text-decoration:none;">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                    Call <?= htmlspecialchars($phoneDisplay, ENT_QUOTES, 'UTF-8') ?>
                </a>
            </div>
            <p style="font-size:12px;color:var(--text-secondary,#666);margin:14px 0 0;line-height:1.55;">
                <strong>Shipping &amp; Exchange:</strong> Shipping details &amp; charges are confirmed on call after booking. No return policy; exchange within 7 days (online) or 15 days in-store (unused ready-stock with invoice; custom items excluded). <a href="policies" style="color:#b8860b;font-weight:600;">Full Policies &rarr;</a>
            </p>
        </div>
    </div>

    <?php
    $prodFaqs = function_exists('cj_product_faqs') ? cj_product_faqs((string)($product['metal_type'] ?? 'gold')) : [];
    if ($prodFaqs):
    ?>
    <section aria-labelledby="prod-faq-heading" style="margin-top:40px;background:var(--surface,#fff);border:1px solid var(--border-color,#e5e7eb);border-radius:14px;padding:1.5rem;">
        <div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:10px;margin-bottom:0.75rem;">
            <h2 id="prod-faq-heading" class="product-title" style="font-size:22px;margin:0;">Buyer Questions &amp; Purity Guide</h2>
            <a href="faq" style="font-size:0.88rem;color:#b8860b;font-weight:600;text-decoration:none;">View All FAQs &rarr;</a>
        </div>
        <?php foreach ($prodFaqs as $pf): ?>
            <details style="border-bottom:1px solid var(--border-color,#e5e7eb);padding:0.75rem 0;">
                <summary style="font-weight:600;cursor:pointer;color:var(--text-primary,#111827);"><?= htmlspecialchars($pf['q']) ?></summary>
                <p style="margin:0.5rem 0 0;color:var(--text-secondary,#4b5563);line-height:1.6;font-size:0.93rem;"><?= htmlspecialchars($pf['a']) ?></p>
            </details>
        <?php endforeach; ?>
        <form id="cjProdAskForm" style="margin-top:1.15rem;display:flex;flex-wrap:wrap;gap:8px;align-items:center;">
            <input type="text" name="question" required minlength="5" maxlength="500" placeholder="Ask a question about <?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?> (weight, HUID, making charges)..." style="flex:1 1 260px;padding:0.65rem 0.9rem;border:1px solid var(--border-color,#d1d5db);border-radius:8px;font-size:0.9rem;">
            <button type="submit" class="btn" style="background:#16a34a;border-color:#16a34a;color:#fff;border-radius:8px;">Ask on WhatsApp</button>
        </form>
        <script>
        (function(){
            var f = document.getElementById('cjProdAskForm');
            if (!f) return;
            f.addEventListener('submit', function(e){
                e.preventDefault();
                var q = (f.question.value || '').trim();
                var fd = new FormData();
                fd.append('question', q);
                fd.append('product_id', '<?= (int)$product['id'] ?>');
                fd.append('source_page', 'product');
                fetch('api/ask-question.php', { method: 'POST', body: fd }).catch(function(){});
                var msg = 'Namaste, I have a question about <?= addslashes((string)$product['name']) ?> (ID #<?= (int)$product['id'] ?>): ' + q;
                window.open('https://wa.me/<?= htmlspecialchars($waDigits, ENT_QUOTES, 'UTF-8') ?>?text=' + encodeURIComponent(msg), '_blank', 'noopener');
            });
        })();
        </script>
    </section>
    <?php endif; ?>

    <?php if ($related): ?>
    <section class="related-section" aria-labelledby="related-heading" style="margin-top:48px;">
        <h2 id="related-heading" class="product-title" style="font-size:24px;"><?= htmlspecialchars($relatedHeading) ?></h2>
        <div class="related-grid">
            <?php foreach ($related as $rel): ?>
                <a href="product?id=<?= (int) $rel['id'] ?>" class="cj-rec-card reveal" style="text-decoration:none;color:inherit;">
                    <img src="<?= htmlspecialchars(cj_img_url($rel['image'], 400)) ?>" alt="<?= htmlspecialchars($rel['name']) ?>" width="200" height="200" loading="lazy" decoding="async">
                    <p class="cj-rec-name"><?= htmlspecialchars($rel['name']) ?></p>
                    <p class="cj-rec-meta"><?= htmlspecialchars((string) $rel['weight']) ?> g<?= !empty($rel['cached_price']) ? ' · ₹' . number_format((float) $rel['cached_price'], 0) : '' ?></p>
                </a>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>

    <?php if (cj_feature('feat_reviews')): ?>
    <section class="reviews-section" aria-labelledby="reviews-heading" style="margin-top:48px;margin-bottom:40px;">
        <h2 id="reviews-heading" class="product-title" style="font-size:24px;">Reviews</h2>
        <?php if ($reviewStats['count'] > 0): ?>
            <p style="color:var(--text-secondary);"><?= htmlspecialchars((string) $reviewStats['avg']) ?> / 5 from <?= (int) $reviewStats['count'] ?> review<?= $reviewStats['count'] === 1 ? '' : 's' ?></p>
        <?php endif; ?>
        <?php if ($reviewFlash !== ''): ?>
            <p class="text-sm" style="color:#047857;margin:12px 0;"><?= htmlspecialchars($reviewFlash) ?></p>
        <?php endif; ?>
        <div style="display:grid;gap:12px;margin:16px 0;">
            <?php if (!$reviews): ?>
                <p style="color:var(--text-secondary);">No reviews yet. Be the first to share how this piece looks.</p>
            <?php else: foreach ($reviews as $rev): ?>
                <article style="border:1px solid var(--border-color);border-radius:12px;padding:12px 16px;">
                    <p style="font-weight:600;"><?= htmlspecialchars($rev['customer_name']) ?> · <?= str_repeat('★', (int) $rev['rating']) ?><?= str_repeat('☆', 5 - (int) $rev['rating']) ?></p>
                    <p style="margin-top:6px;color:var(--text-secondary);"><?= htmlspecialchars($rev['comment']) ?></p>
                </article>
            <?php endforeach; endif; ?>
        </div>
        <form method="post" action="review-submit" id="review-form" style="max-width:480px;">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
            <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
            <input type="text" name="website" tabindex="-1" autocomplete="off" style="position:absolute;left:-9999px;" aria-hidden="true">
            <label class="block text-xs font-semibold" style="display:block;margin-bottom:6px;">Your name
                <input name="customer_name" required maxlength="80" class="p-3 border rounded-xl w-full" style="display:block;width:100%;margin-top:4px;padding:10px;border:1px solid var(--border-color);border-radius:10px;" value="<?= htmlspecialchars($cjCustomer['name'] ?? '') ?>">
            </label>
            <label class="block text-xs font-semibold" style="display:block;margin:12px 0 6px;">Rating
                <select name="rating" style="display:block;margin-top:4px;padding:10px;border-radius:10px;border:1px solid var(--border-color);">
                    <option value="5">5 — Excellent</option>
                    <option value="4">4 — Very good</option>
                    <option value="3">3 — Good</option>
                    <option value="2">2 — Fair</option>
                    <option value="1">1 — Poor</option>
                </select>
            </label>
            <label class="block text-xs font-semibold" style="display:block;margin:12px 0 6px;">Review
                <textarea name="comment" required maxlength="800" rows="3" style="display:block;width:100%;margin-top:4px;padding:10px;border:1px solid var(--border-color);border-radius:10px;"></textarea>
            </label>
            <button type="submit" class="btn" style="margin-top:12px;">Submit review</button>
        </form>
    </section>
    <?php endif; ?>
</main>

<dialog id="product-zoom" class="product-zoom-dialog" aria-label="Zoomed product photo">
    <img id="product-zoom-img" alt="">
</dialog>

<?php if (empty($product['is_sold_out'])): ?>
<div class="product-sticky-cta" aria-label="Quick actions">
    <button type="button" class="btn btn-secondary" onclick="addToCart(<?= (int)$product['id'] ?>, '<?= htmlspecialchars($product['name'], ENT_QUOTES) ?>')">Add to Cart</button>
    <a href="buynow?id=<?= (int)$product['id'] ?>" class="btn">Buy Now!</a>
</div>
<?php else: ?>
<div class="product-sticky-cta" aria-label="Sold out actions">
    <span class="btn btn-sold-out" aria-disabled="true">Sold Out</span>
    <a href="gallery" class="btn btn-secondary">Browse Shop</a>
</div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
<script>
(function () {
    var hero = document.getElementById('product-hero');
    var dialog = document.getElementById('product-zoom');
    var zoomImg = document.getElementById('product-zoom-img');
    if (hero && dialog && zoomImg && hero.classList.contains('is-zoomable')) {
        hero.addEventListener('click', function () {
            zoomImg.src = hero.getAttribute('data-full') || hero.src;
            zoomImg.alt = hero.alt;
            if (typeof dialog.showModal === 'function') dialog.showModal();
        });
        dialog.addEventListener('click', function () { dialog.close(); });
    }
    document.querySelectorAll('.product-thumbs button').forEach(function (btn) {
        btn.addEventListener('click', function () {
            document.querySelectorAll('.product-thumbs button').forEach(function (b) { b.classList.remove('is-active'); });
            btn.classList.add('is-active');
            if (hero) {
                hero.src = btn.getAttribute('data-src');
                hero.setAttribute('data-full', btn.getAttribute('data-full') || '');
            }
        });
    });
})();
</script>
</body>
</html>
