<?php

declare(strict_types=1);

if (!isset($profile) || !is_array($profile)) {
    http_response_code(500);
    exit('Profil indisponible.');
}

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$name = (string) $profile['name'];
$jobTitle = (string) $profile['jobTitle'];
$company = (string) $profile['company'];
$email = (string) $profile['email'];
$phone = (string) $profile['phone'];
$website = (string) $profile['website'];
$location = (string) $profile['location'];
$activities = $profile['activities'];
$initials = (string) $profile['initials'];
$isBanamur = $company === 'BANAMUR';
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($name) ?> – <?= e($jobTitle) ?></title>
    <meta name="description" content="Profil professionnel de <?= e($name) ?>, <?= e($jobTitle) ?> chez <?= e($company) ?>.">
    <style>
        :root { --yellow:#ffcc20; --black:#000; --white:#fff; --muted:#555; --stroke:#dedede; }
        * { box-sizing:border-box; }
        body { margin:0; min-height:100vh; font-family:ui-sans-serif,system-ui,-apple-system,"Segoe UI",Roboto,Arial,sans-serif; background:linear-gradient(135deg,var(--yellow) 0 22%,var(--white) 22% 78%,var(--black) 78%); background-attachment:fixed; color:var(--black); line-height:1.45; }
        a { color:inherit; }
        .wrap { max-width:1040px; margin:0 auto; padding:56px 16px 64px; }
        .grid { display:grid; grid-template-columns:1.05fr .95fr; gap:16px; }
        .card { background:var(--white); border:1px solid var(--stroke); border-radius:22px; box-shadow:0 18px 45px rgba(0,0,0,.15); }
        .profile-card { overflow:hidden; }
        .hero { display:grid; grid-template-columns:minmax(190px,.82fr) 1.18fr; min-height:430px; }
        .portrait { position:relative; display:grid; place-items:center; overflow:hidden; background:linear-gradient(145deg,#242424,#000); }
        .portrait::before { content:""; position:absolute; width:230px; height:230px; border:3px solid var(--yellow); border-radius:50%; opacity:.28; }
        .portrait::after { content:""; position:absolute; inset:auto 0 0; height:36%; background:linear-gradient(transparent,rgba(0,0,0,.65)); }
        .initials { position:relative; z-index:1; color:var(--yellow); font-size:clamp(54px,8vw,84px); font-weight:850; letter-spacing:-.06em; }
        .portrait-label { position:absolute; z-index:2; left:16px; bottom:16px; padding:7px 10px; border-left:3px solid var(--yellow); color:var(--white); font-size:11px; font-weight:800; letter-spacing:.11em; text-transform:uppercase; }
        .content { display:flex; flex-direction:column; justify-content:center; padding:28px 24px; }
        .brand { display:flex; align-items:center; gap:10px; margin-bottom:18px; }
        .brand-name { font-size:17px; font-weight:900; letter-spacing:.08em; }
        .brand img { width:82px; height:54px; object-fit:contain; }
        .brand::after { content:""; width:42px; height:4px; border-radius:10px; background:var(--yellow); }
        h1 { margin:0; font-size:clamp(25px,4vw,34px); letter-spacing:.2px; }
        .subtitle { margin-top:4px; font-size:14px; font-weight:700; }
        .company { margin-top:10px; color:var(--muted); font-size:15px; }
        .chips { display:flex; flex-wrap:wrap; gap:8px; margin-top:18px; }
        .chip { border:1px solid var(--stroke); background:var(--yellow); padding:6px 10px; border-radius:999px; font-size:12px; font-weight:700; }
        .details { padding:22px; }
        .section-title { margin:0 0 10px; font-size:14px; text-transform:uppercase; letter-spacing:.12em; }
        .list { display:grid; gap:10px; }
        .item { border:1px solid var(--stroke); background:#fffdf5; border-radius:14px; padding:12px; }
        .item strong { display:block; margin-bottom:4px; font-size:13px; }
        .item p, .item a { margin:0; color:var(--muted); font-size:14px; overflow-wrap:anywhere; }
        .activities { display:flex; flex-wrap:wrap; gap:8px; margin-top:10px; }
        .activity { padding:7px 10px; border-radius:9px; background:var(--yellow); font-size:12px; font-weight:700; }
        @media (max-width:860px) { .grid { grid-template-columns:1fr; } }
        @media (max-width:560px) { .wrap { padding:16px 12px 40px; } .hero { grid-template-columns:1fr; text-align:center; } .portrait { min-height:320px; } .content { padding:24px 18px; } .brand,.chips { justify-content:center; } }
    </style>
</head>
<body>
<main class="wrap">
    <div class="grid">
        <section class="card profile-card">
            <div class="hero">
                <div class="portrait" aria-label="Monogramme de <?= e($name) ?>">
                    <span class="initials"><?= e($initials) ?></span>
                    <span class="portrait-label"><?= e($jobTitle) ?></span>
                </div>
                <div class="content">
                    <div class="brand">
                        <?php if ($isBanamur): ?>
                            <img src="../ceo/assets/img/logo_banamur.jpg" alt="Logo BANAMUR">
                        <?php else: ?>
                            <span class="brand-name">FIDEST</span>
                        <?php endif; ?>
                    </div>
                    <h1><?= e($name) ?></h1>
                    <div class="subtitle"><?= e($jobTitle) ?></div>
                    <div class="company"><?= e($company) ?></div>
                    <div class="chips"><span class="chip">Abidjan</span><span class="chip">Côte d’Ivoire</span></div>
                </div>
            </div>
        </section>

        <section class="card details">
            <h2 class="section-title">Coordonnées</h2>
            <div class="list">
                <div class="item"><strong>Adresse mail</strong><a href="mailto:<?= e($email) ?>"><?= e($email) ?></a></div>
                <div class="item"><strong>Téléphone</strong><a href="tel:+225<?= e($phone) ?>"><?= e($phone) ?></a></div>
                <div class="item"><strong>Site internet</strong><a href="<?= e($website) ?>" target="_blank" rel="noopener noreferrer"><?= e(preg_replace('#^https?://#', '', $website) ?? $website) ?></a></div>
                <div class="item"><strong>Situation géographique</strong><p><?= e($location) ?></p></div>
            </div>
            <h2 class="section-title" style="margin-top:18px">Activités de <?= e($company) ?></h2>
            <div class="activities">
                <?php foreach ($activities as $activity): ?><span class="activity"><?= e((string) $activity) ?></span><?php endforeach; ?>
            </div>
        </section>
    </div>
</main>
</body>
</html>
