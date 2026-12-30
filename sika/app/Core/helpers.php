<?php
function e($v): string { return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8'); }
function input(array $src, string $k): string { return is_string($src[$k] ?? null) ? trim($src[$k]) : ''; }
function redirect(string $r): never { header("Location: index.php?r=$r"); exit; }
function fail(int $code, string $msg): never { http_response_code($code); exit("$code - $msg"); }
function requirePost(): void {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') fail(405, 'Method tidak diizinkan.');
    Csrf::verify();
}
function view(string $name, array $data = []): void {
    extract($data);
    require __DIR__ . '/../View/header.php';
    require __DIR__ . "/../View/$name.php";
    echo '</main><script src="assets/app.js"></script></body></html>';
}
