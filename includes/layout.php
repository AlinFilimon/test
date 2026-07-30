<?php
require_once __DIR__ . "/data.php";

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, "UTF-8");
}

function page_header(string $title, string $activePage = "index.php"): void
{
    global $navigation;
    ?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($title); ?> | ControlHub Appuntamenti</title>
    <meta name="description" content="Gestionale appuntamenti sincronizzato per agenda, prenotazioni online, clienti, pagamenti, dashboard, dipendenti e multi-sede.">
    <meta name="theme-color" content="#2364ff">
    <link rel="manifest" href="manifest.webmanifest">
    <link rel="icon" href="assets/icons/icon.svg" type="image/svg+xml">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <header>
        <a class="brand" href="index.php" aria-label="Torna alla home"><span class="brand-mark">✓</span> ControlHub Appuntamenti</a>
        <nav class="site-nav" aria-label="Navigazione principale">
            <?php foreach ($navigation as $href => $label): ?>
                <a class="<?php echo $href === $activePage ? 'active' : ''; ?>" href="<?php echo e($href); ?>"><?php echo e($label); ?></a>
            <?php endforeach; ?>
        </nav>
    </header>
    <main>
    <?php
}

function page_footer(): void
{
    ?>
    </main>
    <footer>
        <div class="footer-grid">
            <div>
                <strong>ControlHub Appuntamenti</strong>
                <p>Applicazione iOS e Android, sito web e pannello desktop sincronizzati per gestire tutta l'attività.</p>
            </div>
            <div>
                <h4>Prodotto</h4>
                <a href="agenda.php">Agenda</a>
                <a href="prenotazioni.php">Prenotazioni online</a>
                <a href="app-mobile.php">App mobile</a>
                <a href="dashboard.php">Dashboard e report</a>
            </div>
            <div>
                <h4>Azienda</h4>
                <a href="prezzi.php">Prezzi</a>
                <a href="contatti.php">Contatti</a>
                <a href="demo.php">Richiedi demo</a>
                <a href="privacy.php">Privacy</a>
                <a href="termini.php">Termini</a>
            </div>
        </div>
    </footer>
    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => navigator.serviceWorker.register('sw.js'));
        }
    </script>
</body>
</html>
    <?php
}

function render_page_intro(string $eyebrow, string $title, string $description): void
{
    ?>
    <section class="page-intro">
        <span class="eyebrow"><?php echo e($eyebrow); ?></span>
        <h1><?php echo e($title); ?></h1>
        <p><?php echo e($description); ?></p>
    </section>
    <?php
}

function render_cards(array $cards): void
{
    ?>
    <div class="features compact">
        <?php foreach ($cards as $card): ?>
            <article class="feature">
                <h3><?php echo e($card[0]); ?></h3>
                <p><?php echo e($card[1]); ?></p>
            </article>
        <?php endforeach; ?>
    </div>
    <?php
}
