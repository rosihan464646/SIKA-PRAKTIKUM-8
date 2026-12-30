<?php
class AuthCtrl {
    public function __construct(private User $users) {}
    public function login(): void {
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Csrf::verify();
            if (($_SESSION['lock'] ?? 0) > time()) $error = 'Terlalu banyak percobaan. Coba lagi setelah 60 detik.';
            else {
                $u = $this->users->byUsername(input($_POST, 'username'));
                $pw = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
                if ($u && $u['is_active'] && password_verify($pw, $u['password_hash'])) { Auth::login($u); redirect('dashboard'); }
                $_SESSION['gagal'] = ($_SESSION['gagal'] ?? 0) + 1;
                if ($_SESSION['gagal'] >= 5) { $_SESSION['lock'] = time() + 60; $_SESSION['gagal'] = 0; }
                $error = 'Username atau password salah.';
            }
        }
        view('login', compact('error'));
    }
    public function logout(): void { requirePost(); Auth::logout(); redirect('login'); }
}
