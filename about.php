<?php
require_once __DIR__ . '/includes/security.php';
$activePage = 'about';
require_once 'includes/seo.php';
$b = cj_business_info();
$seo = cj_merge_seo([
    'title' => 'About ChandraKala Jewellers | Trusted Jeweller in Gujarat — Khedbrahma Showroom',
    'description' => 'About ChandraKala Jewellers — a 3-generation family jeweller in Gujarat (since 2014 under this name) offering BIS 916 HUID hallmarked gold, pure silver & 925 sterling silver with live daily IST rates and WhatsApp consultation.',
    'keywords' => 'about ChandraKala Jewellers, jeweller in gujarat, top jeweller in gujarat, Chandrakala Jewellers Khedbrahma, family jewellers Sabarkantha, gold shop Civil Road history',
    'canonical' => cj_abs_url('about'),
    'schema' => [
        cj_local_business_schema(),
        cj_website_schema(),
        cj_breadcrumb_schema([
            ['name' => 'Home', 'url' => cj_abs_url('index1')],
            ['name' => 'About', 'url' => cj_abs_url('about')],
        ]),
        cj_faq_schema(cj_default_faqs()),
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
    <div class="page-hero reveal">
        <h1>About ChandraKala Jewellers</h1>
        <p>A trusted jeweller in Gujarat crafting pure 916 gold and silver with heritage and care.</p>
    </div>

    <section class="reveal" style="max-width:780px;margin:0 auto 2.5rem;line-height:1.75;">
        <p><strong>ChandraKala Jewellers</strong> (also known as <strong>Chandrakala Jewellers</strong>) is a three-generation family-owned <strong>jeweller in Gujarat</strong> (operating under the name ChandraKala Jewellers since 2014), with our flagship showroom located Opposite Bhoomi Complex on Civil Road, Khedbrahma, Sabarkantha (PIN 383255). Families across Sabarkantha, North Gujarat, and major cities including Ahmedabad, Surat, Vadodara, Rajkot, and Gandhinagar trust us for BIS 916 HUID hallmarked gold jewellery (as per BIS norms), pure 999 fine silver, 925 sterling silver, and handcrafted bridal ornaments priced transparently against daily IST bullion rates.</p>

        <h2 style="font-family:var(--font-serif, 'Playfair Display', serif);margin:1.75rem 0 0.75rem;font-size:1.35rem;">Three Generations of Direct Goldsmith Craftsmanship</h2>
        <p>Unlike impersonal retail chains with layered corporate overheads, ChandraKala Jewellers works directly with experienced Gujarati karigars (goldsmiths). Every bridal set, <em>Dokiya</em>, <em>Magmala</em>, <em>Tanmaniya</em>, <em>Patala</em>, <em>Pichodi</em>, <em>Hathpan</em>, and <em>Gold Butti</em> is crafted for durability, clean finishing, and cultural authenticity. Whether you select a ready-to-ship design from our online collection or request a custom weight from our design catalogue, our family team oversees every gram from workshop bench to final hallmarking.</p>

        <h2 style="font-family:var(--font-serif, 'Playfair Display', serif);margin:1.75rem 0 0.75rem;font-size:1.35rem;">BIS 916 HUID Purity &amp; Transparent Billing</h2>
        <p>We provide BIS 916 HUID hallmarked gold jewellery (as per BIS norms, with lightweight &lt;2g items billed with exact declared purity). Every HUID-stamped piece carries a laser-engraved 6-digit alphanumeric <strong>HUID (Hallmark Unique Identification)</strong> code that buyers can independently verify on the Government of India’s official <strong>BIS Care</strong> mobile app.</p>
        <p>Our live showroom board rates distinguish clearly between <strong>24K Pure Gold (999 bullion)</strong> and <strong>22K (916) BIS Hallmark Jewellery</strong> (calculated as <code>24K &times; 0.9166</code>), alongside live 999 Silver and 925 Sterling Silver rates per gram. Every invoice itemizes net metal weight, daily rate, craftsmanship making charges, and applicable GST clearly with zero hidden deductions.</p>

        <h2 style="font-family:var(--font-serif, 'Playfair Display', serif);margin:1.75rem 0 0.75rem;font-size:1.35rem;">Live WhatsApp Video Inspection &amp; Showroom Policies</h2>
        <p>Outstation patrons across Gujarat can inspect any ornament live on a WhatsApp Video Call at <strong><?= htmlspecialchars($b['phone_display']) ?></strong>—including real-time digital scale weighing and close-up HUID inspection—before confirming an order. Shipping details and delivery schedules are confirmed directly on call after booking. In accordance with showroom policy, there is no cash return policy; we offer online exchange within 7 days and in-store exchange within 15 days.</p>

        <h2 style="font-family:var(--font-serif, 'Playfair Display', serif);margin:1.75rem 0 0.75rem;font-size:1.35rem;">Why Families Across Gujarat Choose Us</h2>
        <ul style="padding-left:1.2rem;margin:0 0 1.5rem;">
            <li>BIS 916 HUID hallmarked gold jewellery (as per BIS norms, verifiable on the official BIS Care app)</li>
            <li>Live daily 24K pure &amp; 22K (916) gold and silver rates updated in Indian Standard Time (IST)</li>
            <li>Direct karigar workshop craftsmanship for Gujarati bridal &amp; daily-wear jewellery</li>
            <li>Custom catalogue references crafted to your preferred weight and purity</li>
            <li>Live WhatsApp video showroom tour &amp; digital scale verification at <?= htmlspecialchars($b['phone_display']) ?></li>
            <li>Showroom HQ: <?= htmlspecialchars($b['street']) ?>, Khedbrahma-383255, Sabarkantha, Gujarat</li>
            <li>Open Tuesday–Sunday, 9:00 AM – 8:30 PM IST (closed Monday) (<a href="policies">View full policies &rarr;</a>)</li>
        </ul>
        <p style="display:flex;flex-wrap:wrap;gap:10px;">
            <a class="btn" href="gallery">Shop Jewellery</a>
            <a class="btn btn-secondary" href="top-jewellers-in-gujarat">Top Jeweller in Gujarat Guide &rarr;</a>
            <a class="btn btn-secondary" href="gold-rate-khedbrahma">Live Gold Rates &rarr;</a>
        </p>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
</body>
</html>
