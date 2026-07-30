<?php
require_once __DIR__ . "/includes/layout.php";
page_header("Richiedi demo", "contatti.php");
render_page_intro(
    "Demo guidata",
    "Vediamo insieme il centro di controllo della tua attività.",
    "La demo mostra agenda, prenotazioni, schede cliente, promemoria, pagamenti, dashboard, dipendenti e multi-sede su web e mobile."
);
?>
<form class="form-card" action="mailto:info@example.com" method="post" enctype="text/plain">
    <label>Nome attività<input name="azienda" required placeholder="Nome del centro / studio"></label>
    <label>Email di lavoro<input type="email" name="email" required placeholder="team@example.com"></label>
    <label>Numero sedi<select name="sedi"><option>1 sede</option><option>2-5 sedi</option><option>Più di 5 sedi</option></select></label>
    <label>Funzionalità prioritarie<textarea name="priorita" placeholder="Agenda, app, prenotazioni online, pagamenti, report..."></textarea></label>
    <button class="button primary" type="submit">Prenota la demo</button>
</form>
<?php page_footer(); ?>
