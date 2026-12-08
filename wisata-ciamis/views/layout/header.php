<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Wisata Alam Ciamis</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,800&family=Figtree:wght@400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="nav">
  <a class="brand" href="index.php">Alam Ciamis</a>
  <nav>
    <a href="index.php#jelajah">Jelajahi</a>
    <?php if (!empty($_SESSION['admin'])): ?>
      <a href="index.php?page=admin">Kelola data</a>
      <a href="index.php?page=admin&action=logout">Keluar</a>
    <?php else: ?>
      <a href="index.php?page=admin&action=login">Admin</a>
    <?php endif; ?>
  </nav>
</header>
<main>
