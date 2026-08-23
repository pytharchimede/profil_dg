<?php
$_GET['brand'] = 'fidest';
require dirname(__DIR__) . '/qr-directory.php';
exit;

$profiles = [
    [
        'name' => 'Paul-Alex Braud',
        'role' => 'Directeur Général',
        'folder' => 'ceo',
    ],
    [
        'name' => 'Diane Niamké Ellogne',
        'role' => 'Commerciale · BANAMUR',
        'folder' => 'diane-niamke-ellogne',
    ],
    [
        'name' => 'Jean Daniel N’Yaba',
        'role' => 'Responsable Achat · FIDEST',
        'folder' => 'jean-daniel-nyaba',
    ],
    [
        'name' => 'Ines N’guettia',
        'role' => 'Responsable Commerciale · FIDEST',
        'folder' => 'ines-nguettia-fidest',
    ],
    [
        'name' => 'Ines N’guettia',
        'role' => 'Responsable Commerciale · BANAMUR',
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
    <title>QR codes des profils</title>
    <meta name="description" content="QR codes officiels des profils FIDEST">
    <style>
        :root { --yellow:#FABD02; --black:#22254B; --white:#fff; --muted:#55586f; --stroke:#dddde5; }
        * { box-sizing:border-box; }
        body { margin:0; min-height:100vh; font-family:ui-sans-serif,system-ui,-apple-system,"Segoe UI",Roboto,Arial,sans-serif; color:var(--black); background:linear-gradient(135deg,var(--yellow) 0 18%,var(--white) 18% 82%,var(--black) 82%); background-attachment:fixed; }
        main { width:min(1180px,calc(100% - 28px)); margin:0 auto; padding:48px 0 70px; }
        header { max-width:720px; margin-bottom:28px; padding:24px; border-radius:20px; background:rgba(255,255,255,.95); box-shadow:0 16px 40px rgba(0,0,0,.12); }
        .brand { display:flex; align-items:center; gap:14px; margin-bottom:14px; }
        .brand img { width:110px; height:58px; object-fit:contain; }
        .brand::after { content:""; width:55px; height:5px; border-radius:10px; background:var(--yellow); }
        h1 { margin:0; font-size:clamp(27px,5vw,42px); line-height:1.05; }
        header p { margin:10px 0 0; color:var(--muted); }
        .grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:20px; }
        .card { padding:22px; border:1px solid var(--stroke); border-radius:24px; background:var(--white); box-shadow:0 18px 45px rgba(0,0,0,.15); }
        .qr-frame { position:relative; display:grid; place-items:center; width:min(100%,390px); aspect-ratio:1; margin:0 auto 20px; padding:22px; border:7px solid var(--black); border-radius:56px; background:var(--white); }
        .qr-frame::before { content:""; position:absolute; inset:11px; border:7px solid var(--yellow); border-radius:42px; pointer-events:none; }
        .frame-cut { position:absolute; z-index:2; width:12px; height:24px; background:var(--white); pointer-events:none; }
        .frame-cut.left-top { left:-8px; top:18%; }
        .frame-cut.right-top { right:-8px; top:18%; }
        .frame-cut.right-bottom { right:-8px; top:73%; }
        .qr { position:relative; z-index:1; width:100%; }
        .qr canvas, .qr svg { display:block; width:100% !important; height:auto !important; }
        h2 { margin:0; font-size:20px; }
        .role { margin:3px 0 10px; color:var(--muted); font-size:14px; }
        .url { display:block; margin-bottom:15px; color:var(--black); font-size:13px; overflow-wrap:anywhere; }
        .download { width:100%; padding:11px 14px; border:0; border-radius:12px; color:var(--black); background:var(--yellow); font:inherit; font-weight:800; cursor:pointer; }
        .download:hover { filter:brightness(.96); transform:translateY(-1px); }
        .error { padding:24px; color:#8b0000; text-align:center; }
        @media (max-width:760px) { main { padding-top:16px; } .grid { grid-template-columns:1fr; } .card { padding:16px; } .qr-frame { border-radius:44px; } }
    </style>
</head>
<body>
<main>
    <header>
        <div class="brand"><img src="assets/img/logo_fidest.png" alt="FIDEST"></div>
        <h1>QR codes des profils</h1>
        <p>Scannez un code pour accéder directement au profil professionnel correspondant.</p>
    </header>

    <div class="grid">
        <?php foreach ($profiles as $index => $profile): ?>
            <?php $url = 'https://personnel.fidest.ci/fidest/' . $profile['folder'] . '/'; ?>
            <article class="card">
                <div class="qr-frame">
                    <span class="frame-cut left-top" aria-hidden="true"></span>
                    <span class="frame-cut right-top" aria-hidden="true"></span>
                    <span class="frame-cut right-bottom" aria-hidden="true"></span>
                    <div class="qr" id="qr-<?= $index ?>" aria-label="QR code de <?= e($profile['name']) ?>"></div>
                </div>
                <h2><?= e($profile['name']) ?></h2>
                <p class="role"><?= e($profile['role']) ?></p>
                <a class="url" href="<?= e($url) ?>" target="_blank" rel="noopener noreferrer"><?= e($url) ?></a>
                <button class="download" type="button" data-qr="<?= $index ?>" data-file="qr-<?= e($profile['folder']) ?>">Télécharger le QR code</button>
            </article>
        <?php endforeach; ?>
    </div>
</main>

<script src="assets/js/qr-code-styling.js"></script>
<script>
    const profiles = <?= json_encode(array_map(
        static fn(array $profile): array => [
            'url' => 'https://personnel.fidest.ci/fidest/' . $profile['folder'] . '/',
            'folder' => $profile['folder'],
        ],
        $profiles
    ), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>;

    const qrCodes = profiles.map((profile, index) => {
        const qrCode = new QRCodeStyling({
            width: 700,
            height: 700,
            type: 'canvas',
            data: profile.url,
            image: 'assets/img/logo_fidest.png',
            margin: 76,
            qrOptions: { errorCorrectionLevel: 'Q' },
            imageOptions: { crossOrigin: 'anonymous', margin: 8, imageSize: .16, hideBackgroundDots: true },
            dotsOptions: { color: '#22254B', type: 'rounded' },
            backgroundOptions: { color: '#ffffff' },
            cornersSquareOptions: { color: '#FABD02', type: 'extra-rounded' },
            cornersDotOptions: { color: '#22254B', type: 'extra-rounded' }
        });

        qrCode.append(document.getElementById(`qr-${index}`));
        return qrCode;
    });

    document.querySelectorAll('.download').forEach((button) => {
        button.addEventListener('click', async () => {
            const index = Number(button.dataset.qr);
            const source = document.querySelector(`#qr-${index} canvas`);
            if (!source) return;

            const size = 820;
            const canvas = document.createElement('canvas');
            canvas.width = size;
            canvas.height = size;
            const context = canvas.getContext('2d');

            context.fillStyle = '#ffffff';
            context.fillRect(0, 0, size, size);

            const roundedRectangle = (x, y, width, height, radius) => {
                context.beginPath();
                context.roundRect(x, y, width, height, radius);
            };

            context.strokeStyle = '#22254B';
            context.lineWidth = 14;
            roundedRectangle(20, 20, 780, 780, 88);
            context.stroke();

            context.strokeStyle = '#FABD02';
            context.lineWidth = 14;
            roundedRectangle(47, 47, 726, 726, 66);
            context.stroke();

            context.fillStyle = '#ffffff';
            const cutHeight = 48;
            context.fillRect(7, size * .18, 28, cutHeight);
            context.fillRect(size - 35, size * .18, 28, cutHeight);
            context.fillRect(size - 35, size * .73, 28, cutHeight);

            context.drawImage(source, 70, 70, 680, 680);

            const link = document.createElement('a');
            link.download = `${button.dataset.file}.png`;
            link.href = canvas.toDataURL('image/png');
            link.click();
        });
    });
</script>
</body>
</html>
