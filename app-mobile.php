<?php
require_once __DIR__ . "/includes/layout.php";
page_header("App mobile", "app-mobile.php");
render_page_intro(
    "iOS e Android",
    "L'app per lavorare da telefono e tablet senza perdere il controllo.",
    "Operatori, reception e titolari possono consultare agenda, clienti, note, promemoria, pagamenti e report anche quando non sono al PC."
);
render_cards([
    ["Push in tempo reale", "Notifiche per nuove prenotazioni, modifiche, pagamenti, promemoria e richieste da approvare."],
    ["Modalità team", "Ogni dipendente vede solo calendario, sedi e funzioni abilitate dal proprio ruolo."],
    ["Esperienza store-ready", "Struttura pensata per pubblicazione su App Store e Google Play con brand dell'attività."],
]);
?>
<section class="two-column">
    <article class="panel light">
        <h2>Sincronizzazione continua</h2>
        <p>Una modifica fatta da smartphone aggiorna subito web, tablet e pannello desktop, evitando doppie prenotazioni.</p>
    </article>
    <article class="panel light">
        <h2>Operatività rapida</h2>
        <p>Azioni frequenti come confermare, spostare, incassare o aggiungere una nota sono accessibili in pochi tocchi.</p>
    </article>
</section>
<?php page_footer(); ?>
