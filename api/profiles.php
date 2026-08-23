<?php

declare(strict_types=1);
require dirname(__DIR__) . '/lib/bootstrap.php';

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

function respond(mixed $data, int $status = 200): never
{
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
    exit;
}

try {
    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
    if ($method === 'GET') {
        $brand = isset($_GET['brand']) ? strtolower((string)$_GET['brand']) : null;
        $publicOnly = !is_admin();
        $items = profiles($brand, !$publicOnly);
        respond(['data' => array_map(static fn(array $p): array => $p + ['url' => profile_url($p)], $items)]);
    }

    require_admin();
    $input = json_decode((string)file_get_contents('php://input'), true);
    if (!is_array($input)) $input = $_POST;
    verify_csrf($_SERVER['HTTP_X_CSRF_TOKEN'] ?? ($input['_csrf'] ?? null));
    $db = read_database();
    $items = $db['profiles'] ?? [];

    if ($method === 'POST') {
        $profile = validate_profile_input($input);
        foreach ($items as $existing) {
            if ($existing['brand'] === $profile['brand'] && $existing['slug'] === $profile['slug']) throw new InvalidArgumentException('Cette URL existe déjà.');
        }
        $now = date(DATE_ATOM);
        $profile += ['id' => bin2hex(random_bytes(8)), 'createdAt' => $now, 'updatedAt' => $now];
        $items[] = $profile;
        $db['profiles'] = $items; write_database($db);
        respond(['data' => $profile + ['url' => profile_url($profile)]], 201);
    }

    $id = (string)($input['id'] ?? $_GET['id'] ?? '');
    $index = array_search($id, array_column($items, 'id'), true);
    if ($index === false) respond(['error' => 'Profil introuvable.'], 404);

    if ($method === 'PUT' || $method === 'PATCH') {
        $profile = validate_profile_input($input);
        foreach ($items as $i => $existing) {
            if ($i !== $index && $existing['brand'] === $profile['brand'] && $existing['slug'] === $profile['slug']) throw new InvalidArgumentException('Cette URL existe déjà.');
        }
        $profile['id'] = $items[$index]['id'];
        $profile['createdAt'] = $items[$index]['createdAt'];
        $profile['updatedAt'] = date(DATE_ATOM);
        $items[$index] = $profile; $db['profiles'] = $items; write_database($db);
        respond(['data' => $profile + ['url' => profile_url($profile)]]);
    }

    if ($method === 'DELETE') {
        array_splice($items, (int)$index, 1); $db['profiles'] = $items; write_database($db);
        respond(['success' => true]);
    }

    respond(['error' => 'Méthode non autorisée.'], 405);
} catch (InvalidArgumentException $e) {
    respond(['error' => $e->getMessage()], 422);
} catch (Throwable $e) {
    respond(['error' => $e->getMessage()], $e->getMessage() === 'Authentification requise.' ? 401 : 500);
}
