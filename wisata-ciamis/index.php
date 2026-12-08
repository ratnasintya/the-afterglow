<?php
// Front controller: index.php?page=<controller>&action=<method>
require 'config/config.php';
foreach (['core/Database','core/Controller','models/Wisata','models/User','controllers/HomeController','controllers/WisataController','controllers/AdminController'] as $f) require "$f.php";

$routes = ['home' => 'HomeController', 'wisata' => 'WisataController', 'admin' => 'AdminController'];
$page = $_GET['page'] ?? 'home';
$action = $_GET['action'] ?? ($page === 'wisata' ? 'detail' : 'index');

try {
    if (!isset($routes[$page])) { http_response_code(404); exit('Halaman tidak ditemukan.'); }
    $c = new $routes[$page];
    if (!in_array($action, get_class_methods($c)) || str_starts_with($action, '__')) { http_response_code(404); exit('Halaman tidak ditemukan.'); }
    $c->$action();
} catch (PDOException $ex) {
    http_response_code(500);
    exit('Database belum siap. Import database.sql lalu cek config/config.php.');
}