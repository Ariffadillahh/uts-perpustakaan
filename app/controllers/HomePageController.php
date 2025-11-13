<?php

require_once __DIR__ . '/../models/Buku.php';

class HomepageController
{
    public function index()
    {
        $bukuModel = new Buku();

        $keyword = isset($_GET['search']) ? trim($_GET['search']) : '';
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $limit = 5;
        $offset = ($page - 1) * $limit;

        $availableBooks = $bukuModel->searchBooks($keyword, $limit, $offset);
        $totalBooks = $bukuModel->countBooks($keyword);

        $totalPages = ceil($totalBooks / $limit);
        $searchKeyword = $keyword;

        require_once __DIR__ . '/../views/Homepage/index.php';
    }

    public function con()
    {
        require_once __DIR__ . '/../../config/database.php';
    }
}

class Error404
{
    public function index()
    {
        require_once __DIR__ . '/../views/404/index.php';
    }
}
