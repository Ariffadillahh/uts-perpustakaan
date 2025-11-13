<?php
require_once __DIR__ . '/../models/Anggota.php';

class AnggotaController
{
    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            require_once __DIR__ . '/../models/Anggota.php';
            $anggotaModel = new Anggota();

            if ($anggotaModel->tambahAnggota($_POST) > 0) {
                header("Location: " . BASEURL . "/dashboard/anggota");
                exit;
            } else {
                echo "Gagal menambahkan data anggota.";
            }
        }
    }

    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            require_once __DIR__ . '/../models/Anggota.php';
            $anggotaModel = new Anggota();

            if ($anggotaModel->updateAnggota($_POST) > 0) {
                header("Location: " . BASEURL . "/dashboard/anggota");
                exit;
            } else {
                header("Location: " . BASEURL . "/dashboard/anggota");
                exit;
            }
        }
    }

    public function hapus()
    {
        $anggotaModel = new Anggota();
        $id = $_POST['id_anggota'];
        
        if ($anggotaModel->hapusAnggota($id) > 0) {
            header("Location: " . BASEURL . "/dashboard/anggota");
            exit;
        } else {
            echo "Gagal menghapus data anggota.";
        }
    }
}
