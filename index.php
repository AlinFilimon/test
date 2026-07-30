<?php
require_once __DIR__ . "/includes/layout.php";
page_header("Gestionale appuntamenti", "index.php");
?>
<section class="hero" aria-labelledby="hero-title">
    <div>
        <span class="eyebrow">Centro di controllo dell'attività</span>
        <h1 id="hero-title">Gestionale appuntamenti per store, sito web e team.</h1>
        <p>
            Una piattaforma unica per gestire agenda, prenotazioni online, clienti, pagamenti e sedi.
            Ogni modifica fatta da PC, telefono o tablet viene sincronizzata in tempo reale su tutti i dispositivi.
        </p>
        <div class="cta-row">
            <a class="button primary" href="#funzionalita">Scopri le funzionalità</a>
            <a class="button secondary" href="mailto:info@example.com?subject=Demo%20gestionale%20appuntamenti">Richiedi una demo</a>
        </div>
    </div>

    <aside class="product-card" aria-label="Anteprima dashboard gestionale">
        <div class="sync-strip">
            <?php foreach ($platforms as $platform): ?>
                <span><?php echo e($platform); ?></span>
            <?php endforeach; ?>
        </div>
        <div class="screen">
            <div class="screen-top">
                <strong>Agenda di oggi</strong>
                <span class="status">Live sync</span>
            </div>
            <div class="appointment">
                <strong>09:30</strong>
                <span><strong>Maria Rossi</strong>Trattamento premium · Sede Centro</span>
                <em class="badge">Pagato</em>
            </div>
            <div class="appointment">
                <strong>11:00</strong>
                <span><strong>Luca Bianchi</strong>Prima visita · Operatore Anna</span>
                <em class="badge">SMS</em>
            </div>
            <div class="appointment">
                <strong>15:30</strong>
                <span><strong>Team meeting</strong>Report vendite e occupazione sale</span>
                <em class="badge">Report</em>
            </div>
        </div>
    </aside>
</section>

<section id="funzionalita" aria-labelledby="features-title">
    <div class="section-heading">
        <h2 id="features-title">Tutto ciò che serve per lavorare senza passaggi manuali.</h2>
        <p>Moduli integrati per seguire il cliente dal primo contatto al pagamento, con dati sempre aggiornati per ogni membro del team.</p>
    </div>
    <div class="features">
        <?php foreach ($features as [$title, $description, $href]): ?>
            <a class="feature feature-link" href="<?php echo e($href); ?>">
                <h3><?php echo e($title); ?></h3>
                <p><?php echo e($description); ?></p>
            </a>
        <?php endforeach; ?>
    </div>
</section>

<section class="workflow" aria-label="Flusso operativo">
    <article class="step">
        <div class="step-number">01</div>
        <h3>Prenota</h3>
        <p>Il cliente sceglie slot, servizio e sede dal sito o dall'app, con disponibilità sempre aggiornata.</p>
    </article>
    <article class="step">
        <div class="step-number">02</div>
        <h3>Gestisci</h3>
        <p>Il team vede agenda, note, storico e pagamenti da qualunque dispositivo, anche in mobilità.</p>
    </article>
    <article class="step">
        <div class="step-number">03</div>
        <h3>Cresci</h3>
        <p>Dashboard e report mostrano risultati, carichi di lavoro e opportunità per ogni sede.</p>
    </article>
</section>
<?php page_footer(); ?>
