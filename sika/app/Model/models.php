<?php
class Mhs extends Model {
    protected string $table = 'mahasiswa', $pk = 'nim', $list =
        'SELECT m.nim, m.nama, m.email, m.angkatan, p.nama_prodi FROM mahasiswa m JOIN prodi p USING (id_prodi) ORDER BY m.nim';
    public function profil(string $nim): ?array {
        return $this->run('SELECT m.nim, m.nama, m.email, m.angkatan, p.nama_prodi FROM mahasiswa m JOIN prodi p USING (id_prodi) WHERE m.nim = ?', [$nim])->fetch() ?: null;
    }
}
class Dosen extends Model { protected string $table = 'dosen', $pk = 'nidn', $list = 'SELECT nidn, nama, email FROM dosen ORDER BY nidn'; }
class Mk extends Model { protected string $table = 'mata_kuliah', $pk = 'kode_mk', $list = 'SELECT * FROM mata_kuliah ORDER BY kode_mk'; }
class Krs extends Model {
    private const SQL = 'SELECT k.id_krs, k.nim, m.nama, mk.nama_mk, mk.sks, k.tahun_akademik, k.semester_ambil
        FROM krs k JOIN mahasiswa m USING (nim) JOIN mata_kuliah mk USING (kode_mk)';
    protected string $table = 'krs', $pk = 'id_krs', $list = self::SQL . ' ORDER BY k.nim';
    public function byNim(string $nim): array { return $this->run(self::SQL . ' WHERE k.nim = ?', [$nim])->fetchAll(); }
}
class User extends Model {
    protected string $table = 'users', $pk = 'id_user', $list = 'SELECT username, role FROM users';
    public function byUsername(string $u): ?array { return $this->run('SELECT * FROM users WHERE username = ?', [$u])->fetch() ?: null; }
}
