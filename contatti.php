<?php
require_once __DIR__ . "/includes/layout.php";
page_header("Contatti", "contatti.php");
render_page_intro(
    "Contatti",
    "Raccontaci come lavori oggi e cosa vuoi automatizzare.",
    "Compila il modulo per ricevere una proposta su sito, app iOS/Android e pannello gestionale sincronizzati."
);
?>
<section class="two-column">
    <form class="form-card" action="mailto:info@example.com" method="post" enctype="text/plain">
        <label>Nome e cognome<input name="nome" required placeholder="Mario Rossi"></label>
        <label>Email<input type="email" name="email" required placeholder="mario@example.com"></label>
        <label>Tipo attività<select name="attivita"><option>Centro servizi</option><option>Studio professionale</option><option>Beauty / wellness</option><option>Sport / campi</option><option>Altro</option></select></label>
        <label>Messaggio<textarea name="messaggio" placeholder="Numero sedi, dipendenti, servizi e funzionalità desiderate"></textarea></label>
        <button class="button primary" type="submit">Invia richiesta</button>
    </form>
    <aside class="panel light">
        <h2>Cosa prepariamo</h2>
        <ul class="check-list">
            <li>Mappa delle pagine web e mobile</li>
            <li>Flusso prenotazioni e pagamenti</li>
            <li>Ruoli del team e gestione sedi</li>
            <li>Stima tempi, costi e priorità MVP</li>
        </ul>
    </aside>
</section>
<?php page_footer(); ?>
