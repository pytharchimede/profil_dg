<?php

declare(strict_types=1);
require dirname(__DIR__) . '/lib/bootstrap.php';
app_session_start();
$error = '';

if (isset($_GET['logout'])) {
    $_SESSION = []; session_destroy(); header('Location: ./'); exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !admin_exists()) {
    try {
        verify_csrf($_POST['_csrf'] ?? null);
        if (($_POST['password'] ?? '') !== ($_POST['confirm'] ?? '')) throw new InvalidArgumentException('Les mots de passe ne correspondent pas.');
        create_admin(trim((string)($_POST['username'] ?? '')), (string)($_POST['password'] ?? ''));
        login_admin(trim((string)$_POST['username']), (string)$_POST['password']);
        header('Location: ./'); exit;
    } catch (Throwable $e) { $error = $e->getMessage(); }
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && !is_admin()) {
    try {
        verify_csrf($_POST['_csrf'] ?? null);
        if (!login_admin(trim((string)($_POST['username'] ?? '')), (string)($_POST['password'] ?? ''))) $error = 'Identifiants incorrects.';
        else { header('Location: ./'); exit; }
    } catch (Throwable $e) { $error = $e->getMessage(); }
}

$authenticated = is_admin();
$items = $authenticated ? profiles(null, true) : [];
?>
<!doctype html><html lang="fr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Administration des profils</title>
<style>
:root{--gold:#FABD02;--navy:#22254B;--bg:#f4f5f8;--red:#a52323}*{box-sizing:border-box}body{margin:0;font-family:system-ui,-apple-system,"Segoe UI",sans-serif;background:var(--bg);color:var(--navy)}a{color:inherit}.shell{width:min(1220px,calc(100% - 28px));margin:auto;padding:28px 0 60px}.bar{display:flex;align-items:center;justify-content:space-between;gap:20px;margin-bottom:24px}.logo{height:48px}.panel,.card{background:#fff;border:1px solid #dedfe7;border-radius:18px;box-shadow:0 12px 30px rgba(34,37,75,.08)}.login{max-width:470px;margin:10vh auto;padding:28px}.login h1{margin-top:0}.field{display:grid;gap:6px}.field label{font-size:12px;font-weight:800}.field input,.field textarea,.field select{width:100%;padding:10px;border:1px solid #cfd1dd;border-radius:9px;font:inherit}.field textarea{min-height:82px;resize:vertical}.form{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px;padding:20px}.full{grid-column:1/-1}.actions{display:flex;gap:9px;flex-wrap:wrap}.btn{display:inline-flex;align-items:center;justify-content:center;padding:10px 15px;border:0;border-radius:10px;background:var(--gold);color:var(--navy);font:inherit;font-weight:800;text-decoration:none;cursor:pointer}.btn.secondary{background:var(--navy);color:#fff}.btn.danger{background:#fee;color:var(--red)}.message{padding:11px;border-radius:9px;background:#fff3cd;margin-bottom:14px}.top{display:flex;align-items:center;justify-content:space-between;gap:15px}.profiles{display:grid;gap:12px;margin-top:20px}.profile{display:grid;grid-template-columns:1fr auto;gap:15px;padding:16px}.profile h3{margin:0 0 4px}.meta{color:#666;font-size:13px}.badge{display:inline-block;padding:3px 7px;border-radius:999px;background:var(--gold);font-size:11px;font-weight:900}.hidden{display:none!important}@media(max-width:700px){.form{grid-template-columns:1fr}.full{grid-column:auto}.profile{grid-template-columns:1fr}.bar,.top{align-items:flex-start;flex-direction:column}}
</style></head><body><main class="shell">
<?php if (!$authenticated): ?>
<section class="panel login"><img class="logo" src="../fidest/assets/img/logo_fidest.png" alt="FIDEST"><h1><?= admin_exists() ? 'Connexion' : 'Créer le compte administrateur' ?></h1>
<?php if ($error): ?><div class="message"><?= h($error) ?></div><?php endif; ?>
<form method="post" class="form" style="padding:0"><input type="hidden" name="_csrf" value="<?= h(csrf_token()) ?>">
<div class="field full"><label>Identifiant</label><input name="username" required minlength="3" autocomplete="username"></div>
<div class="field full"><label>Mot de passe</label><input type="password" name="password" required minlength="10" autocomplete="<?= admin_exists() ? 'current-password' : 'new-password' ?>"></div>
<?php if (!admin_exists()): ?><div class="field full"><label>Confirmer le mot de passe</label><input type="password" name="confirm" required minlength="10" autocomplete="new-password"></div><?php endif; ?>
<button class="btn full" type="submit"><?= admin_exists() ? 'Se connecter' : 'Créer et se connecter' ?></button></form></section>
<?php else: ?>
<div class="bar"><div><h1 style="margin:0">Gestion des profils</h1><div class="meta">BANAMUR &amp; FIDEST</div></div><div class="actions"><a class="btn" href="../fidest/qr-codes.php">QR FIDEST</a><a class="btn secondary" href="?logout=1">Déconnexion</a></div></div>
<section class="panel"><div class="top" style="padding:20px 20px 0"><div><h2 id="form-title" style="margin:0">Ajouter une personne</h2><div class="meta">Le lien public est créé automatiquement.</div></div><button id="cancel" class="btn secondary hidden" type="button">Annuler la modification</button></div>
<form id="profile-form" class="form"><input type="hidden" name="id"><div class="field"><label>Marque</label><select name="brand" required><option value="fidest">FIDEST</option><option value="banamur">BANAMUR</option></select></div><div class="field"><label>Nom du lien (facultatif)</label><input name="slug" placeholder="généré depuis le nom"></div><div class="field"><label>Nom complet *</label><input name="fullName" required></div><div class="field"><label>Initiales</label><input name="initials" maxlength="3"></div><div class="field"><label>Fonction *</label><input name="jobTitle" required></div><div class="field"><label>Entreprise</label><input name="companyName"></div><div class="field"><label>Adresse mail</label><input type="email" name="email"></div><div class="field"><label>Téléphone</label><input name="phone"></div><div class="field"><label>Site internet</label><input type="url" name="website" placeholder="https://..."></div><div class="field"><label>Situation géographique</label><input name="location"></div><div class="field full"><label>Activités (une par ligne)</label><textarea name="activities"></textarea></div><div class="field"><label>État</label><select name="active"><option value="1">Actif</option><option value="0">Masqué</option></select></div><div class="actions" style="align-items:end"><button class="btn" type="submit">Enregistrer</button></div><div id="form-message" class="message full hidden"></div></form></section>
<section class="profiles" id="profiles"></section>
<script>
const csrf=<?= json_encode(csrf_token()) ?>;const initial=<?= json_encode($items,JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE) ?>;let data=initial;const form=document.querySelector('#profile-form'),list=document.querySelector('#profiles'),msg=document.querySelector('#form-message'),cancel=document.querySelector('#cancel');
const esc=s=>String(s??'').replace(/[&<>'"]/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;',"'":'&#39;','"':'&quot;'}[c]));
function url(p){return `<?= PUBLIC_ORIGIN ?>/${p.brand}/${p.slug}/`}function render(){list.innerHTML=data.map(p=>`<article class="card profile"><div><span class="badge">${esc(p.brand.toUpperCase())}</span><h3>${esc(p.fullName)}</h3><div class="meta">${esc(p.jobTitle)} · ${esc(p.companyName)} · ${p.active?'Actif':'Masqué'}</div><a class="meta" href="${url(p)}" target="_blank">${url(p)}</a></div><div class="actions"><button class="btn" onclick="editProfile('${esc(p.id)}')">Modifier</button><a class="btn secondary" href="../qr.php?brand=${encodeURIComponent(p.brand)}&slug=${encodeURIComponent(p.slug)}" target="_blank">QR code</a><button class="btn danger" onclick="removeProfile('${esc(p.id)}')">Supprimer</button></div></article>`).join('')||'<div class="panel" style="padding:20px">Aucun profil.</div>'}render();
function editProfile(id){const p=data.find(x=>x.id===id);if(!p)return;for(const [k,v] of Object.entries(p)){if(form.elements[k])form.elements[k].value=Array.isArray(v)?v.join('\n'):(v===true?'1':v===false?'0':v)}document.querySelector('#form-title').textContent='Modifier la personne';cancel.classList.remove('hidden');form.scrollIntoView({behavior:'smooth'})}function reset(){form.reset();form.elements.id.value='';document.querySelector('#form-title').textContent='Ajouter une personne';cancel.classList.add('hidden')}cancel.onclick=reset;
async function call(method,payload){const r=await fetch('../api/profiles.php',{method,headers:{'Content-Type':'application/json','X-CSRF-Token':csrf},body:JSON.stringify(payload)});const j=await r.json();if(!r.ok)throw new Error(j.error||'Erreur');return j}
form.onsubmit=async e=>{e.preventDefault();const payload=Object.fromEntries(new FormData(form));payload.activities=payload.activities.split(/\n|,/).map(x=>x.trim()).filter(Boolean);payload.active=payload.active==='1';try{const id=payload.id;const j=await call(id?'PUT':'POST',payload);if(id)data=data.map(p=>p.id===id?j.data:p);else data.push(j.data);reset();render();msg.textContent='Profil enregistré.';msg.classList.remove('hidden')}catch(err){msg.textContent=err.message;msg.classList.remove('hidden')}};
async function removeProfile(id){if(!confirm('Supprimer définitivement ce profil ?'))return;try{await call('DELETE',{id});data=data.filter(p=>p.id!==id);render()}catch(err){alert(err.message)}}
</script>
<?php endif; ?></main></body></html>
