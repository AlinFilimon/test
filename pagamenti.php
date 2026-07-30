<?php
require_once __DIR__ . "/includes/layout.php";
page_header("Pagamenti", "pagamenti.php");
render_page_intro(
    "Pagamenti integrati",
    "Gestisci incassi, acconti e saldi direttamente dall'appuntamento.",
    "Ogni movimento è collegato a cliente, sede, operatore e servizio per controllare cassa e riconciliazioni."
);
render_cards([
    ["Acconti online", "Richiedi una caparra al momento della prenotazione per proteggere l'agenda."],
    ["Cassa giornaliera", "Monitora pagamenti in contanti, carta, bonifico o wallet digitali."],
    ["Riconciliazione", "Abbina incassi, rimborsi e appuntamenti per avere dati economici puliti."],
]);
?>
<div class="table-card">
    <table aria-label="Esempio movimenti pagamento">
        <thead><tr><th>Data</th><th>Cliente</th><th>Metodo</th><th>Importo</th><th>Stato</th></tr></thead>
        <tbody>
            <tr><td>Oggi</td><td>Maria Rossi</td><td>Carta</td><td>€ 120,00</td><td>Incassato</td></tr>
            <tr><td>Oggi</td><td>Luca Bianchi</td><td>Acconto online</td><td>€ 30,00</td><td>Confermato</td></tr>
            <tr><td>Ieri</td><td>Giulia Verdi</td><td>Bonifico</td><td>€ 85,00</td><td>Riconciliato</td></tr>
        </tbody>
    </table>
</div>
<?php page_footer(); ?>
