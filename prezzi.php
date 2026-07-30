<?php
require_once __DIR__ . "/includes/layout.php";
page_header("Prezzi", "prezzi.php");
render_page_intro(
    "Piani trasparenti",
    "Scegli il piano adatto alla fase della tua attività.",
    "I prezzi sono esempi di pacchetti commerciali: possono essere adattati a numero di sedi, utenti, volumi di prenotazione e integrazioni richieste."
);
?>
<section class="pricing" aria-label="Piani prezzo">
    <article class="price-card">
        <h2>Start</h2>
        <p>Per piccoli team che vogliono digitalizzare agenda e clienti.</p>
        <div class="price">€49 <small>/mese</small></div>
        <a class="button secondary" href="contatti.php">Parliamone</a>
        <ul class="check-list"><li>Agenda web</li><li>Clienti e note</li><li>Promemoria email</li><li>Report base</li></ul>
    </article>
    <article class="price-card highlight">
        <h2>Pro</h2>
        <p>Per attività con prenotazioni online, pagamenti e app mobile.</p>
        <div class="price">€99 <small>/mese</small></div>
        <a class="button primary" href="demo.php">Richiedi demo</a>
        <ul class="check-list"><li>Tutto Start</li><li>Prenotazioni online</li><li>Pagamenti e acconti</li><li>App iOS e Android</li></ul>
    </article>
    <article class="price-card">
        <h2>Enterprise</h2>
        <p>Per reti multi-sede con ruoli avanzati e report direzionali.</p>
        <div class="price">Custom</div>
        <a class="button secondary" href="contatti.php">Contattaci</a>
        <ul class="check-list"><li>Multi-sede</li><li>Permessi avanzati</li><li>Dashboard direzionale</li><li>Integrazioni su misura</li></ul>
    </article>
</section>
<section class="faq" aria-label="Domande frequenti sui prezzi">
    <details open><summary>Posso cambiare piano?</summary><p>Sì, la struttura è pensata per crescere da una singola sede a un'organizzazione multi-sede.</p></details>
    <details><summary>L'app negli store è inclusa?</summary><p>Nel piano Pro è prevista la superficie mobile; branding, pubblicazione e manutenzione possono essere quotati in base al progetto.</p></details>
    <details><summary>Si possono integrare sistemi esterni?</summary><p>Sì, il piano Enterprise può includere integrazioni con CRM, contabilità, POS, marketing automation o strumenti interni.</p></details>
</section>
<?php page_footer(); ?>
