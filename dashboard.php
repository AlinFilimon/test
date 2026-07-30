<?php
require_once __DIR__ . "/includes/layout.php";
page_header("Dashboard e report", "dashboard.php");
render_page_intro(
    "Dashboard direzionale",
    "Numeri chiari per decidere cosa migliorare ogni giorno.",
    "Controlla occupazione agenda, fatturato, performance del team e andamento delle sedi con indicatori aggiornati."
);
render_cards([
    ["Ricavi", "Totali per giorno, settimana, mese, servizio, operatore e sede."],
    ["Occupazione", "Percentuale di slot pieni, tempi morti e fasce orarie più richieste."],
    ["Clienti", "Nuovi clienti, ritorni, inattivi, no-show e valore medio per appuntamento."],
]);
?>
<section id="report" class="two-column">
    <article class="panel light">
        <h2>Report esportabili</h2>
        <p>Filtra i dati per periodo, sede, servizio o dipendente ed esporta report per amministrazione e direzione.</p>
    </article>
    <article class="panel light">
        <h2>Obiettivi e KPI</h2>
        <p>Imposta obiettivi commerciali e operativi, poi confronta risultati reali e trend storici.</p>
    </article>
</section>
<?php page_footer(); ?>
