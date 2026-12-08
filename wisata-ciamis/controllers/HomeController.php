<?php
class HomeController extends Controller {
    public function index(): void {
        $q = trim($_GET['q'] ?? '');
        $kat = $_GET['kategori'] ?? '';
        $daftar = (new Wisata)->all($q, in_array($kat, KATEGORI) ? $kat : '');
        $this->view('home', compact('daftar', 'q', 'kat'));
    }
}
