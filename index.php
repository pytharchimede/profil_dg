<?php

declare(strict_types=1);

/**
 * Modèle de page “profil CEO + entreprise” pour carte de visite via QR-code.
 * - Personnalise les champs dans $profile.
 * - Le QR code de la carte peut pointer vers cette URL (ex: https://domaine.tld/profil_dg/).
 */

$profile = [
    'person' => [
        'fullName' => 'Paul-Alex BRAUD',
        'jobTitle' => 'CEO / BANAMUR INDUSTRIES & TECHNOLOGIES',
        'photoUrl' => 'assets/img/img_boss.jpeg',
        'city' => 'Abidjan',
        'country' => 'CI',
        'tagline' => 'Bâtiment | Génie Civil | Génie Industriel | Charpente métallique | Tuyauterie | Chaudronnerie | Travaux neufs et de rénovation',
        'email' => 'braud@banamur.com',
        'phone' => '+2250505055262',
        // WhatsApp: format international sans espace (ex: +33600000000)
        'whatsapp' => '+2250505055262',
        'website' => 'https://www.banamur.com',
        'linkedin' => 'https://www.linkedin.com/in/paul-braud-388a04199/',
        'instagram' => 'https://www.instagram.com/votre-compte/',
        'x' => 'https://x.com/votre-compte',
    ],
    'company' => [
        'name' => 'BANAMUR INDUSTRIES & TECHNOLOGIES',
        'logoUrl' => 'assets/img/logo_banamur.jpg',
        'website' => 'http://www.banamur.com',
        'email' => 'braud@banamur.com',
        'address' => [
            'street' => 'Boulevard du Gabon Prolongé',
            'zip' => 'Koumassi',
            'city' => 'Abidjan',
            'country' => 'CI',
        ],
        'about' => 'Banamur Industries & Technologies est une entreprise ivoirienne spécialisée dans la construction, le génie civil et les solutions techniques pour les projets d’envergure.',
        'services' => [
            ['title' => 'Génie Civil', 'desc' => 'Réalisation d’ouvrages en béton armé, infrastructures et bâtiments industriels, avec exigence de qualité, sécurité et respect des délais.'],
            ['title' => 'Génie Industriel', 'desc' => 'Conception et installation de structures métalliques, tuyauteries et équipements industriels pour projets neufs ou en rénovation.'],
            ['title' => 'Génie Electrique', 'desc' => 'Études et déploiement de réseaux électriques HT/BT, armoires et systèmes industriels fiables et sécurisés.'],
        ],
    ],
    'cta' => [
        'primaryLabel' => 'Prendre RDV',
        'primaryUrl' => 'mailto:braud@banamur.com?subject=Demande%20de%20rendez-vous',
        'secondaryLabel' => 'Demander un devis',
        'secondaryUrl' => 'mailto:braud@banamur.com?subject=Demande%20de%20devis',
    ],
];

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function normalize_phone_for_tel(string $phone): string
{
    // Autorise + et chiffres seulement
    return preg_replace('/[^0-9+]/', '', $phone) ?? $phone;
}

function build_vcard(array $profile): string
{
    $fullName = (string)($profile['person']['fullName'] ?? '');
    $jobTitle = (string)($profile['person']['jobTitle'] ?? '');
    $email = (string)($profile['person']['email'] ?? '');
    $phone = normalize_phone_for_tel((string)($profile['person']['phone'] ?? ''));
    $website = (string)($profile['person']['website'] ?? '');
    $company = (string)($profile['company']['name'] ?? '');
    $city = (string)($profile['company']['address']['city'] ?? ($profile['person']['city'] ?? ''));
    $country = (string)($profile['company']['address']['country'] ?? ($profile['person']['country'] ?? ''));

    // vCard 3.0 (max compat)
    $lines = [
        'BEGIN:VCARD',
        'VERSION:3.0',
        'FN:' . $fullName,
    ];

    if ($company !== '') {
        $lines[] = 'ORG:' . $company;
    }
    if ($jobTitle !== '') {
        $lines[] = 'TITLE:' . $jobTitle;
    }
    if ($phone !== '') {
        $lines[] = 'TEL;TYPE=CELL:' . $phone;
    }
    if ($email !== '') {
        $lines[] = 'EMAIL;TYPE=INTERNET:' . $email;
    }
    if ($website !== '') {
        $lines[] = 'URL:' . $website;
    }
    if ($city !== '' || $country !== '') {
        // ADR format: PO Box;Extended;Street;City;Region;PostalCode;Country
        $lines[] = 'ADR;TYPE=WORK:;;;' . $city . ';;;' . $country;
    }

    $lines[] = 'END:VCARD';
    return implode("\r\n", $lines) . "\r\n";
}

// Téléchargement vCard
$download = (string)($_GET['download'] ?? '');
if ($download === 'vcard') {
    $filenameSafe = preg_replace('/[^a-z0-9\-_]+/i', '-', (string)($profile['person']['fullName'] ?? 'contact'));
    $filenameSafe = trim((string)$filenameSafe, '-');
    if ($filenameSafe === '') {
        $filenameSafe = 'contact';
    }

    $vcard = build_vcard($profile);
    header('Content-Type: text/vcard; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $filenameSafe . '.vcf"');
    header('X-Content-Type-Options: nosniff');
    echo $vcard;
    exit;
}

$person = $profile['person'];
$company = $profile['company'];
$cta = $profile['cta'];

$tel = normalize_phone_for_tel((string)($person['phone'] ?? ''));
$wa = normalize_phone_for_tel((string)($person['whatsapp'] ?? ''));

$pageTitle = (string)($person['fullName'] ?? 'Profil') . ' – ' . (string)($person['jobTitle'] ?? '');
$pageDesc = (string)($person['tagline'] ?? '');

$structuredData = [
    '@context' => 'https://schema.org',
    '@graph' => [
        [
            '@type' => 'Person',
            'name' => (string)($person['fullName'] ?? ''),
            'jobTitle' => (string)($person['jobTitle'] ?? ''),
            'image' => (string)($person['photoUrl'] ?? ''),
            'email' => (string)($person['email'] ?? ''),
            'telephone' => $tel,
            'url' => (string)($person['website'] ?? ''),
            'sameAs' => array_values(array_filter([
                (string)($person['linkedin'] ?? ''),
                (string)($person['instagram'] ?? ''),
                (string)($person['x'] ?? ''),
            ])),
            'worksFor' => [
                '@type' => 'Organization',
                'name' => (string)($company['name'] ?? ''),
                'url' => (string)($company['website'] ?? ''),
                'logo' => (string)($company['logoUrl'] ?? ''),
            ],
        ],
        [
            '@type' => 'Organization',
            'name' => (string)($company['name'] ?? ''),
            'url' => (string)($company['website'] ?? ''),
            'logo' => (string)($company['logoUrl'] ?? ''),
            'identifier' => (string)($company['siret'] ?? ''),
        ],
    ],
];

?>
<!doctype html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?></title>
    <meta name="description" content="<?= e($pageDesc) ?>">

    <meta property="og:title" content="<?= e($pageTitle) ?>">
    <meta property="og:description" content="<?= e($pageDesc) ?>">
    <meta property="og:type" content="profile">
    <meta property="og:image" content="<?= e((string)($person['photoUrl'] ?? '')) ?>">

    <script type="application/ld+json">
        <?= json_encode($structuredData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>
    </script>

    <style>
        :root {
            --bg: #0b1220;
            --card: #111a2e;
            --muted: #94a3b8;
            --text: #e5e7eb;
            --accent: #60a5fa;
            --accent-2: #34d399;
            --stroke: rgba(148, 163, 184, 0.18);
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: ui-sans-serif, system-ui, -apple-system, Segoe UI, Roboto, Arial, "Noto Sans", "Liberation Sans", sans-serif;
            background: radial-gradient(1100px 800px at 20% 5%, rgba(96, 165, 250, 0.16), transparent 60%),
                radial-gradient(900px 700px at 80% 0%, rgba(52, 211, 153, 0.12), transparent 55%),
                var(--bg);
            color: var(--text);
            line-height: 1.45;
        }

        a {
            color: inherit;
        }

        .wrap {
            max-width: 980px;
            margin: 0 auto;
            padding: 24px 16px 64px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 16px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }

        .brand img {
            width: 28px;
            height: 28px;
            border-radius: 8px;
            border: 1px solid var(--stroke);
            background: rgba(255, 255, 255, 0.06);
        }

        .brand span {
            font-weight: 650;
            letter-spacing: 0.2px;
        }

        .grid {
            display: grid;
            grid-template-columns: 1.05fr 0.95fr;
            gap: 16px;
        }

        @media (max-width: 860px) {
            .grid {
                grid-template-columns: 1fr;
            }
        }

        .card {
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.06), rgba(255, 255, 255, 0.03));
            border: 1px solid var(--stroke);
            border-radius: 18px;
            padding: 18px;
            backdrop-filter: blur(10px);
        }

        .hero {
            display: grid;
            grid-template-columns: 92px 1fr;
            gap: 14px;
            align-items: center;
        }

        .avatar {
            width: 92px;
            height: 92px;
            border-radius: 22px;
            border: 1px solid var(--stroke);
            overflow: hidden;
            padding: 6px;
            background: rgba(255, 255, 255, 0.06);
        }

        .avatar img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            border-radius: 16px;
            display: block;
        }

        h1 {
            margin: 0;
            font-size: 22px;
            letter-spacing: 0.2px;
        }

        .subtitle {
            margin-top: 4px;
            color: var(--muted);
            font-size: 14px;
        }

        .tagline {
            margin-top: 10px;
            color: rgba(229, 231, 235, 0.92);
            font-size: 15px;
        }

        .chips {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 12px;
        }

        .chip {
            border: 1px solid var(--stroke);
            background: rgba(255, 255, 255, 0.04);
            padding: 6px 10px;
            border-radius: 999px;
            font-size: 12px;
            color: var(--muted);
        }

        .actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-top: 14px;
        }

        @media (max-width: 420px) {
            .actions {
                grid-template-columns: 1fr;
            }
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            padding: 10px 12px;
            border-radius: 12px;
            text-decoration: none;
            border: 1px solid var(--stroke);
            background: rgba(255, 255, 255, 0.06);
            color: var(--text);
            font-weight: 650;
        }

        .btn:hover {
            border-color: rgba(96, 165, 250, 0.6);
        }

        .btn.primary {
            border-color: rgba(96, 165, 250, 0.8);
            background: linear-gradient(180deg, rgba(96, 165, 250, 0.30), rgba(96, 165, 250, 0.12));
        }

        .btn.secondary {
            border-color: rgba(52, 211, 153, 0.85);
            background: linear-gradient(180deg, rgba(52, 211, 153, 0.22), rgba(52, 211, 153, 0.10));
        }

        .sectionTitle {
            display: flex;
            align-items: baseline;
            justify-content: space-between;
            gap: 8px;
            margin: 0 0 10px;
        }

        .sectionTitle h2 {
            margin: 0;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.12em;
            color: rgba(229, 231, 235, 0.88);
        }

        .sectionTitle small {
            color: var(--muted);
        }

        .list {
            display: grid;
            gap: 10px;
        }

        .item {
            border: 1px solid var(--stroke);
            background: rgba(255, 255, 255, 0.04);
            border-radius: 14px;
            padding: 12px;
        }

        .item strong {
            display: block;
            font-size: 14px;
            margin-bottom: 4px;
        }

        .item p {
            margin: 0;
            color: var(--muted);
            font-size: 13px;
        }

        .links {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }

        @media (max-width: 420px) {
            .links {
                grid-template-columns: 1fr;
            }
        }

        .linkBox {
            border: 1px solid var(--stroke);
            background: rgba(255, 255, 255, 0.04);
            border-radius: 14px;
            padding: 12px;
            text-decoration: none;
        }

        .linkBox span {
            display: block;
            font-weight: 650;
            margin-bottom: 4px;
        }

        .linkBox small {
            color: var(--muted);
        }

        .footerNote {
            margin-top: 18px;
            color: var(--muted);
            font-size: 12px;
        }
    </style>
</head>

<body>
    <div class="wrap">
        <div class="topbar">
            <a class="brand" href="<?= e((string)($company['website'] ?? '#')) ?>" target="_blank" rel="noopener noreferrer">
                <img src="<?= e((string)($company['logoUrl'] ?? '')) ?>" alt="Logo">
                <span><?= e((string)($company['name'] ?? 'Entreprise')) ?></span>
            </a>
            <a class="btn" href="?download=vcard">Télécharger la vCard</a>
        </div>

        <div class="grid">
            <div class="card">
                <div class="hero">
                    <div class="avatar">
                        <img src="<?= e((string)($person['photoUrl'] ?? '')) ?>" alt="Photo de profil">
                    </div>
                    <div>
                        <h1><?= e((string)($person['fullName'] ?? '')) ?></h1>
                        <div class="subtitle">
                            <?= e((string)($person['jobTitle'] ?? '')) ?>
                            <?php if (!empty($person['city'])): ?>
                                · <?= e((string)$person['city']) ?>
                            <?php endif; ?>
                        </div>
                        <div class="tagline"><?= e((string)($person['tagline'] ?? '')) ?></div>

                        <div class="chips">
                            <?php if (!empty($company['website'])): ?>
                                <div class="chip">Site: <?= e(parse_url((string)$company['website'], PHP_URL_HOST) ?: (string)$company['website']) ?></div>
                            <?php endif; ?>
                            <?php if (!empty($company['siret'])): ?>
                                <div class="chip">SIRET: <?= e((string)$company['siret']) ?></div>
                            <?php endif; ?>
                            <?php if (!empty($company['address']['city'])): ?>
                                <div class="chip"><?= e((string)$company['address']['city']) ?></div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="actions">
                    <?php if (!empty($cta['primaryUrl'])): ?>
                        <a class="btn primary" href="<?= e((string)$cta['primaryUrl']) ?>" target="_blank" rel="noopener noreferrer">
                            <?= e((string)($cta['primaryLabel'] ?? 'Action')) ?>
                        </a>
                    <?php endif; ?>

                    <?php if (!empty($tel)): ?>
                        <a class="btn" href="tel:<?= e($tel) ?>">Appeler</a>
                    <?php endif; ?>

                    <?php if (!empty($person['email'])): ?>
                        <a class="btn" href="mailto:<?= e((string)$person['email']) ?>">Email</a>
                    <?php endif; ?>

                    <?php if (!empty($wa)): ?>
                        <a class="btn" href="https://wa.me/<?= e(ltrim($wa, '+')) ?>" target="_blank" rel="noopener noreferrer">WhatsApp</a>
                    <?php endif; ?>

                </div>

                <p class="footerNote">
                    <!-- Astuce carte de visite: le QR code pointe vers cette page, et le bouton “vCard” permet d’ajouter le contact en 1 clic. -->
                </p>
            </div>

            <div class="card">
                <div class="sectionTitle">
                    <h2>Entreprise</h2>
                    <?php if (!empty($company['website'])): ?>
                        <small><a href="<?= e((string)$company['website']) ?>" target="_blank" rel="noopener noreferrer">Voir le site</a></small>
                    <?php endif; ?>
                </div>

                <div class="item" style="margin-bottom: 10px;">
                    <strong><?= e((string)($company['name'] ?? '')) ?></strong>
                    <p><?= e((string)($company['about'] ?? '')) ?></p>
                    <?php if (!empty($company['address']['street']) || !empty($company['address']['zip']) || !empty($company['address']['city'])): ?>
                        <p style="margin-top: 8px;">
                            <?= e((string)($company['address']['street'] ?? '')) ?>
                            <?php if (!empty($company['address']['zip']) || !empty($company['address']['city'])): ?>
                                · <?= e(trim(((string)($company['address']['zip'] ?? '')) . ' ' . ((string)($company['address']['city'] ?? '')))) ?>
                            <?php endif; ?>
                        </p>
                    <?php endif; ?>
                </div>

                <div class="sectionTitle" style="margin-top: 14px;">
                    <h2>Services</h2>
                    <small>Ce que je propose</small>
                </div>
                <div class="list">
                    <?php foreach (($company['services'] ?? []) as $service): ?>
                        <div class="item">
                            <strong><?= e((string)($service['title'] ?? '')) ?></strong>
                            <p><?= e((string)($service['desc'] ?? '')) ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="sectionTitle" style="margin-top: 14px;">
                    <h2>Liens</h2>
                    <small>Réseaux & présence</small>
                </div>
                <div class="links">
                    <?php if (!empty($person['linkedin'])): ?>
                        <a class="linkBox" href="<?= e((string)$person['linkedin']) ?>" target="_blank" rel="noopener noreferrer">
                            <span>LinkedIn</span>
                            <small>Profil pro</small>
                        </a>
                    <?php endif; ?>
                    <?php if (!empty($company['website'])): ?>
                        <a class="linkBox" href="<?= e((string)$company['website']) ?>" target="_blank" rel="noopener noreferrer">
                            <span>Site entreprise</span>
                            <small><?= e(parse_url((string)$company['website'], PHP_URL_HOST) ?: (string)$company['website']) ?></small>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</body>

</html>