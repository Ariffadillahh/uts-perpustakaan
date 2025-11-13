<?php
require_once __DIR__ . '/../models/PeminjamanBuku.php';

class PeminjamanBukuController
{
    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $peminjamanModel = new PeminjamanBuku();

            if ($peminjamanModel->pinjamBuku($_POST)) {
                header("Location: " . BASEURL . "/dashboard/peminjaman-buku");
                exit;
            } else {
                echo "Gagal memproses peminjaman. Pastikan stok buku tersedia.";
            }
        }
    }

    public function prosesPengembalian()
    {
        $peminjamanModel = new PeminjamanBuku();
        $id = $_POST['id_peminjaman'];

        if ($peminjamanModel->kembalikanBuku($id)) {
            header("Location: " . BASEURL . "/dashboard/peminjaman-buku");
            exit;
        } else {
            echo "Gagal memproses pengembalian buku.";
        }
    }
}
