<?php
require_once __DIR__ . "/includes/layout.php";
page_header("Offline", "index.php");
render_page_intro(
    "Modalità offline",
    "Il sito è temporaneamente offline, ma le pagine principali restano disponibili.",
    "Controlla la connessione e riprova. Se hai già visitato il sito, agenda, moduli e pagine informative vengono serviti dalla cache dell'app."
);
?>
<section class="two-column">
    <article class="panel light"><h2>Apri le pagine salvate</h2><p>Usa il menu in alto per navigare tra le sezioni già memorizzate sul dispositivo.</p></article>
    <article class="panel light"><h2>Sincronizzazione</h2><p>Quando la connessione torna attiva, i dati live potranno essere riallineati con il backend.</p></article>
</section>
<?php page_footer(); ?>
