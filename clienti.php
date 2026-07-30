<?php
require_once __DIR__ . "/includes/layout.php";
page_header("Clienti", "clienti.php");
render_page_intro(
    "CRM clienti",
    "Schede cliente complete per offrire un servizio personalizzato.",
    "Contatti, preferenze, consensi, storico appuntamenti, note e pagamenti restano collegati in un unico profilo condiviso con il team."
);
render_cards([
    ["Anagrafica", "Dati di contatto, compleanni, consensi privacy e canali preferiti sempre aggiornati."],
    ["Segmenti", "Crea liste per clienti nuovi, ricorrenti, inattivi o ad alto valore."],
    ["Comunicazioni", "Prepara follow-up e campagne mirate partendo da appuntamenti e acquisti."],
]);
?>
<section class="two-column">
    <article id="storico" class="panel light">
        <h2>Storico clienti</h2>
        <p>Ogni prenotazione, pagamento, annullamento e servizio acquistato resta visibile nella timeline cliente.</p>
    </article>
    <article id="note" class="panel light">
        <h2>Note operative</h2>
        <p>Le note interne aiutano il team a ricordare preferenze, allergie, richieste e prossime azioni.</p>
    </article>
</section>
<?php page_footer(); ?>
