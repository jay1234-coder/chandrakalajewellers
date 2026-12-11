<div align="center">
  <img src="images/logo.png" alt="ChandraKala Jewellers Logo" width="120" />
  <h1>ChandraKala Jewellers</h1>
  <p><strong>3-Generation Heritage Jewellery House &bull; Khedbrahma, Sabarkantha, Gujarat</strong></p>
  <p>
    <a href="https://www.chandrakalajewellers.in/">Website</a> &bull;
    <a href="https://www.chandrakalajewellers.in/gold-rate-khedbrahma">Live Gold &amp; Silver Rates</a> &bull;
    <a href="https://www.chandrakalajewellers.in/gallery">Shop Collection</a> &bull;
    <a href="https://www.chandrakalajewellers.in/faq">Buyer Trust &amp; FAQs</a> &bull;
    <a href="https://www.chandrakalajewellers.in/policies">Policies</a>
  </p>
</div>

---

## About ChandraKala Jewellers

**ChandraKala Jewellers** (`ચંદ્રકલા જ્વેલર્સ`) is a 3-generation family-owned jewellery showroom operating under the name **ChandraKala Jewellers since 2014** on Civil Road, Khedbrahma, Sabarkantha, Gujarat.

We combine traditional Gujarati goldsmith craftsmanship with transparent, real-time digital pricing and full BIS hallmarking standards:

- **BIS 916 HUID Hallmarked Gold (As Per BIS Norms):** Laser-engraved 6-digit alphanumeric HUID verifiable on the official **BIS Care** app (lightweight `<2g` items exempt under BIS norms are billed with exact declared purity).
- **Transparent Live IST Rates:** Daily 24K pure bullion and 22K (916) ornament rates (`22K = 24K × 0.9166`), plus pure 999 silver & BIS-hallmarked 925 sterling silver.
- **Honest Itemized GST Billing:** Gold rate charged strictly on net metal weight, percentage making charges with zero extra wastage added on top, and 3% GST on a full itemized invoice.
- **Live WhatsApp Video Showroom Tour:** Inspect any piece on a live video call with digital scale weighing and HUID verification before booking.
- **Old Gold Exchange & Cash Buyback:** Accepts old gold from ChandraKala Jewellers and other jewellers, tested transparently via *kasoti* (touchstone) and melting.

---

## Signature Collections

- **22K (916) Gold Bridal & Traditional:** Dokiya, Magmala, Tanmaniya, Jadtar Mangalsutra, Rani Haar, Chandan Haar, Patala & Pichodi Bangles, Kundan Sets, Hathpan, and Pokhraj Rings.
- **925 Sterling Silver & 999 Silver:** Wearable 925 silver ornaments, heavy Gents Silver Kadas, Silver Kandora, and 999 fine silver coins, idols, and puja articles.
- **Custom Made-to-Order Jewellery:** Gold rate locked on booking date, crafted and BIS HUID hallmarked with an average minimum 10–15 day delivery timeline.

---

## Storefront Pages & Public Routes

| Page | URL | Purpose |
|------|-----|---------|
| Home | `/index1` | Live IST gold/silver ticker, featured jewellery & video reels |
| Live Gold Rate | `/gold-rate-khedbrahma` | Real-time 24K, 22K (`24K × 0.9166`) & silver board rates |
| Shop Gallery | `/gallery` | Filterable 916 gold, 999 silver & 925 sterling silver catalog |
| Custom Catalogue | `/Catalogue` | Custom made-to-order bridal & traditional designs |
| Buyer Trust & FAQs | `/faq` | Searchable HUID, billing, exchange, buyback & silver care guide |
| Policies | `/policies` | Shipping, 7/15-day exchange, old gold & GST billing terms |
| Track Order | `/track-order` | Guest order & reservation status lookup via mobile + receipt |
| Regional Guides | `/top-jewellers-in-gujarat`, `/jewellers-in-sabarkantha`, `/jewellers-in-khedbrahma` | Gujarat, Sabarkantha & Khedbrahma jewellery guides |

---

## Showroom & Contact

- **Address:** Opp. Bhoomi Complex, Civil Road, 22JW+HG9, Khedbrahma – 383255, Sabarkantha, Gujarat, India
- **Showroom Hours:** Tuesday – Sunday, 9:00 AM – 8:30 PM IST *(Closed Monday)*
- **Phone / WhatsApp:** `+91 9427080359`
- **Instagram:** [@chandra.kalajewellers](https://www.instagram.com/chandra.kalajewellers)
- **Website:** [https://www.chandrakalajewellers.in](https://www.chandrakalajewellers.in)

---

## Technical Architecture

| Path | Role |
|------|------|
| `*.php`, `includes/`, `css/`, `js/` | Production PHP web storefront & live rate engine |
| `api/` | Serverless PHP router (`api/index.php`) & JSON endpoints |
| `scripts/sync-public.js` | Static asset synchronization into `public/` |
| `llms.php`, `llms.txt`, `robots.php`, `sitemap.php` | Search engine, AI search & sitemap endpoints |

### Local Development

1. Start Apache + MySQL (XAMPP) and configure your local environment variables in `config/.env` (never commit `.env` files or credentials).
2. Run `node scripts/sync-public.js` whenever static assets (`css/`, `js/`, `sitemap.xml`, `llms.txt`) are updated.
3. Verify PHP syntax with `php -l` before pushing.

---

<p align="center">
  <sub>&copy; ChandraKala Jewellers, Khedbrahma, Gujarat. All rights reserved.</sub>
</p>
