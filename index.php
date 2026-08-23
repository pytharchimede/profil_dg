<?php

declare(strict_types=1);

$profiles = [
    [
        'name' => 'Paul-Alex Braud',
        'initials' => 'PB',
        'role' => 'Directeur Général',
        'company' => 'BANAMUR',
        'folder' => 'ceo',
    ],
    [
        'name' => 'Diane Niamké Ellogne',
        'initials' => 'DE',
        'role' => 'Commerciale',
        'company' => 'BANAMUR',
        'folder' => 'diane-niamke-ellogne',
    ],
    [
        'name' => 'Jean Daniel N’Yaba',
        'initials' => 'JN',
        'role' => 'Responsable Achat',
        'company' => 'FIDEST',
        'folder' => 'jean-daniel-nyaba',
    ],
    [
        'name' => 'Ines N’guettia',
        'initials' => 'IN',
        'role' => 'Responsable Commerciale',
        'company' => 'FIDEST',
        'folder' => 'ines-nguettia-fidest',
    ],
    [
        'name' => 'Ines N’guettia',
        'initials' => 'IN',
        'role' => 'Responsable Commerciale',
        'company' => 'BANAMUR',
        'folder' => 'ines-nguettia-banamur',
    ],
];

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Annuaire professionnel | BANAMUR & FIDEST</title>
    <meta name="description" content="Retrouvez les profils professionnels des équipes BANAMUR et FIDEST.">
    <style>
        :root { --yellow:#ffcc20; --black:#000; --white:#fff; --muted:#5b5b5b; --stroke:#dedede; }
        * { box-sizing:border-box; }
        body { margin:0; min-height:100vh; font-family:ui-sans-serif,system-ui,-apple-system,"Segoe UI",Roboto,Arial,sans-serif; color:var(--black); background:linear-gradient(135deg,var(--yellow) 0 20%,var(--white) 20% 80%,var(--black) 80%); background-attachment:fixed; }
        a { color:inherit; }
        .wrap { width:min(1120px,calc(100% - 28px)); margin:0 auto; padding:34px 0 70px; }
        .hero { display:grid; grid-template-columns:1.25fr .75fr; min-height:310px; overflow:hidden; border:1px solid var(--stroke); border-radius:28px; background:var(--white); box-shadow:0 20px 52px rgba(0,0,0,.16); }
        .intro { display:flex; flex-direction:column; justify-content:center; padding:48px; }
        .brand { display:flex; align-items:center; gap:15px; margin-bottom:26px; }
        .brand img { width:132px; height:66px; object-fit:contain; }
        .brand::after { content:""; width:58px; height:5px; border-radius:20px; background:var(--yellow); }
        h1 { max-width:650px; margin:0; font-size:clamp(34px,6vw,60px); line-height:1; letter-spacing:-.035em; }
        .lead { max-width:610px; margin:18px 0 0; color:var(--muted); font-size:17px; }
        .hero-art { position:relative; display:grid; place-items:center; overflow:hidden; background:linear-gradient(145deg,#262626,#000); }
        .hero-art::before,.hero-art::after { content:""; position:absolute; border:4px solid var(--yellow); border-radius:50%; }
        .hero-art::before { width:260px; height:260px; opacity:.28; }
        .hero-art::after { width:180px; height:180px; opacity:.55; }
        .hero-mark { position:relative; z-index:1; color:var(--yellow); font-size:72px; font-weight:900; letter-spacing:-.08em; }
        .toolbar { display:flex; align-items:end; justify-content:space-between; gap:18px; margin:38px 0 16px; }
        .toolbar h2 { margin:0; font-size:24px; }
        .toolbar p { margin:4px 0 0; color:var(--muted); }
        .qr-link { flex:none; padding:11px 17px; border-radius:12px; color:var(--black); background:var(--yellow); text-decoration:none; font-weight:800; box-shadow:0 8px 20px rgba(0,0,0,.1); }
        .grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:18px; }
        .profile { display:grid; grid-template-columns:100px 1fr; gap:18px; align-items:center; padding:20px; border:1px solid var(--stroke); border-radius:22px; background:var(--white); box-shadow:0 14px 36px rgba(0,0,0,.12); text-decoration:none; transition:transform .18s ease,box-shadow .18s ease; }
        .profile:hover { transform:translateY(-3px); box-shadow:0 20px 42px rgba(0,0,0,.17); }
        .avatar { display:grid; place-items:center; width:100px; height:116px; border-radius:17px; color:var(--yellow); background:linear-gradient(145deg,#292929,#000); font-size:30px; font-weight:900; letter-spacing:-.05em; }
        .company { display:inline-block; margin-bottom:8px; padding:4px 8px; border-radius:999px; background:var(--yellow); font-size:11px; font-weight:850; letter-spacing:.06em; }
        .profile h3 { margin:0; font-size:20px; }
        .role { margin:4px 0 13px; color:var(--muted); font-size:14px; }
        .view { font-size:13px; font-weight:800; }
        .view::after { content:" →"; color:#c49400; }
        footer { margin-top:24px; color:#777; font-size:12px; text-align:center; }
        @media (max-width:780px) { .hero { grid-template-columns:1fr; } .hero-art { min-height:210px; } .intro { padding:34px 25px; } .grid { grid-template-columns:1fr; } }
        @media (max-width:520px) { .wrap { padding-top:14px; } .toolbar { align-items:stretch; flex-direction:column; } .qr-link { text-align:center; } .profile { grid-template-columns:76px 1fr; padding:14px; gap:14px; } .avatar { width:76px; height:96px; } }
    </style>
</head>
<body>
<main class="wrap">
    <section class="hero">
        <div class="intro">
            <div class="brand"><img src="ceo/assets/img/logo_banamur.png" alt="BANAMUR Industries & Technologies"></div>
            <h1>Notre annuaire professionnel</h1>
            <p class="lead">Découvrez les profils et les coordonnées des collaborateurs de BANAMUR et FIDEST.</p>
        </div>
        <div class="hero-art" aria-hidden="true"><span class="hero-mark">B&amp;F</span></div>
    </section>

    <div class="toolbar">
        <div>
            <h2>Nos collaborateurs</h2>
            <p>Sélectionnez une personne pour consulter son profil.</p>
        </div>
        <a class="qr-link" href="qr-codes.php">Voir tous les QR codes</a>
    </div>

    <section class="grid" aria-label="Liste des collaborateurs">
        <?php foreach ($profiles as $profile): ?>
            <a class="profile" href="<?= e($profile['folder']) ?>/">
                <div class="avatar" aria-hidden="true"><?= e($profile['initials']) ?></div>
                <div>
                    <span class="company"><?= e($profile['company']) ?></span>
                    <h3><?= e($profile['name']) ?></h3>
                    <p class="role"><?= e($profile['role']) ?></p>
                    <span class="view">Consulter le profil</span>
                </div>
            </a>
        <?php endforeach; ?>
    </section>

    <footer>BANAMUR &amp; FIDEST · Boulevard du Gabon prolongé, Abidjan</footer>
</main>
</body>
</html>
