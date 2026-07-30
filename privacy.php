<?php
require_once __DIR__ . "/includes/layout.php";
page_header("Privacy", "contatti.php");
render_page_intro(
    "Privacy",
    "Informativa privacy dimostrativa per il prototipo del sito.",
    "Questa pagina è un placeholder editoriale e va sostituita con testi legali validati prima della pubblicazione."
);
?>
<article class="legal">
    <h2>Dati raccolti</h2>
    <p>Il sito può raccogliere dati inseriti volontariamente nei moduli, come nome, email, attività, numero sedi e messaggi.</p>
    <h2>Finalità</h2>
    <p>I dati sono usati per rispondere alle richieste, preparare demo e valutare il progetto gestionale più adatto.</p>
    <h2>Conservazione e diritti</h2>
    <p>Prima della messa online occorre definire titolare, tempi di conservazione, basi giuridiche e modalità di esercizio dei diritti.</p>
</article>
<?php page_footer(); ?>
