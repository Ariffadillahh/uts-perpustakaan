<?php
require_once __DIR__ . '/../models/Buku.php';

class BukuController
{

    public function storeBuku()
    {
        $data = $_POST;

        $cover_name = 'default.jpg';
        if (isset($_FILES['cover']) && $_FILES['cover']['error'] === UPLOAD_ERR_OK) {
            $file = $_FILES['cover'];
            $upload_dir = __DIR__ . '/../../storage/buku/';

            $cover_name = uniqid() . '-' . basename($file['name']);
            $target_file = $upload_dir . $cover_name;

            if (!move_uploaded_file($file['tmp_name'], $target_file)) {
                echo "Gagal mengupload gambar.";
                return;
            }
        }
        $data['cover'] = $cover_name;

        $bukuModel = new Buku();

        if ($bukuModel->tambahBuku($data) > 0) {
            header("Location: " . BASEURL . "/dashboard/buku");
            exit;
        } else {
            echo "Gagal menambahkan data buku.";
        }
    }

    public function updateBuku()
    {
        $data = $_POST;
        $bukuModel = new Buku();

        if (isset($_FILES['cover']) && $_FILES['cover']['error'] === UPLOAD_ERR_OK) {
            $old_cover_path = __DIR__ . '/../../storage/buku/'   . $data['old_cover'];
            if (file_exists($old_cover_path) && $data['old_cover'] !== 'default.jpg') {
                unlink($old_cover_path);
            }

            $file = $_FILES['cover'];
            $upload_dir = __DIR__ . '/../../storage/buku/';
            $new_cover_name = uniqid() . '-' . basename($file['name']);
            move_uploaded_file($file['tmp_name'], $upload_dir . $new_cover_name);
            $data['cover'] = $new_cover_name;
        } else {
            $data['cover'] = $data['old_cover'];
        }

        if ($bukuModel->updateBuku($data) > 0) {
            header("Location: " . BASEURL . "/dashboard/buku");
            exit;
        } else {
            echo "Gagal mengupdate data.";
        }
    }

    public function hapusBuku()
    {
        $bukuModel = new Buku();
        $id = $_POST['id_buku'];
        $buku = $bukuModel->getBookById($id);

        if ($bukuModel->hapusBuku($id) > 0) {
            $cover_path = __DIR__ . '/../../storage/buku/'   . $buku['cover'];
            if (file_exists($cover_path) && $buku['cover'] !== 'default.jpg') {
                unlink($cover_path);
            }
            header("Location: " . BASEURL . "/dashboard/buku");
            exit;
        } else {
            echo "Gagal menghapus data.";
        }
    }
}
