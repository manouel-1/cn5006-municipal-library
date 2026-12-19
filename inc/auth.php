<?php
declare(strict_types=1);
require_once __DIR__ . '/security.php';
require_once __DIR__ . '/db.php';

function role_info_for_code(string $code): ?array
{
    return match (trim($code)) {
        MEMBER_REG_CODE => ['id' => 1, 'name' => 'member'],
        LIBRARIAN_REG_CODE => ['id' => 2, 'name' => 'librarian'],
        default => null,
    };
}

function find_user_by_email(string $email): ?array
{
    $st = db()->prepare(
        'SELECT u.id, u.username, u.email, u.password_hash, u.role_id, r.name AS role_name
         FROM users u JOIN roles r ON r.id = u.role_id WHERE u.email = ?'
    );
    $st->execute([$email]);
    $row = $st->fetch();
    return $row ?: null;
}

function login_user(array $user): void
{
    session_regenerate_id(true);
    $_SESSION['user_id'] = (int) $user['id'];
    $_SESSION['username'] = (string) $user['username'];
    $_SESSION['role_id'] = (int) $user['role_id'];
    $_SESSION['role_name'] = (string) ($user['role_name'] ?? '');
    $_SESSION['last_activity'] = time();
}

function current_user(): ?array
{
    if (!isset($_SESSION['user_id'], $_SESSION['username'], $_SESSION['role_id'])) {
        return null;
    }
    return [
        'user_id' => (int) $_SESSION['user_id'],
        'username' => (string) $_SESSION['username'],
        'role_id' => (int) $_SESSION['role_id'],
        'role_name' => (string) ($_SESSION['role_name'] ?? ''),
    ];
}

function require_login(): array
{
    $user = current_user();
    if ($user === null) {
        flash('Απαιτείται σύνδεση για πρόσβαση.');
        redirect('login.php');
    }
    return $user;
}

function forbidden_action(): never
{
    http_response_code(403);
    $title = 'Forbidden Action';
    require __DIR__ . '/header.php';
    echo '<section class="card"><h1>Forbidden Action</h1><p>Δεν έχετε δικαίωμα πρόσβασης σε αυτή τη σελίδα.</p></section>';
    require __DIR__ . '/footer.php';
    exit;
}

function require_role_id(int $expectedRoleId): array
{
    $user = require_login();
    if ($user['role_id'] !== $expectedRoleId) {
        forbidden_action();
    }
    return $user;
}
