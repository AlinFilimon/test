<?php
require_once __DIR__ . "/includes/layout.php";
page_header("Team e multi-sede", "team-sedi.php");
render_page_intro(
    "Team e sedi",
    "Coordina persone, turni e sedi da un solo pannello di controllo.",
    "Permessi, disponibilità, obiettivi e calendari restano sincronizzati per rendere scalabile la gestione dell'attività."
);
?>
<section class="two-column">
    <article id="dipendenti" class="panel light">
        <h2>Gestione dipendenti</h2>
        <p>Configura ruoli, permessi, turni, ferie, disponibilità, servizi abilitati e obiettivi individuali.</p>
    </article>
    <article id="sedi" class="panel light">
        <h2>Multi-sede</h2>
        <p>Gestisci più sedi con calendari, sale, staff, report e pagamenti separati ma visibili in una dashboard unica.</p>
    </article>
</section>
<?php
render_cards([
    ["Permessi", "Accessi differenziati per titolari, manager, reception e operatori."],
    ["Turnistica", "Pianifica orari di lavoro, pause e disponibilità per sede."],
    ["Performance", "Confronta prenotazioni, ricavi e soddisfazione per dipendente o sede."],
]);
page_footer();
?>
