# Guida di rilascio

## 1. Sito web

Caricare nella root del dominio:

- `index.php`
- tutte le pagine `*.php`
- `includes/`
- `assets/`
- `manifest.webmanifest`
- `sw.js`
- `robots.txt`
- `sitemap.xml`

Requisiti server:

- PHP 8+
- HTTPS attivo, necessario per service worker e PWA installabile
- dominio definitivo da sostituire in `robots.txt` e `sitemap.xml` al posto di `https://example.com`

## 2. Google Play

Da consegnare al team Android:

- URL pubblico del sito in HTTPS
- `manifest.webmanifest`
- `assets/icons/icon.svg`
- scheda `store/google-play-listing.md`
- privacy policy pubblica (`privacy.php` dopo revisione legale)

Pubblicazione consigliata:

1. Creare progetto Android Trusted Web Activity.
2. Collegare il dominio con Digital Asset Links.
3. Generare bundle `.aab` firmato.
4. Caricare su Google Play Console con testi e screenshot.

## 3. App Store iOS

Da consegnare al team iOS:

- URL pubblico del sito in HTTPS
- scheda `store/app-store-listing.md`
- privacy policy pubblica (`privacy.php` dopo revisione legale)
- icona e screenshot nelle dimensioni richieste da App Store Connect

Pubblicazione consigliata:

1. Creare app iOS con WKWebView o shell nativa.
2. Abilitare apertura del dominio e navigazione interna.
3. Firmare con certificati Apple Developer.
4. Caricare build con Xcode/Transporter.
5. Compilare privacy nutrition label e inviare a review.

## 4. Checklist go-live

- [ ] Sostituire `info@example.com` con email reale.
- [ ] Sostituire `https://example.com` in `robots.txt` e `sitemap.xml`.
- [ ] Revisionare Privacy e Termini con consulente legale.
- [ ] Collegare moduli contatto/demo a backend o CRM reale.
- [ ] Generare screenshot reali per store.
- [ ] Creare bundle Android `.aab` e build iOS firmata.
