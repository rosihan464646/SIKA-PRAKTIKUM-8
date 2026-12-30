<?php
/* CRUD bersama. Field: nama => [label, pola regex | 'email' | array pilihan] */
abstract class MasterCtrl {
    protected string $route, $title;
    public function __construct(protected Model $model) {}
    abstract protected function fields(): array;
    protected function extra(): array { return []; }
    public function index(): void {
        view('list', ['title' => $this->title, 'route' => $this->route, 'rows' => $this->model->all(),
            'pk' => array_key_first($this->fields()), 'admin' => Auth::is('admin')]);
    }
    public function form(): void {
        $fields = $this->fields(); $pk = array_key_first($fields);
        $id = input($_GET, 'id'); $old = $id !== '' ? $this->model->find($id) : null;
        if ($id !== '' && !$old) fail(404, 'Data tidak ditemukan.');
        $data = $old ?? array_fill_keys(array_keys($fields), ''); $errors = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Csrf::verify();
            foreach ($fields as $k => [$label, $rule]) {
                $v = ($old && $k === $pk) ? (string) $old[$k] : input($_POST, $k);
                $ok = is_array($rule) ? array_key_exists($v, $rule)
                    : ($rule === 'email' ? filter_var($v, FILTER_VALIDATE_EMAIL) !== false : preg_match($rule, $v) === 1);
                if (!$ok) $errors[] = "$label tidak valid.";
                $data[$k] = $v;
            }
            if (!$errors) {
                try {
                    $row = $this->extra() + array_intersect_key($data, $fields);
                    $old ? $this->model->update($id, $row) : $this->model->create($row);
                    redirect($this->route);
                } catch (PDOException $ex) {
                    error_log($ex->getMessage());
                    $errors[] = $ex->getCode() === '23000' ? 'Data duplikat atau relasi tidak valid.' : 'Data gagal disimpan.';
                }
            }
        }
        view('form', ['title' => $this->title, 'route' => $this->route, 'fields' => $fields,
            'data' => $data, 'errors' => $errors, 'edit' => (bool) $old, 'pk' => $pk]);
    }
    public function delete(): void {
        requirePost();
        try { $this->model->delete(input($_POST, 'id')); }
        catch (PDOException $ex) { error_log($ex->getMessage()); fail(409, 'Data masih dipakai dan tidak bisa dihapus.'); }
        redirect($this->route);
    }
}
