<?php
$activePage = 'faq';
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/seo.php';

$b = cj_business_info();
$rates = [];
if (isset($conn) && $conn instanceof mysqli && !$conn->connect_error) {
    $rq = @$conn->query("SELECT * FROM rates ORDER BY updated_at DESC LIMIT 1");
    if ($rq) {
        $rates = $rq->fetch_assoc() ?: [];
    }
}

$faqCategories = cj_categorized_faqs($rates);
$allFaqs = cj_default_faqs($rates);
$waDigits = function_exists('cj_shop_whatsapp_digits') ? cj_shop_whatsapp_digits() : '919427080359';

$seo = cj_merge_seo([
    'title' => 'Jewellery Buying FAQ & Safety Guide | ChandraKala Jewellers',
    'description' => 'Verified answers on BIS 916 HUID hallmarking, 24K vs 22K gold rates (24K × 0.9166), 925 silver care, percentage making charges, old gold exchange, cash buyback & GST invoices.',
    'keywords' => 'ChandraKala Jewellers FAQ, BIS 916 HUID verification, 22k gold rate 0.9166, 925 silver tarnish FAQ, old gold exchange Khedbrahma, gold GST invoice checklist, custom jewellery delivery time',
    'canonical' => cj_abs_url('faq'),
    'schema' => [
        cj_local_business_schema(),
        cj_breadcrumb_schema([
            ['name' => 'Home', 'url' => cj_abs_url('index1')],
            ['name' => 'FAQs', 'url' => cj_abs_url('faq')],
        ]),
        cj_faq_schema($allFaqs),
    ],
]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<?php include __DIR__ . '/includes/assets-head.php'; ?>
<?php include __DIR__ . '/includes/seo-head.php'; ?>
<style>
.cj-faq-wrap{max-width:960px;margin:2rem auto 4rem;padding:0 1rem;}
.cj-faq-hero{background:var(--surface,#fff);border:1px solid var(--border-color,#e5e7eb);border-radius:16px;padding:1.75rem;margin-bottom:1.5rem;}
.cj-faq-hero h1{font-family:'Playfair Display',serif;font-size:1.85rem;margin:0 0 0.5rem;color:var(--text-primary,#111827);}
.cj-faq-search{width:100%;padding:0.8rem 1rem;border:1px solid var(--border-color,#d1d5db);border-radius:10px;font-size:0.98rem;margin-top:0.85rem;background:var(--bg,#fff);color:var(--text-primary,#111827);}
.cj-faq-pills{display:flex;flex-wrap:wrap;gap:8px;margin:1rem 0 1.5rem;}
.cj-faq-pill{padding:6px 14px;border-radius:999px;border:1px solid var(--border-color,#d1d5db);background:var(--surface,#fff);color:var(--text-primary,#111827);font-size:0.85rem;font-weight:600;cursor:pointer;}
.cj-faq-pill.is-active{background:#b8860b;border-color:#b8860b;color:#fff;}
.cj-faq-cat{background:var(--surface,#fff);border:1px solid var(--border-color,#e5e7eb);border-radius:14px;padding:1.35rem 1.5rem;margin-bottom:1.25rem;}
.cj-faq-cat h2{font-family:'Playfair Display',serif;font-size:1.3rem;margin:0 0 0.75rem;color:var(--text-primary,#111827);}
.cj-faq-item{border-bottom:1px solid var(--border-color,#e5e7eb);padding:0.85rem 0;}
.cj-faq-item:last-child{border-bottom:none;padding-bottom:0;}
.cj-faq-item summary{font-weight:600;cursor:pointer;color:var(--text-primary,#111827);line-height:1.45;}
.cj-faq-item p{margin:0.6rem 0 0;color:var(--text-secondary,#4b5563);line-height:1.65;font-size:0.95rem;}
.cj-ask-box{background:var(--surface,#fff);border:1px solid var(--border-color,#e5e7eb);border-radius:16px;padding:1.5rem;margin-top:2rem;}
.cj-ask-grid{display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:12px;}
@media(max-width:640px){.cj-ask-grid{grid-template-columns:1fr;}}
.cj-ask-input{width:100%;padding:0.75rem 0.9rem;border:1px solid var(--border-color,#d1d5db);border-radius:10px;font-size:0.94rem;background:var(--bg,#fff);color:var(--text-primary,#111827);}
</style>
</head>
<body>
<?php include __DIR__ . '/includes/header.php'; ?>

<main id="main-content" class="cj-faq-wrap">
    <div class="cj-faq-hero">
        <p style="font-size:0.82rem;text-transform:uppercase;letter-spacing:0.08em;color:#b8860b;font-weight:700;margin:0 0 6px;">Buyer Trust &amp; Safety Guide</p>
        <h1>Frequently Asked Questions — ChandraKala Jewellers</h1>
        <p style="color:var(--text-secondary,#4b5563);margin:0;line-height:1.6;">
            Honest, verified answers on BIS 916 HUID hallmarking, 24K vs 22K gold rates, 925 sterling silver, percentage making charges, custom order timelines, GST invoices, old gold exchange, and cash buyback.
        </p>
        <input type="search" id="cjFaqSearch" class="cj-faq-search" placeholder="Search questions (e.g. HUID, 925 silver, old gold, melting, GST, custom order)..." aria-label="Search FAQs">
    </div>

    <div class="cj-faq-pills" role="tablist" aria-label="FAQ categories">
        <button type="button" class="cj-faq-pill is-active" data-cat="all">All Topics</button>
        <?php foreach (array_keys($faqCategories) as $catName): ?>
            <button type="button" class="cj-faq-pill" data-cat="<?= htmlspecialchars($catName, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($catName) ?></button>
        <?php endforeach; ?>
    </div>

    <?php foreach ($faqCategories as $catName => $items): ?>
        <section class="cj-faq-cat" data-faq-section="<?= htmlspecialchars($catName, ENT_QUOTES, 'UTF-8') ?>">
            <h2><?= htmlspecialchars($catName) ?></h2>
            <?php foreach ($items as $idx => $item): ?>
                <details class="cj-faq-item" data-faq-item <?= ($catName === 'Purity, Hallmarking & Silver Care' && $idx === 0) ? 'open' : '' ?>>
                    <summary><?= htmlspecialchars($item['q']) ?></summary>
                    <p><?= htmlspecialchars($item['a']) ?></p>
                </details>
            <?php endforeach; ?>
        </section>
    <?php endforeach; ?>

    <section class="cj-ask-box" id="ask-question">
        <h2 style="font-family:'Playfair Display',serif;font-size:1.35rem;margin:0 0 0.4rem;">Still Have a Question? Ask Our Jewellers Directly</h2>
        <p style="color:var(--text-secondary,#4b5563);margin:0 0 1rem;font-size:0.93rem;">
            Send your question directly to our Khedbrahma showroom team. We will answer you on WhatsApp (<?= htmlspecialchars($b['phone_display']) ?>) during showroom hours (Tue–Sun, 9:00 AM – 8:30 PM IST).
        </p>
        <form id="cjAskForm">
            <div class="cj-ask-grid">
                <input type="text" name="name" class="cj-ask-input" placeholder="Your Name (optional)" maxlength="120">
                <input type="tel" name="phone" class="cj-ask-input" placeholder="Mobile / WhatsApp Number (optional)" maxlength="20">
            </div>
            <textarea name="question" class="cj-ask-input" rows="3" required minlength="5" maxlength="1000" placeholder="Ask anything about purity, HUID, weight, making charges, custom order timeline, or exchange..."></textarea>
            <div style="display:flex;flex-wrap:wrap;gap:10px;align-items:center;margin-top:12px;">
                <button type="submit" class="btn" style="background:#16a34a;border-color:#16a34a;color:#fff;">Ask on WhatsApp</button>
                <a href="policies" class="btn btn-secondary">Read Full Policies &rarr;</a>
                <span id="cjAskStatus" style="font-size:0.88rem;color:#059669;"></span>
            </div>
        </form>
    </section>
</main>

<script>
(function(){
    var searchEl = document.getElementById('cjFaqSearch');
    var pills = document.querySelectorAll('.cj-faq-pill');
    var sections = document.querySelectorAll('[data-faq-section]');
    var activeCat = 'all';

    function filterFaqs(){
        var q = (searchEl ? searchEl.value : '').trim().toLowerCase();
        sections.forEach(function(sec){
            var secCat = sec.getAttribute('data-faq-section');
            var catMatch = (activeCat === 'all' || secCat === activeCat);
            var visibleCount = 0;
            sec.querySelectorAll('[data-faq-item]').forEach(function(item){
                var text = item.textContent.toLowerCase();
                var show = catMatch && (!q || text.indexOf(q) !== -1);
                item.style.display = show ? '' : 'none';
                if (show) {
                    visibleCount++;
                    if (q) item.open = true;
                }
            });
            sec.style.display = visibleCount > 0 ? '' : 'none';
        });
    }

    if (searchEl) searchEl.addEventListener('input', filterFaqs);
    pills.forEach(function(btn){
        btn.addEventListener('click', function(){
            activeCat = btn.getAttribute('data-cat');
            pills.forEach(function(p){ p.classList.remove('is-active'); });
            btn.classList.add('is-active');
            filterFaqs();
        });
    });

    var form = document.getElementById('cjAskForm');
    if (form) {
        form.addEventListener('submit', function(e){
            e.preventDefault();
            var fd = new FormData(form);
            fd.append('source_page', 'faq');
            var qText = (fd.get('question') || '').toString().trim();
            var uName = (fd.get('name') || '').toString().trim();
            fetch('api/ask-question.php', { method: 'POST', body: fd }).catch(function(){});
            var statusEl = document.getElementById('cjAskStatus');
            if (statusEl) statusEl.textContent = 'Opening WhatsApp with your question...';
            var msg = 'Namaste ChandraKala Jewellers, I have a question' + (uName ? ' (from ' + uName + ')' : '') + ': ' + qText;
            window.open('https://wa.me/<?= htmlspecialchars($waDigits, ENT_QUOTES, 'UTF-8') ?>?text=' + encodeURIComponent(msg), '_blank', 'noopener');
        });
    }
})();
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
</body>
</html>
