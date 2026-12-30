<?php
/* Induk semua model. Nama tabel/kolom berasal dari kode, bukan dari pengguna. */
abstract class Model {
    protected string $table, $pk, $list;
    public function __construct(protected PDO $db) {}
    protected function run(string $sql, array $p = []): PDOStatement {
        $s = $this->db->prepare($sql); $s->execute($p); return $s;
    }
    public function all(): array { return $this->run($this->list)->fetchAll(); }
    public function find(string $id): ?array {
        return $this->run("SELECT * FROM {$this->table} WHERE {$this->pk} = ?", [$id])->fetch() ?: null;
    }
    public function create(array $d): void {
        $cols = implode(',', array_keys($d)); $q = implode(',', array_fill(0, count($d), '?'));
        $this->run("INSERT INTO {$this->table} ($cols) VALUES ($q)", array_values($d));
    }
    public function update(string $id, array $d): void {
        unset($d[$this->pk]);
        $set = implode(',', array_map(fn($c) => "$c = ?", array_keys($d)));
        $this->run("UPDATE {$this->table} SET $set WHERE {$this->pk} = ?", [...array_values($d), $id]);
    }
    public function delete(string $id): void { $this->run("DELETE FROM {$this->table} WHERE {$this->pk} = ?", [$id]); }
    public function options(string $sql): array { return $this->run($sql)->fetchAll(PDO::FETCH_KEY_PAIR); }
}
