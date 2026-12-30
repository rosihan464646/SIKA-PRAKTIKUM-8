<?php
const NAMA = '/^.{3,100}$/u';
class MhsCtrl extends MasterCtrl {
    protected string $route = 'mhs', $title = 'Mahasiswa';
    protected function fields(): array {
        return ['nim' => ['NIM', '/^[A-Za-z0-9]{8,20}$/'], 'nama' => ['Nama', NAMA], 'email' => ['Email', 'email'],
            'angkatan' => ['Angkatan', '/^20\d\d$/'],
            'id_prodi' => ['Program studi', $this->model->options('SELECT id_prodi, nama_prodi FROM prodi')]];
    }
    public function me(): void { view('me', ['m' => $this->model->profil((string) Auth::user()['nim'])]); }
}
class DosenCtrl extends MasterCtrl {
    protected string $route = 'dosen', $title = 'Dosen';
    protected function fields(): array { return ['nidn' => ['NIDN', '/^\d{8,20}$/'], 'nama' => ['Nama', NAMA], 'email' => ['Email', 'email']]; }
}
class MkCtrl extends MasterCtrl {
    protected string $route = 'mk', $title = 'Mata Kuliah';
    protected function fields(): array {
        return ['kode_mk' => ['Kode MK', '/^[A-Z0-9]{3,15}$/'], 'nama_mk' => ['Nama mata kuliah', NAMA],
            'sks' => ['SKS', '/^[1-6]$/'], 'semester' => ['Semester', '/^[1-8]$/']];
    }
}
class KrsCtrl extends MasterCtrl {
    protected string $route = 'krs', $title = 'KRS';
    private ?string $ownNim = null;
    protected function extra(): array { return $this->ownNim === null ? [] : ['nim' => $this->ownNim]; }
    protected function fields(): array {
        $f = ['nim' => ['Mahasiswa', $this->model->options("SELECT nim, CONCAT(nim,' - ',nama) FROM mahasiswa")],
            'kode_mk' => ['Mata kuliah', $this->model->options('SELECT kode_mk, nama_mk FROM mata_kuliah')],
            'tahun_akademik' => ['Tahun akademik (2026/2027)', '/^20\d\d\/20\d\d$/'],
            'semester_ambil' => ['Semester ambil', ['Ganjil' => 'Ganjil', 'Genap' => 'Genap']]];
        if ($this->ownNim !== null) unset($f['nim']);
        return $f;
    }
    /* Mahasiswa mengisi KRS sendiri: NIM diambil dari session, bukan dari request. */
    public function mineForm(): void {
        $this->ownNim = (string) Auth::user()['nim'];
        if ($this->ownNim === '') fail(403, 'Akun belum terhubung ke data mahasiswa.');
        $this->route = 'my-krs'; $this->title = 'KRS Saya';
        $this->form();
    }
    public function index(): void {
        view('list', ['title' => 'KRS', 'route' => 'krs', 'rows' => $this->model->all(), 'pk' => 'id_krs',
            'admin' => Auth::is('admin'), 'noEdit' => true]);
    }
    public function form(): void { if (input($_GET, 'id') !== '') fail(404, 'KRS tidak dapat diubah.'); parent::form(); }
    public function mine(): void {
        view('list', ['title' => 'KRS Saya', 'route' => 'my-krs', 'rows' => $this->model->byNim((string) Auth::user()['nim']),
            'pk' => 'id_krs', 'admin' => false, 'tambah' => true]);
    }
}
