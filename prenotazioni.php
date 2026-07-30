<?php
require_once __DIR__ . "/includes/layout.php";
page_header("Prenotazioni online", "prenotazioni.php");
render_page_intro(
    "Prenotazioni online",
    "Trasforma sito e app in un canale di prenotazione sempre aperto.",
    "I clienti possono scegliere servizio, professionista, sede e orario disponibile. Il team riceve conferme e aggiornamenti in tempo reale."
);
render_cards([
    ["Pagina pubblica", "Un link condivisibile per prenotare da web, iOS e Android senza telefonate."],
    ["Regole di disponibilità", "Blocchi orari, pause, durata servizi e capacità per sede evitano sovrapposizioni."],
    ["Caparre e conferme", "Richiedi acconti, carte salvate o conferme manuali quando serve."],
]);
?>
<section id="promemoria" class="two-column">
    <article class="panel light">
        <h2>Promemoria automatici</h2>
        <p>Invia notifiche email, SMS o push prima dell'appuntamento, dopo la prenotazione e in caso di modifica.</p>
    </article>
    <article class="panel light">
        <h2>Riduzione no-show</h2>
        <p>Ogni promemoria è collegato allo storico cliente per misurare assenze, ritardi e conferme.</p>
    </article>
</section>
<?php page_footer(); ?>
