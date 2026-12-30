<?php
class Csrf {
    public static function token(): string { return $_SESSION['csrf'] ??= bin2hex(random_bytes(32)); }
    public static function field(): string { return '<input type="hidden" name="csrf_token" value="' . self::token() . '">'; }
    public static function verify(): void {
        if (empty($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], input($_POST, 'csrf_token')))
            fail(403, 'CSRF token tidak valid.');
    }
}
