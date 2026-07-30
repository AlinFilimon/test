<?php
require_once __DIR__ . "/includes/layout.php";
page_header("Agenda", "agenda.php");
render_page_intro(
    "Agenda sincronizzata",
    "Organizza appuntamenti, sale e operatori in un calendario unico.",
    "La pagina agenda permette di leggere rapidamente la giornata, spostare prenotazioni e verificare disponibilità per sede, servizio e dipendente."
);
render_cards([
    ["Viste multiple", "Passa da giorno, settimana e mese per programmare appuntamenti singoli o ricorrenti."],
    ["Filtri operativi", "Isola sede, stanza, servizio o operatore per trovare subito lo slot giusto."],
    ["Stati appuntamento", "Conferma, in attesa, completato, no-show e annullato sono sempre visibili."],
]);
?>
<div class="table-card">
    <table aria-label="Esempio agenda giornaliera">
        <thead><tr><th>Ora</th><th>Cliente</th><th>Servizio</th><th>Operatore</th><th>Stato</th></tr></thead>
        <tbody>
            <tr><td>09:30</td><td>Maria Rossi</td><td>Trattamento premium</td><td>Anna</td><td>Confermato</td></tr>
            <tr><td>11:00</td><td>Luca Bianchi</td><td>Prima visita</td><td>Marco</td><td>Promemoria inviato</td></tr>
            <tr><td>15:30</td><td>Giulia Verdi</td><td>Check-up</td><td>Elena</td><td>Da pagare</td></tr>
        </tbody>
    </table>
</div>
<?php page_footer(); ?>
