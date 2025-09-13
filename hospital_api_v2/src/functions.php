<?php
require_once __DIR__ . '/config.php';

function json_response($data, $status=200) {
    header_remove();
    header('Content-Type: application/json; charset=utf-8');
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function get_json_input() {
    $raw = file_get_contents('php://input');
    $data = json_decode($raw, true);
    return $data ?? [];
}

function generate_token() {
    return bin2hex(random_bytes(32));
}

function find_user_by_token($pdo, $token) {
    if (!$token) return null;
    $stmt = $pdo->prepare('SELECT id,email,concat(prenom, " ", nom) as full_name,role FROM users WHERE api_token = ?');
    $stmt->execute([$token]);
    return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
}

function auth_middleware($pdo) {
    $hdr = $_SERVER['HTTP_AUTHORIZATION'] ?? '';
    if (stripos($hdr, 'Bearer ') === 0) {
        $token = substr($hdr, 7);
        $user = find_user_by_token($pdo, $token);
        if ($user) return $user;
    }
    json_response(['error'=>'Unauthorized'],401);
}

function require_role($user, $roles=[]) {
    if (!in_array($user['role'], (array)$roles)) {
        json_response(['error'=>'Forbidden - insufficient role'],403);
    }
}

function parse_uri() {
    $uri = $_SERVER['REQUEST_URI'];
    $uri = strtok($uri, '?');
    return rtrim($uri, '/');
}
