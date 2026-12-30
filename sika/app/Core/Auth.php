<?php
class Auth {
    public static function user(): ?array { return $_SESSION['user'] ?? null; }
    public static function is(string ...$roles): bool { return in_array(self::user()['role'] ?? '', $roles, true); }
    public static function login(array $u): void {
        session_regenerate_id(true);
        $_SESSION = ['user' => array_intersect_key($u, array_flip(['id_user','username','role','nim','nidn']))];
    }
    public static function logout(): void {
        $_SESSION = [];
        session_regenerate_id(true);
    }
    public static function requireRole(string ...$roles): void {
        if (!self::user()) redirect('login');
        if (!self::is(...$roles)) fail(403, 'Anda tidak memiliki izin untuk fitur ini.');
    }
}
