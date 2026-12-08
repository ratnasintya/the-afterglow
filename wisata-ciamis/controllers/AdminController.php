<?php
class AdminController extends Controller {
    public function login(): void {
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            checkCsrf();
            if ((new User)->login($_POST['username'] ?? '', $_POST['password'] ?? '')) {
                session_regenerate_id(true);
                $_SESSION['admin'] = true;
                $this->redirect('index.php?page=admin');
            }
            $error = 'Username atau password salah.';
        }
        $this->view('admin/login', compact('error'));
    }
    public function logout(): void { session_destroy(); $this->redirect('index.php'); }

    public function index(): void {
        $this->requireLogin();
        $daftar = (new Wisata)->all();
        $this->view('admin/index', compact('daftar'));
    }
    public function form(): void {
        $this->requireLogin();
        $id = (int)($_GET['id'] ?? 0);
        $w = $id ? (new Wisata)->find($id) : null;
        $this->view('admin/form', compact('w'));
    }
    public function save(): void {
        $this->requireLogin();
        checkCsrf();
        $d = [];
        foreach (['nama','kategori','kecamatan','deskripsi','tiket','jam_buka','maps_url','gambar'] as $f) $d[$f] = trim($_POST[$f] ?? '');
        if (!in_array($d['kategori'], KATEGORI)) $d['kategori'] = 'Lainnya';
        if ($d['nama'] === '' || $d['deskripsi'] === '') $this->redirect('index.php?page=admin');
        $m = new Wisata;
        $id = (int)($_POST['id'] ?? 0);
        $id ? $m->update($id, $d) : $m->create($d);
        $this->redirect('index.php?page=admin');
    }
    public function delete(): void {
        $this->requireLogin();
        checkCsrf();
        (new Wisata)->delete((int)($_POST['id'] ?? 0));
        $this->redirect('index.php?page=admin');
    }
}
