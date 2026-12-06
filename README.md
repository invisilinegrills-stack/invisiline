# Invisiline — Standalone SEO-Optimized PHP Website

## Overview
A fast, standalone PHP 8+ multi-page business website for **Invisiline** (`+91 63092 48353` | `nivaspara123@gmail.com`) covering:
- **8 Core Services:** Pigeon Nets, Safety Nets, Invisible Grills, Cloth Hangers, Sports Nets, Bird Nets, Bird Spikes, and Shade Nets.
- **3 Engagement Models:** Material Supply Only, Installation Only, and Complete Material + Installation.
- **Pan-India Coverage (11 Regional & City SEO Pages):** Bengaluru, Hyderabad, Chennai, Pune, Mumbai, Kerala (Kochi, Trivandrum, Calicut), Visakhapatnam, Vijayawada, Guntur, Tirupati, and All Other Indian Cities (Pan-India).
- **Technical SEO Engine:** Per-page `<title>`, `<meta name="description">`, `<meta name="keywords">`, `geo.region`/`geo.placename`, `<link rel="canonical">`, `hreflang="en-in"`, WhatsApp/Open Graph tags, Twitter Cards, dynamic `/sitemap.xml`, `/robots.txt`, and Schema.org `@graph` JSON-LD (`HomeAndConstructionBusiness`, `ContactPoint`, `WebSite`, `WebPage`, `BreadcrumbList`, `Service`, `ItemList`, `VideoObject`, `FAQPage`).
- **Lead Capture & Instant Quote Estimator:** Interactive area calculator (`sq. ft.`), dynamic sub-service filtering, WhatsApp message builder, optional site photo upload, CSRF + honeypot anti-spam, and persistent JSONL lead storage in `storage/leads/enquiries.jsonl`.

## Local Setup (XAMPP)
1. Place this folder inside `D:\Xampp\htdocs\nivas-enterprises`.
2. Start Apache in XAMPP Control Panel.
3. Open `http://localhost/nivas-enterprises/` in your browser.
4. Or run with PHP's built-in server: `php -S 127.0.0.1:8080 router.php`

## Production Deployment
1. Edit `config/config.php` and set `PRODUCTION_URL` to your live HTTPS domain (e.g., `'https://invisiline.in'`).
2. Verify `SITE_PHONE_RAW` (`6309248353`), `SITE_EMAIL` (`nivaspara123@gmail.com`), and `SITE_OFFICE_FULL` in `config/config.php`.
3. Upload all project files to your `public_html` root directory (ensure `.htaccess` is included and Apache `mod_rewrite` is enabled).
4. Replace representative service visuals in `assets/images/` with compressed real installation photos as you complete projects.
5. Verify Google Search Console by submitting `/sitemap.xml`.
