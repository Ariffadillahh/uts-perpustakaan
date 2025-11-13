<?php

require_once __DIR__ . '/../models/Buku.php';
require_once __DIR__ . '/../models/Anggota.php';
require_once __DIR__ . '/../models/PeminjamanBuku.php';

class AdminController
{

    public function index()
    {
        $bukuModel = new Buku();
        $books = $bukuModel->getAllBook();

        $anggotaModel = new Anggota();
        $users = $anggotaModel->getAllAnggota();

        $peminjamanModel = new PeminjamanBuku();
        $semuaPeminjaman = $peminjamanModel->getAllPeminjaman();

        $totalDipinjam = count(array_filter($semuaPeminjaman, function ($item) {
            return isset($item['status']) && $item['status'] === 'Dipinjam';
        }));


        $peminjaman = [];
        $maxHari = 6;
        foreach ($semuaPeminjaman as $item) {
            if ($item['status'] === 'Dikembalikan') {
                $tanggal_pinjam = new DateTime($item['tanggal_pinjam']);
                $tanggal_kembali = new DateTime($item['tanggal_kembali']);
                $selisih_hari = $tanggal_pinjam->diff($tanggal_kembali)->days;

                if ($selisih_hari > $maxHari) {
                    $item['terlambat'] = $selisih_hari - $maxHari;
                    $item['denda'] = ($selisih_hari - $maxHari) * 1000;
                    $peminjaman[] = $item;
                }
            }
        }

        $totalDenda = array_sum(array_column($peminjaman, 'denda'));


        $contentView =  __DIR__ . '/../views/Dashboard/index.php';
        require_once __DIR__ . '/../views/Dashboard/layout.php';
    }

    public function peminjamanBuku()
    {
        $bukuModel = new Buku();
        $books = $bukuModel->getAllBook();

        $anggotaModel = new Anggota();
        $users = $anggotaModel->getAllAnggota();

        $peminjamanModel = new PeminjamanBuku();

        $keyword = isset($_GET['search']) ? trim($_GET['search']) : '';
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $limit = 5;
        $offset = ($page - 1) * $limit;

        $peminjaman = $peminjamanModel->getAllPeminjaman($keyword, $limit, $offset);
        $totalData = $peminjamanModel->countPeminjaman($keyword);
        $totalPages = ceil($totalData / $limit);

        $searchKeyword = $keyword;

        $contentView = __DIR__ . '/../views/Dashboard/peminjaman-buku/index.php';
        require_once __DIR__ . '/../views/Dashboard/layout.php';
    }


    public function buku()
    {
        $bukuModel = new Buku();

        $keyword = isset($_GET['search']) ? trim($_GET['search']) : '';
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $limit = 5;
        $offset = ($page - 1) * $limit;

        $books = $bukuModel->searchBooks($keyword, $limit, $offset);
        $totalBooks = $bukuModel->countBooks($keyword);
        $totalPages = ceil($totalBooks / $limit);

        $searchKeyword = $keyword;

        $contentView = __DIR__ . '/../views/Dashboard/buku/index.php';
        require_once __DIR__ . '/../views/Dashboard/layout.php';
    }

    public function user()
    {
        $anggotaModel = new Anggota();

        $keyword = isset($_GET['search']) ? trim($_GET['search']) : '';

        $perPage = 5;
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $page = $page > 0 ? $page : 1;
        $offset = ($page - 1) * $perPage;

        $users = $anggotaModel->getAllAnggota($keyword, $perPage, $offset);

        $totalUsers = $anggotaModel->countAnggota($keyword);
        $totalPages = ceil($totalUsers / $perPage);

        $searchKeyword = $keyword;

        $contentView = __DIR__ . '/../views/Dashboard/Anggota/index.php';
        require_once __DIR__ . '/../views/Dashboard/layout.php';
    }
}
