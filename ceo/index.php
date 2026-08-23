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
        'imageUrl' => 'assets/img/photo_dg.jpeg',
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

function vcard_escape(string $value): string
{
    return str_replace(["\\", ";", ",", "\r\n", "\r", "\n"], ["\\\\", "\\;", "\\,", "\\n", "\\n", "\\n"], $value);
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
        'FN:' . vcard_escape($fullName),
    ];

    if ($company !== '') {
        $lines[] = 'ORG:' . vcard_escape($company);
    }
    if ($jobTitle !== '') {
        $lines[] = 'TITLE:' . vcard_escape($jobTitle);
    }
    if ($phone !== '') {
        $lines[] = 'TEL;TYPE=CELL:' . $phone;
    }
    if ($email !== '') {
        $lines[] = 'EMAIL;TYPE=INTERNET:' . vcard_escape($email);
    }
    if ($website !== '') {
        $lines[] = 'URL:' . vcard_escape($website);
    }
    if ($city !== '' || $country !== '') {
        // ADR format: PO Box;Extended;Street;City;Region;PostalCode;Country
        $street = (string)($profile['company']['address']['street'] ?? '');
        $zip = (string)($profile['company']['address']['zip'] ?? '');
        $lines[] = 'ADR;TYPE=WORK:;;' . vcard_escape($street) . ';' . vcard_escape($city) . ';;' . vcard_escape($zip) . ';' . vcard_escape($country);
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
    header('Content-Length: ' . strlen($vcard));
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
            'image' => (string)($person['imageUrl'] ?? ''),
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
    <meta property="og:image" content="<?= e((string)($person['imageUrl'] ?? '')) ?>">

    <script type="application/ld+json">
        <?= json_encode($structuredData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>
    </script>

    <style>
        :root {
            --yellow: #ffcc20;
            --black: #000000;
            --white: #ffffff;
            --muted: #4d4d4d;
            --stroke: #dedede;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: ui-sans-serif, system-ui, -apple-system, Segoe UI, Roboto, Arial, "Noto Sans", "Liberation Sans", sans-serif;
            background: linear-gradient(135deg, var(--yellow) 0 22%, var(--white) 22% 78%, var(--black) 78%);
            background-attachment: fixed;
            color: var(--black);
            line-height: 1.45;
        }

        a {
            color: inherit;
        }

        .wrap {
            max-width: 1040px;
            margin: 0 auto;
            padding: 24px 16px 64px;
        }

        .topbar {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 12px;
            margin-bottom: 16px;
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
            background: var(--white);
            border: 1px solid var(--stroke);
            border-radius: 22px;
            padding: 22px;
            box-shadow: 0 18px 45px rgba(0, 0, 0, .15);
        }

        .profileCard {
            padding: 0;
            overflow: hidden;
        }

        .hero {
            display: grid;
            grid-template-columns: minmax(190px, .82fr) 1.18fr;
            min-height: 430px;
        }

        .portrait {
            position: relative;
            overflow: hidden;
            background: #171717;
        }

        .portrait::after {
            content: "";
            position: absolute;
            inset: auto 0 0;
            height: 36%;
            background: linear-gradient(transparent, rgba(0, 0, 0, .5));
            pointer-events: none;
        }

        .portrait>img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center 38%;
            display: block;
        }

        .portraitLabel {
            position: absolute;
            z-index: 1;
            left: 16px;
            bottom: 16px;
            padding: 7px 10px;
            border-left: 3px solid var(--yellow);
            color: var(--white);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .11em;
            text-transform: uppercase;
        }

        .profileContent {
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 28px 24px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 18px;
        }

        .brand img {
            width: 62px;
            height: 48px;
            object-fit: contain;
        }

        .brand::after {
            content: "";
            width: 42px;
            height: 4px;
            border-radius: 10px;
            background: var(--yellow);
        }

        h1 {
            margin: 0;
            font-size: clamp(25px, 4vw, 34px);
            letter-spacing: 0.2px;
        }

        .subtitle {
            margin-top: 4px;
            color: var(--black);
            font-size: 14px;
            font-weight: 700;
        }

        .tagline {
            margin-top: 10px;
            color: var(--muted);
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
            background: var(--yellow);
            padding: 6px 10px;
            border-radius: 999px;
            font-size: 12px;
            color: var(--black);
            font-weight: 700;
        }

        .actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-top: 14px;
        }

        .profileContent .actions {
            margin-top: 20px;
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
            background: var(--white);
            color: var(--black);
            font-weight: 650;
            transition: transform .18s ease, background .18s ease;
        }

        .btn:hover {
            border-color: var(--black);
            transform: translateY(-1px);
        }

        .btn.primary {
            border-color: var(--yellow);
            background: var(--yellow);
        }

        .btn.secondary {
            border-color: var(--black);
            background: var(--black);
            color: var(--white);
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
            color: var(--black);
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
            background: #fffdf5;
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
            background: var(--yellow);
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

        .vcardButton {
            width: auto;
            background: var(--black);
            border-color: var(--black);
            color: var(--white);
            padding-inline: 18px;
        }

        @media (max-width: 560px) {
            .wrap {
                padding: 16px 12px 40px;
            }

            .hero {
                grid-template-columns: 1fr;
                text-align: center;
            }

            .portrait {
                height: min(112vw, 500px);
            }

            .portrait>img {
                object-position: center 35%;
            }

            .portraitLabel {
                left: 14px;
                bottom: 14px;
            }

            .profileContent {
                padding: 24px 18px;
            }

            .brand {
                justify-content: center;
            }

            .chips {
                justify-content: center;
            }

            .topbar {
                justify-content: stretch;
            }

            .vcardButton {
                width: 100%;
            }
        }
    </style>
</head>

<body>
    <div class="wrap">
        <div class="topbar">
            <a class="btn vcardButton" href="?download=vcard" download="Paul-Alex-BRAUD.vcf">Ajouter à mes contacts</a>
        </div>

        <div class="grid">
            <div class="card profileCard">
                <div class="hero">
                    <div class="portrait">
                        <img src="<?= e((string)($person['imageUrl'] ?? '')) ?>" alt="Portrait de <?= e((string)($person['fullName'] ?? '')) ?>, Directeur Général de BANAMUR" width="720" height="1080">
                        <span class="portraitLabel">Directeur Général</span>
                    </div>
                    <div class="profileContent">
                        <div class="brand">
                            <img src="<?= e((string)($company['logoUrl'] ?? '')) ?>" alt="Logo <?= e((string)($company['name'] ?? 'BANAMUR')) ?>">
                        </div>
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
                </div>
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
                    <small>Ce que nous proposons</small>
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
