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
        <strong>ControlHub Appuntamenti</strong> — applicazione iOS e Android, sito web e pannello desktop sincronizzati.
    </footer>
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
