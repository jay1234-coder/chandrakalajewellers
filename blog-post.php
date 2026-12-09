<?php
require_once __DIR__ . '/includes/security.php';
$activePage = 'blog';

$posts = [
    'jewellery-care-tips' => [
        'tag' => 'Care Tips',
        'title' => 'Jewellery Care Tips',
        'lead' => 'Jewellery is not just an accessory; it is a reflection of your personality and style. To keep your jewellery looking its best, follow these essential care tips from ChandraKala Jewellers.',
        'body' => [
            ['Store Properly', 'Always store your jewellery in a dry place, preferably in a soft cloth or a jewellery box to prevent scratches.'],
            ['Avoid Chemicals', 'Keep your jewellery away from harsh chemicals, perfumes, and lotions that can tarnish or damage the metal and stones.'],
            ['Regular Cleaning', 'Clean your jewellery regularly with a soft cloth. For deeper cleaning, use a mild soap solution and a soft brush.'],
            ['Avoid Water', 'Remove your jewellery before swimming or showering to avoid exposure to chlorine or saltwater.'],
            ['Professional Maintenance', 'Consider taking your jewellery to a professional jeweller for maintenance and repairs at least once a year.'],
        ],
    ],
    'choosing-the-right-gold' => [
        'tag' => 'Buying Guide',
        'title' => 'Choosing the Right Gold',
        'lead' => 'Buying gold should feel clear and confident. Here is a simple guide to purity, hallmarking, and what affects the final price.',
        'body' => [
            ['Know the Purity', '916 gold (22K) is a popular choice for traditional jewellery — it balances purity with durability for everyday and occasion wear.'],
            ['Look for Hallmarking', 'Hallmarked jewellery confirms purity standards. Always ask about hallmark details when you purchase.'],
            ['Understand Making Charges', 'The final price includes metal value plus making charges. We are transparent about how rates are calculated in our store.'],
            ['Choose for Lifestyle', 'Daily wear pieces benefit from sturdy designs; statement pieces can be more ornate for celebrations.'],
            ['Ask Us', 'Our team in Khedbrahma is happy to help you compare options and find the right weight and design for your budget.'],
        ],
    ],
    'jewellery-for-every-occasion' => [
        'tag' => 'Style',
        'title' => 'Jewellery for Every Occasion',
        'lead' => 'The right piece elevates every moment — from a quiet day at work to a wedding celebration. Here is how to match jewellery to the occasion.',
        'body' => [
            ['Daily Elegance', 'Lightweight gold or silver designs keep you polished without weighing you down through a busy day.'],
            ['Festive Wear', 'Layered necklaces, statement earrings, and coordinated sets bring traditional sparkle to festivals.'],
            ['Weddings & Rituals', 'Heirloom-inspired sets and bridal favourites make lasting memories — visit our catalogue for design inspiration.'],
            ['Gifting', 'A thoughtfully chosen pendant or bangle is a timeless gift. Tell us the occasion and we will suggest options.'],
            ['Personal Touch', 'Custom design references from our catalogue can be crafted to suit your taste — ask us in store or on WhatsApp.'],
        ],
    ],
    'jewellers-in-khedbrahma-guide' => [
        'tag' => 'Local Guide',
        'title' => 'Finding Jewellers in Khedbrahma',
        'lead' => 'Searching for jewellers, jewellery shops, or “jewellers near me” in Khedbrahma? Here is how locals choose a trusted gold and silver store in Sabarkantha — and how ChandraKala Jewellers on Civil Road helps.',
        'body' => [
            ['Check the location', 'A clear Google Maps listing and Civil Road address (Opp. Bhoomi Complex) make visits easy for families across Khedbrahma.'],
            ['Ask about rates', 'Transparent 916 gold and silver rates — published and explained — build trust before you buy.'],
            ['See real stock', 'Browse our online gallery for gold, silver, and 925 pieces, then confirm on WhatsApp or in store.'],
            ['Custom designs', 'Use our design catalogue when you want something crafted for weddings or personal gifts.'],
            ['Same brand, many spellings', 'ChandraKala and Chandrakala Jewellers are the same family store — search either name on Maps to find us.'],
        ],
    ],
    'magmala-gold-design-guide' => [
        'tag' => 'Gujarati Gold',
        'title' => 'Gold Magmala Design & Buying Guide',
        'lead' => 'Gold Magmala necklaces are among the most searched traditional Gujarati ornaments. Here is how to choose the right 22K gold Magmala design, weight, and 916 HUID purity.',
        'body' => [
            ['Traditional Bead & Gold Craft', 'A Gujarati gold Magmala combines hand-crafted 22K gold beads, filigree motifs, and auspicious black beads for daily and festive wear.'],
            ['Weight & Comfort', 'Lightweight Magmala chains offer everyday comfort, while heavier multi-strand bridal Magmala designs pair effortlessly with silk sarees.'],
            ['Live 22K Pricing', 'Always calculate metal cost using the live 22K (916) rate (24K pure rate × 0.9166) multiplied by the verified net gold weight.'],
            ['BIS 916 HUID Stamp', 'Verify the 6-digit alphanumeric HUID code on the clasp or pendant using the official BIS Care app before finalizing your purchase.'],
            ['Live Video Inspection', 'Message ChandraKala Jewellers on WhatsApp (+91 9427080359) to inspect current Magmala designs on a live video call with digital scale weighing.'],
        ],
    ],
    'gold-butti-baliya-purity-guide' => [
        'tag' => 'Earrings Guide',
        'title' => '22K Gold Butti & Baliya Price Guide',
        'lead' => 'Looking up Gold Butti price or Gold Baliya designs in Gujarat? Learn what determines earring pricing, screw-back durability, and 916 purity.',
        'body' => [
            ['Gold Butti Styles', 'From classic everyday floral Gold Butti studs to Kundan and antique temple Jhumkis, 22K gold offers rich colour and lasting strength.'],
            ['Traditional Baliya', 'Gold Baliya hoop earrings remain a staple across Sabarkantha and North Gujarat for both daily wear and auspicious gifting.'],
            ['How Price Is Calculated', 'Transparent pricing equals (Net Gold Weight × Today’s 22K Rate) + itemized craftsmanship making charges + applicable GST.'],
            ['Secure Locking', 'Check the screw-post (pech) or hinged Baliya clasp carefully for everyday security, especially on heirloom pairs.'],
            ['Browse Ready Stock', 'View ready-to-ship Gold Butti and Baliya designs in our online shop or request custom weights from our catalogue.'],
        ],
    ],
    'gujarati-bridal-hathpan-dokiya-guide' => [
        'tag' => 'Bridal Heritage',
        'title' => 'Bridal Hathpan, Dokiya & Patala Guide',
        'lead' => 'Planning a Gujarati Panetar or Gharchola bridal trousseau? Discover how 22K Gold Dokiya, Hathpan, Patala, and Pichodi complete the heritage look.',
        'body' => [
            ['Dokiya & Tanmaniya', 'The signature Gujarati Dokiya (Dokiyu) and Jadtar Mangalsutra anchor the bridal neckline with intricate meenakari and fine goldwork.'],
            ['Hathpan (Hathphool)', 'A traditional 22K gold Hathpan links delicate finger rings to a wrist bracelet via fine gold chains—crafted to exact wrist measurements.'],
            ['Patala & Pichodi Bangles', 'Pair red-and-white bridal Choodla with solid 22K gold Patala and Pichodi bangles crafted by hereditary Gujarati goldsmiths.'],
            ['Rani Haar & Damini', 'Complete the ensemble with a layered Rani Haar necklace and Damini (Maang Tikka) matched in colour and antique finish.'],
            ['Custom Bridal Orders', 'Book a private WhatsApp video consultation or visit our Civil Road showroom in Khedbrahma to plan custom bridal weights.'],
        ],
    ],
    '24k-vs-22k-916-huid-verification-guide' => [
        'tag' => 'Purity & Rates',
        'title' => '24K vs 22K (916) Gold & HUID Guide',
        'lead' => 'Confused between 24K pure bullion rates and 22K (916) jewellery rates? Here is the exact math and how to verify BIS HUID purity in 30 seconds.',
        'body' => [
            ['24K Pure Gold (999)', '24K gold is 99.9% pure bullion used for coins, bars, and daily market rate benchmarks—too soft for intricate studded ornaments.'],
            ['22K Jewellery Rate Formula', '22K (916) gold contains 91.66% pure gold alloyed for strength. Its metal rate is calculated directly as Today’s 24K Rate × 0.9166.'],
            ['What 6-Digit HUID Means', 'Every BIS-certified 916 gold piece carries a unique 6-character alphanumeric HUID laser-stamped alongside the BIS triangle and 916 mark.'],
            ['Verify on BIS Care App', 'Open the Government of India BIS Care app, tap Verify HUID, enter the 6-digit code, and confirm jeweller name, purity, and assay date.'],
            ['Check Live Gujarat Rates', 'Track updated daily IST rates for 24K, 22K (916), 999 Silver, and 925 Sterling Silver anytime on our Gold Rate page.'],
        ],
    ],
];

$slug = $_GET['slug'] ?? 'jewellery-care-tips';
if (!isset($posts[$slug])) {
    $slug = 'jewellery-care-tips';
}
$post = $posts[$slug];
require_once 'includes/seo.php';
$postUrl = cj_abs_url('blog-post?slug=' . urlencode($slug));
$leadLen = function_exists('mb_strlen') ? mb_strlen($post['lead']) : strlen($post['lead']);
$leadShort = function_exists('mb_substr') ? mb_substr($post['lead'], 0, 155) : substr($post['lead'], 0, 155);
$seo = cj_merge_seo([
    'title' => $post['title'] . ' | ChandraKala Jewellers Blog',
    'description' => $post['lead'] . ' Expert jewellery guidance from ChandraKala Jewellers, Civil Road, Khedbrahma, Sabarkantha, Gujarat.',
    'keywords' => $post['title'] . ', jewellery tips Khedbrahma, gold silver care Gujarat, ChandraKala Jewellers blog',
    'canonical' => $postUrl,
    'og_type' => 'article',
    'schema' => [
        cj_article_schema([
            'title' => $post['title'],
            'description' => $post['lead'],
            'url' => $postUrl,
            'date' => '2024-06-01',
            'modified' => date('Y-m-d'),
        ]),
        cj_breadcrumb_schema([
            ['name' => 'Home', 'url' => cj_abs_url('index1')],
            ['name' => 'Blog', 'url' => cj_abs_url('blog')],
            ['name' => $post['title'], 'url' => $postUrl],
        ]),
    ],
]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<?php include 'includes/assets-head.php'; ?>
<?php include 'includes/seo-head.php'; ?>
</head>
<body>

<?php include 'includes/header.php'; ?>

<main class="container">
    <article class="blog-article reveal">
        <a href="blog" class="back-link">&larr; Back to Blog</a>
        <div class="article-meta">
            <span class="tag" style="color: var(--primary-gold-dark); font-weight: 600; letter-spacing: 1px; text-transform: uppercase; font-size: 11px;"><?= htmlspecialchars($post['tag']) ?></span>
            <span>ChandraKala Jewellers</span>
        </div>
        <h1><?= htmlspecialchars($post['title']) ?></h1>
        <p class="lead"><?= htmlspecialchars($post['lead']) ?></p>
        <div class="article-hero-img" role="img" aria-label="<?= htmlspecialchars($post['title']) ?>"></div>
        <ul>
            <?php foreach ($post['body'] as $item): ?>
                <li><strong><?= htmlspecialchars($item[0]) ?>:</strong> <?= htmlspecialchars($item[1]) ?></li>
            <?php endforeach; ?>
        </ul>
        <div style="margin-top: 36px; display: flex; flex-wrap: wrap; gap: 12px;">
            <a href="gallery" class="btn">Explore Shop</a>
            <a href="contact" class="btn btn-secondary">Contact Us</a>
        </div>
    </article>
</main>

<?php include 'includes/footer.php'; ?>

</body>
</html>
