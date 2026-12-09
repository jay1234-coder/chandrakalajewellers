<?php
require_once __DIR__ . '/settings.php';
$seoConfig = @include __DIR__ . '/../config/seo-config.php';
if (!is_array($seoConfig)) {
    $seoConfig = [];
}
$gtmId = htmlspecialchars(cj_setting('gtm_id', (string) ($seoConfig['gtm_id'] ?? '')), ENT_QUOTES, 'UTF-8');
if ($gtmId === '') {
    return;
}
?>
<!-- Google Tag Manager (deferred after first paint for fast LCP) -->
<script>
window.dataLayer = window.dataLayer || [];
(function(){
  var loaded = false;
  function loadGTM(){
    if (loaded) return;
    loaded = true;
    (function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
    new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
    j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
    'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
    })(window,document,'script','dataLayer','<?= $gtmId ?>');
  }
  if (document.readyState === 'complete') {
    setTimeout(loadGTM, 50);
  } else {
    window.addEventListener('load', function(){ setTimeout(loadGTM, 50); }, { once: true });
    setTimeout(loadGTM, 2500);
  }
})();
</script>
<!-- End Google Tag Manager -->
