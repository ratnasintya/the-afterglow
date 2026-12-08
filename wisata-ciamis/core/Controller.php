<?php
class Controller {
    protected function view(string $name, array $data = []): void {
        extract($data);
        require "views/layout/header.php";
        require "views/$name.php";
        require "views/layout/footer.php";
    }
    protected function redirect(string $url): void { header("Location: $url"); exit; }
    protected function requireLogin(): void {
        if (empty($_SESSION['admin'])) $this->redirect('index.php?page=admin&action=login');
    }
}
function e($s): string { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function csrf(): string { return $_SESSION['csrf'] ??= bin2hex(random_bytes(16)); }
function checkCsrf(): void {
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) { http_response_code(419); exit('Sesi tidak valid, muat ulang halaman.'); }
}
