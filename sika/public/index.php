<?php
ini_set('display_errors', '0');
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax', 'secure' => !empty($_SERVER['HTTPS'])]);
session_start();
$app = __DIR__ . '/../app';
foreach (['Core/Database', 'Core/helpers', 'Core/Csrf', 'Core/Auth', 'Model/Model', 'Model/models',
          'Ctrl/AuthCtrl', 'Ctrl/MasterCtrl', 'Ctrl/ctrls'] as $f) require "$app/$f.php";
set_exception_handler(function (Throwable $t) { error_log((string) $t); fail(500, 'Terjadi kesalahan sistem.'); });
$db = Database::connect(require __DIR__ . '/../config/config.php');

$auth = new AuthCtrl(new User($db));
$mhs = new MhsCtrl(new Mhs($db)); $krs = new KrsCtrl(new Krs($db));
$all = ['admin', 'dosen', 'mahasiswa']; $staff = ['admin', 'dosen']; $adm = ['admin'];
$routes = [ // route => [role, handler]; role kosong = publik
    'login' => [[], [$auth, 'login']], 'logout' => [$all, [$auth, 'logout']],
    'dashboard' => [$all, function () use ($db) {
        $n = [];
        foreach (['mahasiswa' => 'Mahasiswa', 'dosen' => 'Dosen', 'mata_kuliah' => 'Mata Kuliah', 'krs' => 'KRS'] as $t => $l)
            $n[$l] = (int) $db->query("SELECT COUNT(*) FROM $t")->fetchColumn();
        view('dashboard', compact('n'));
    }],
    'me' => [['mahasiswa'], [$mhs, 'me']], 'my-krs' => [['mahasiswa'], [$krs, 'mine']],
    'my-krs-form' => [['mahasiswa'], [$krs, 'mineForm']],
];
foreach (['mhs' => $mhs, 'dosen' => new DosenCtrl(new Dosen($db)), 'mk' => new MkCtrl(new Mk($db)), 'krs' => $krs] as $r => $c) {
    $routes[$r] = [$r === 'mk' ? $all : $staff, [$c, 'index']];
    $routes["$r-form"] = [$adm, [$c, 'form']];
    $routes["$r-delete"] = [$adm, [$c, 'delete']];
}
$r = is_string($_GET['r'] ?? null) ? $_GET['r'] : 'dashboard';
if (!isset($routes[$r])) fail(404, 'Route tidak ditemukan.');
[$roles, $handler] = $routes[$r];
if ($roles) Auth::requireRole(...$roles);
$handler();
