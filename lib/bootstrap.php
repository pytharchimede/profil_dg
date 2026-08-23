<?php

declare(strict_types=1);

const APP_ROOT = __DIR__ . '/..';
const PROFILE_DB = APP_ROOT . '/data/profiles.json';
const ADMIN_DB = APP_ROOT . '/data/admin.json';
const PUBLIC_ORIGIN = 'https://personnel.fidest.ci';

function app_session_start(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        $sessionPath = APP_ROOT . '/data/sessions';
        if (!is_dir($sessionPath)) mkdir($sessionPath, 0770, true);
        session_save_path($sessionPath);
        session_name('personnel_admin');
        session_set_cookie_params(['httponly' => true, 'samesite' => 'Strict', 'secure' => !empty($_SERVER['HTTPS'])]);
        session_start();
    }
}

function h(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function read_database(): array
{
    $handle = fopen(PROFILE_DB, 'rb');
    if ($handle === false) throw new RuntimeException('Base de données inaccessible.');
    try {
        flock($handle, LOCK_SH);
        $json = stream_get_contents($handle);
        $data = json_decode((string)$json, true, 512, JSON_THROW_ON_ERROR);
        return is_array($data) ? $data : ['version' => 1, 'profiles' => []];
    } finally {
        flock($handle, LOCK_UN);
        fclose($handle);
    }
}

function write_database(array $data): void
{
    $handle = fopen(PROFILE_DB, 'c+');
    if ($handle === false) throw new RuntimeException('Base de données inaccessible en écriture.');
    try {
        if (!flock($handle, LOCK_EX)) throw new RuntimeException('Verrouillage impossible.');
        $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR) . "\n";
        ftruncate($handle, 0);
        rewind($handle);
        if (fwrite($handle, $json) === false) throw new RuntimeException('Écriture impossible.');
        fflush($handle);
    } finally {
        flock($handle, LOCK_UN);
        fclose($handle);
    }
}

function profiles(?string $brand = null, bool $includeInactive = false): array
{
    $items = read_database()['profiles'] ?? [];
    return array_values(array_filter($items, static fn(array $p): bool =>
        ($brand === null || ($p['brand'] ?? '') === $brand) && ($includeInactive || !empty($p['active']))
    ));
}

function find_profile(string $brand, string $slug, bool $includeInactive = false): ?array
{
    foreach (profiles($brand, $includeInactive) as $profile) {
        if (($profile['slug'] ?? '') === $slug) return $profile;
    }
    return null;
}

function profile_url(array $profile): string
{
    return PUBLIC_ORIGIN . '/' . rawurlencode((string)$profile['brand']) . '/' . rawurlencode((string)$profile['slug']) . '/';
}

function slugify(string $value): string
{
    $ascii = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $value) ?: $value;
    $slug = strtolower((string)preg_replace('/[^a-zA-Z0-9]+/', '-', $ascii));
    return trim($slug, '-') ?: 'profil';
}

function validate_profile_input(array $input): array
{
    $brand = strtolower(trim((string)($input['brand'] ?? '')));
    if (!in_array($brand, ['banamur', 'fidest'], true)) throw new InvalidArgumentException('Marque invalide.');
    $fullName = trim((string)($input['fullName'] ?? ''));
    $jobTitle = trim((string)($input['jobTitle'] ?? ''));
    if ($fullName === '' || $jobTitle === '') throw new InvalidArgumentException('Le nom et la fonction sont obligatoires.');
    $slug = slugify(trim((string)($input['slug'] ?? '')) ?: $fullName);
    $email = trim((string)($input['email'] ?? ''));
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) throw new InvalidArgumentException('Adresse mail invalide.');
    $website = trim((string)($input['website'] ?? ''));
    if ($website !== '' && !filter_var($website, FILTER_VALIDATE_URL)) throw new InvalidArgumentException('Site internet invalide.');
    $activities = $input['activities'] ?? [];
    if (is_string($activities)) $activities = preg_split('/[\r\n,]+/', $activities) ?: [];
    $activities = array_values(array_filter(array_map(static fn($v) => trim((string)$v), (array)$activities)));
    $parts = preg_split('/\s+/u', $fullName) ?: [];
    $autoInitials = implode('', array_map(static fn($p) => mb_strtoupper(mb_substr($p, 0, 1)), array_slice($parts, 0, 2)));
    return [
        'brand' => $brand, 'slug' => $slug, 'fullName' => $fullName,
        'initials' => mb_substr(trim((string)($input['initials'] ?? '')) ?: $autoInitials, 0, 3),
        'jobTitle' => $jobTitle, 'companyName' => trim((string)($input['companyName'] ?? strtoupper($brand))),
        'email' => $email, 'phone' => trim((string)($input['phone'] ?? '')), 'website' => $website,
        'location' => trim((string)($input['location'] ?? '')), 'activities' => $activities,
        'active' => filter_var($input['active'] ?? true, FILTER_VALIDATE_BOOL),
    ];
}

function admin_exists(): bool { return is_file(ADMIN_DB); }

function create_admin(string $username, string $password): void
{
    if (admin_exists()) throw new RuntimeException('Le compte administrateur existe déjà.');
    if (mb_strlen($username) < 3 || mb_strlen($password) < 10) throw new InvalidArgumentException('Identifiant de 3 caractères et mot de passe de 10 caractères minimum requis.');
    $payload = ['username' => $username, 'passwordHash' => password_hash($password, PASSWORD_DEFAULT), 'createdAt' => date(DATE_ATOM)];
    file_put_contents(ADMIN_DB, json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n", LOCK_EX);
}

function login_admin(string $username, string $password): bool
{
    if (!admin_exists()) return false;
    $admin = json_decode((string)file_get_contents(ADMIN_DB), true);
    if (!is_array($admin) || !hash_equals((string)($admin['username'] ?? ''), $username) || !password_verify($password, (string)($admin['passwordHash'] ?? ''))) return false;
    app_session_start(); session_regenerate_id(true); $_SESSION['admin'] = $username; return true;
}

function is_admin(): bool { app_session_start(); return isset($_SESSION['admin']); }
function require_admin(): void { if (!is_admin()) { http_response_code(401); throw new RuntimeException('Authentification requise.'); } }
function csrf_token(): string { app_session_start(); return $_SESSION['csrf'] ??= bin2hex(random_bytes(24)); }
function verify_csrf(?string $token): void { if (!$token || !hash_equals(csrf_token(), $token)) throw new RuntimeException('Jeton de sécurité invalide.'); }
