<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($page_title) ? $page_title . ' - ' . APP_NAME : APP_NAME ?></title>
    <link rel="stylesheet" href="<?= APP_URL ?>style.css">
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🏓</text></svg>">
</head>
<body>

<!-- Navbar -->
<nav class="navbar">
    <div class="navbar-brand">
        <span class="brand-icon">🏓</span>
        <span class="brand-text">PadelBook</span>
    </div>
    <button class="nav-toggle" id="navToggle">☰</button>
    <ul class="nav-menu" id="navMenu">
        <li><a href="<?= APP_URL ?>index.php" class="<?= basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : '' ?>">🏠 Dashboard</a></li>
        <li class="dropdown">
            <a href="#" class="dropdown-toggle">🏟️ Lapangan ▾</a>
            <ul class="dropdown-menu">
                <li><a href="<?= APP_URL ?>lapangan_list.php">📋 Daftar Lapangan</a></li>
                <li><a href="<?= APP_URL ?>lapangan_add.php">➕ Tambah Lapangan</a></li>
            </ul>
        </li>
        <li class="dropdown">
            <a href="#" class="dropdown-toggle">📅 Booking ▾</a>
            <ul class="dropdown-menu">
                <li><a href="<?= APP_URL ?>list.php">📋 Daftar Booking</a></li>
                <li><a href="<?= APP_URL ?>add.php">➕ Buat Booking</a></li>
            </ul>
        </li>
        <li class="dropdown">
            <a href="#" class="dropdown-toggle">👥 Pelanggan ▾</a>
            <ul class="dropdown-menu">
                <li><a href="<?= APP_URL ?>pelanggan_list.php">📋 Daftar Pelanggan</a></li>
                <li><a href="<?= APP_URL ?>pelanggan_add.php">➕ Tambah Pelanggan</a></li>
            </ul>
        </li>
    </ul>
</nav>

<!-- Main Content -->
<main class="main-content">
    <div class="container">
        <?php flashMessage(); ?>
