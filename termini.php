<?php
require_once __DIR__ . "/includes/layout.php";
page_header("Termini", "contatti.php");
render_page_intro(
    "Termini d'uso",
    "Condizioni dimostrative per il prototipo del sito.",
    "Questa pagina serve a completare la struttura del sito e deve essere rivista da un consulente prima della pubblicazione."
);
?>
<article class="legal">
    <h2>Uso del sito</h2>
    <p>Le informazioni presentate descrivono un concept di gestionale appuntamenti e non costituiscono offerta vincolante.</p>
    <h2>Prezzi e funzionalità</h2>
    <p>Piani, prezzi e funzionalità possono variare in base a requisiti, integrazioni, volumi e modalità di pubblicazione app.</p>
    <h2>Responsabilità</h2>
    <p>Prima del go-live vanno definiti SLA, assistenza, proprietà dei dati, sicurezza e responsabilità operative.</p>
</article>
<?php page_footer(); ?>
