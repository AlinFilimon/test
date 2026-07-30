# ControlHub Appuntamenti

Sito web e prototipo installabile/PWA per un gestionale appuntamenti sincronizzato su PC, telefono e tablet.

## Cosa è incluso

- **Sito web**: tutte le pagine PHP pubbliche del sito (`index.php`, moduli prodotto, prezzi, contatti, demo, privacy, termini).
- **App installabile/PWA**: `manifest.webmanifest`, `sw.js`, pagina offline e icona SVG per installazione da browser mobile/desktop.
- **Materiale store**: testi pronti per schede Google Play e App Store nella cartella `store/`.
- **SEO base**: `robots.txt`, `sitemap.xml`, meta description e favicon.

## Avvio locale

```bash
php -S 127.0.0.1:8000
```

Apri `http://127.0.0.1:8000/index.php`.

## Consegna operativa

- **Questo è il sito web da caricare sul server**: carica tutti i file PHP, `assets/`, `includes/`, `manifest.webmanifest`, `sw.js`, `robots.txt` e `sitemap.xml` nella root del dominio.
- **Questo è quello da usare per Google Play**: usa `store/google-play-listing.md` come scheda store e pubblica l'app Android come Trusted Web Activity/PWA collegata al dominio del sito.
- **Questo è quello da usare per iOS**: usa `store/app-store-listing.md` come scheda App Store e pubblica l'app iOS come wrapper WKWebView/PWA collegata allo stesso dominio.

> Nota: per App Store e Google Play servono account sviluppatore, bundle nativi firmati, screenshot reali e privacy policy definitiva. Questo repository prepara sito, PWA, testi e struttura; la firma/pubblicazione sugli store si fa dagli account ufficiali.
