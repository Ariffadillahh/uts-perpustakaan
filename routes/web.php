<?php
session_start();
require_once __DIR__ . '/../app/helpers/auth.php';
require_once __DIR__ . '/../app/controllers/HomePageController.php';
require_once __DIR__ . '/../app/controllers/SigninController.php';
require_once __DIR__ . '/../app/controllers/AdminController.php';
require_once __DIR__ . '/../app/controllers/BukuController.php';
require_once __DIR__ . '/../app/controllers/AnggotaController.php';
require_once __DIR__ . '/../app/controllers/PeminjamanBukuController.php';

$route = $_GET['route'] ?? '';

if (strlen($route) > 1) {
    $route = rtrim($route, '/');
}

switch (true) {
    case $route === '':
        guestOnly();
        $controller = new HomepageController();
        $controller->index();
        break;

    case $route ===  'migrate':
        require_once __DIR__ . '/../migration/create_table.php';
        break;

    case $route === 'sign-in':
        guestOnly();
        $controller = new SigninController();
        $controller->index();
        break;

    case $route === 'sign-in/action':
        guestOnly();
        $controller = new SigninController();
        $controller->signIn();
        break;

    case $route === 'logout':
        requireLogin();
        $controller = new SigninController();
        $controller->logout();
        break;

    case $route === 'dashboard':
        requireLogin();
        $controller = new AdminController();
        $controller->index();
        break;

    case $route === 'dashboard/peminjaman-buku':
        requireLogin();
        $controller = new AdminController();
        $controller->peminjamanBuku();
        break;

    case $route === 'dashboard/peminjaman-buku/action':
        requireLogin();
        $controller = new PeminjamanBukuController();
        $controller->store();
        break;

    case $route === 'dashboard/edit-peminjaman':
        requireLogin();
        $controller = new PeminjamanBukuController();
        $controller->prosesPengembalian();
        break;

    case $route === 'dashboard/anggota':
        requireLogin();
        $controller = new AdminController();
        $controller->user();
        break;

    case $route === 'dashboard/tambah-anggota':
        requireLogin();
        $controller = new AnggotaController();
        $controller->store();
        break;

    case $route === 'dashboard/edit-anggota':
        requireLogin();
        $controller = new AnggotaController();
        $controller->update();
        break;

    case $route === 'dashboard/hapus-anggota':
        requireLogin();
        $controller = new AnggotaController();
        $controller->hapus();
        break;

    case $route === 'dashboard/buku':
        requireLogin();
        $controller = new AdminController();
        $controller->buku();
        break;

    case $route === 'dashboard/tambah-buku':
        requireLogin();
        $controller = new BukuController();
        $controller->storeBuku();
        break;

    case $route === 'dashboard/edit-buku':
        requireLogin();
        $controller = new BukuController();
        $controller->updateBuku();
        break;

    case $route === 'dashboard/hapus-buku':
        requireLogin();
        $controller = new BukuController();
        $controller->hapusBuku();
        break;

    default:
        http_response_code(404);
        $controller = new Error404();
        $controller->index();
        break;
}
