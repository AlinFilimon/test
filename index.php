<<<<<<< Updated upstream
<?php
$features = [
    ["Agenda", "Vista giornaliera, settimanale e mensile con filtri per sede, servizio e operatore."],
    ["Prenotazioni online", "Pagina pubblica sempre aggiornata per permettere ai clienti di prenotare in autonomia."],
    ["Clienti", "Schede complete con dati di contatto, preferenze, consensi e appuntamenti futuri."],
    ["Storico clienti", "Cronologia di prenotazioni, note, pagamenti e servizi acquistati in ogni sede."],
    ["Note", "Appunti privati condivisi con il team per personalizzare ogni esperienza."],
    ["Promemoria automatici", "Notifiche via email, SMS o push per ridurre assenze e ritardi."],
    ["Pagamenti", "Incassi, acconti, saldi e riconciliazioni collegati a ogni appuntamento."],
    ["Dashboard", "Indicatori in tempo reale su agenda, ricavi, occupazione e performance del team."],
    ["Report", "Analisi esportabili per servizi, sedi, dipendenti, clienti e periodi selezionati."],
    ["Gestione dipendenti", "Turni, permessi, ruoli, disponibilità e obiettivi sempre sotto controllo."],
    ["Multi-sede", "Un unico centro di controllo per gestire sedi diverse con dati sincronizzati."],
];

$platforms = ["iOS", "Android", "Web", "Tablet"];
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestionale appuntamenti | Centro di controllo</title>
    <style>
        :root {
            color-scheme: light;
            --bg: #f5f7fb;
            --panel: #ffffff;
            --ink: #172033;
            --muted: #62708a;
            --primary: #2364ff;
            --primary-dark: #1847b8;
            --accent: #15c8a5;
            --line: #dfe6f3;
            --shadow: 0 24px 60px rgba(23, 32, 51, 0.12);
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Inter, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background: radial-gradient(circle at top left, #e8f0ff 0, transparent 32rem), var(--bg);
            color: var(--ink);
            line-height: 1.6;
        }

        header,
        main,
        footer {
            width: min(1120px, calc(100% - 32px));
            margin: 0 auto;
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 28px 0;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 800;
            letter-spacing: -0.03em;
        }

        .brand-mark {
            display: grid;
            place-items: center;
            width: 42px;
            height: 42px;
            border-radius: 14px;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            color: white;
        }

        .nav-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 16px;
            border: 1px solid var(--line);
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.7);
            color: var(--muted);
            font-weight: 700;
        }

        .hero {
            display: grid;
            grid-template-columns: minmax(0, 1.04fr) minmax(320px, 0.96fr);
            gap: 48px;
            align-items: center;
            padding: 58px 0 76px;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 18px;
            padding: 8px 12px;
            border-radius: 999px;
            background: #eaf6f4;
            color: #087260;
            font-weight: 800;
            font-size: 0.9rem;
        }

        h1 {
            margin: 0;
            font-size: clamp(2.65rem, 6vw, 5.4rem);
            line-height: 0.96;
            letter-spacing: -0.07em;
        }

        .hero p {
            max-width: 650px;
            margin: 24px 0 0;
            color: var(--muted);
            font-size: 1.16rem;
        }

        .cta-row {
            display: flex;
            flex-wrap: wrap;
            gap: 14px;
            margin-top: 32px;
        }

        .button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 50px;
            padding: 0 22px;
            border-radius: 14px;
            text-decoration: none;
            font-weight: 800;
        }

        .button.primary {
            background: var(--primary);
            color: white;
            box-shadow: 0 14px 30px rgba(35, 100, 255, 0.25);
        }

        .button.secondary {
            background: white;
            color: var(--primary-dark);
            border: 1px solid var(--line);
        }

        .product-card {
            position: relative;
            overflow: hidden;
            padding: 24px;
            border: 1px solid rgba(255, 255, 255, 0.65);
            border-radius: 34px;
            background: rgba(255, 255, 255, 0.82);
            box-shadow: var(--shadow);
            backdrop-filter: blur(18px);
        }

        .sync-strip {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
            margin-bottom: 18px;
        }

        .sync-strip span {
            padding: 10px;
            border-radius: 14px;
            background: #f0f4ff;
            color: var(--primary-dark);
            text-align: center;
            font-weight: 800;
        }

=======
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestionale appuntamenti | Centro di controllo</title>
    <style>
        :root {
            color-scheme: light;
            --bg: #f5f7fb;
            --panel: #ffffff;
            --ink: #172033;
            --muted: #62708a;
            --primary: #2364ff;
            --primary-dark: #1847b8;
            --accent: #15c8a5;
            --line: #dfe6f3;
            --shadow: 0 24px 60px rgba(23, 32, 51, 0.12);
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Inter, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background: radial-gradient(circle at top left, #e8f0ff 0, transparent 32rem), var(--bg);
            color: var(--ink);
            line-height: 1.6;
        }

        header,
        main,
        footer {
            width: min(1120px, calc(100% - 32px));
            margin: 0 auto;
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 28px 0;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 800;
            letter-spacing: -0.03em;
        }

        .brand-mark {
            display: grid;
            place-items: center;
            width: 42px;
            height: 42px;
            border-radius: 14px;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            color: white;
        }

        .nav-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 16px;
            border: 1px solid var(--line);
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.7);
            color: var(--muted);
            font-weight: 700;
        }

        .hero {
            display: grid;
            grid-template-columns: minmax(0, 1.04fr) minmax(320px, 0.96fr);
            gap: 48px;
            align-items: center;
            padding: 58px 0 76px;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 18px;
            padding: 8px 12px;
            border-radius: 999px;
            background: #eaf6f4;
            color: #087260;
            font-weight: 800;
            font-size: 0.9rem;
        }

        h1 {
            margin: 0;
            font-size: clamp(2.65rem, 6vw, 5.4rem);
            line-height: 0.96;
            letter-spacing: -0.07em;
        }

        .hero p {
            max-width: 650px;
            margin: 24px 0 0;
            color: var(--muted);
            font-size: 1.16rem;
        }

        .cta-row {
            display: flex;
            flex-wrap: wrap;
            gap: 14px;
            margin-top: 32px;
        }

        .button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 50px;
            padding: 0 22px;
            border-radius: 14px;
            text-decoration: none;
            font-weight: 800;
        }

        .button.primary {
            background: var(--primary);
            color: white;
            box-shadow: 0 14px 30px rgba(35, 100, 255, 0.25);
        }

        .button.secondary {
            background: white;
            color: var(--primary-dark);
            border: 1px solid var(--line);
        }

        .product-card {
            position: relative;
            overflow: hidden;
            padding: 24px;
            border: 1px solid rgba(255, 255, 255, 0.65);
            border-radius: 34px;
            background: rgba(255, 255, 255, 0.82);
            box-shadow: var(--shadow);
            backdrop-filter: blur(18px);
        }

        .sync-strip {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
            margin-bottom: 18px;
        }

        .sync-strip span {
            padding: 10px;
            border-radius: 14px;
            background: #f0f4ff;
            color: var(--primary-dark);
            text-align: center;
            font-weight: 800;
        }

>>>>>>> Stashed changes
        .screen {
            padding: 20px;
            border-radius: 24px;
            background: #10182b;
            color: white;
        }

        .screen-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 18px;
        }

        .status {
            padding: 6px 10px;
            border-radius: 999px;
            background: rgba(21, 200, 165, 0.16);
            color: #7df5dd;
            font-size: 0.82rem;
            font-weight: 800;
        }

        .appointment {
            display: grid;
            grid-template-columns: 70px 1fr auto;
            gap: 14px;
            align-items: center;
            margin-top: 12px;
            padding: 14px;
            border-radius: 18px;
            background: rgba(255, 255, 255, 0.08);
        }

        .appointment strong,
        .appointment span {
            display: block;
        }

        .appointment span {
            color: #aeb9d2;
            font-size: 0.9rem;
        }

        .badge {
            padding: 7px 10px;
            border-radius: 999px;
            background: white;
            color: var(--primary-dark);
            font-weight: 900;
            font-size: 0.8rem;
        }

        .section-heading {
            max-width: 760px;
            margin-bottom: 28px;
        }

        .section-heading h2 {
            margin: 0 0 10px;
            font-size: clamp(2rem, 4vw, 3.2rem);
            line-height: 1;
            letter-spacing: -0.05em;
        }

        .section-heading p {
            margin: 0;
            color: var(--muted);
        }

        .features {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            padding-bottom: 76px;
        }

        .feature {
            padding: 22px;
            border: 1px solid var(--line);
            border-radius: 22px;
            background: var(--panel);
            box-shadow: 0 12px 26px rgba(23, 32, 51, 0.05);
        }

        .feature h3 {
            margin: 0 0 8px;
            letter-spacing: -0.03em;
        }

        .feature p {
            margin: 0;
            color: var(--muted);
        }

        .workflow {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            margin-bottom: 76px;
        }

        .step {
            padding: 24px;
            border-radius: 24px;
            background: #172033;
            color: white;
        }

        .step-number {
            color: #7df5dd;
            font-weight: 900;
        }

        footer {
            padding: 34px 0 48px;
            color: var(--muted);
            border-top: 1px solid var(--line);
        }

        @media (max-width: 880px) {
            header {
                align-items: flex-start;
                gap: 16px;
                flex-direction: column;
            }

            .hero,
            .features,
            .workflow {
                grid-template-columns: 1fr;
            }

            .hero {
                padding-top: 24px;
            }
        }
    </style>
</head>
<<<<<<< Updated upstream
<body>
    <header>
        <div class="brand"><span class="brand-mark">✓</span> ControlHub Appuntamenti</div>
        <div class="nav-pill">Sincronizzato su iOS, Android, web e tablet</div>
    </header>

=======

<header>
        <div class="brand"><span class="brand-mark">✓</span> ControlHub Appuntamenti</div>
        <div class="nav-pill">Sincronizzato su iOS, Android, web e tablet</div>
    </header>
<body>
>>>>>>> Stashed changes
    <main>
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
                        <span><?php echo htmlspecialchars($platform); ?></span>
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
                <?php foreach ($features as [$title, $description]): ?>
                    <article class="feature">
                        <h3><?php echo htmlspecialchars($title); ?></h3>
                        <p><?php echo htmlspecialchars($description); ?></p>
                    </article>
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
    </main>

    <footer>
        <strong>ControlHub Appuntamenti</strong> — applicazione iOS e Android, sito web e pannello desktop sincronizzati.
    </footer>
<<<<<<< Updated upstream
</body>
</html>
=======
</body>
>>>>>>> Stashed changes
