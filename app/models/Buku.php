<?php
require_once __DIR__ . "/BaseModel.php";


class Buku extends BaseModel
{
    public function getBookById($id)
    {
        $conn = self::getConnection();
        $sql = "SELECT * FROM buku WHERE id_buku = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, 'i', $id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        return mysqli_fetch_assoc($result);
    }

    public function getAllBook()
    {
        $conn = self::getConnection();
        $query = "SELECT * FROM buku ORDER BY id_buku DESC";
        $result = mysqli_query($conn, $query);

        $books = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $books[] = $row;
        }
        return $books;
    }

    public function tambahBuku($data)
    {
        $conn = self::getConnection();

        $judul = $data['judul'];
        $penulis = $data['penulis'];
        $penerbit = $data['penerbit'];
        $tahun_terbit = $data['tahun_terbit'];
        $kategori = $data['kategori'];
        $cover = $data['cover'];
        $stok = $data['stok'];

        $sql = "INSERT INTO buku (judul, penulis, penerbit, tahun_terbit, kategori, cover, stok)
                VALUES (?, ?, ?, ?, ?, ?, ?)";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param($stmt, 'ssssssi', $judul, $penulis, $penerbit, $tahun_terbit, $kategori, $cover, $stok);

        mysqli_stmt_execute($stmt);

        return mysqli_stmt_affected_rows($stmt);
    }

    public function updateBuku($data)
    {
        $conn = self::getConnection();
        $sql = "UPDATE buku SET 
                    judul = ?,
                    penulis = ?,
                    penerbit = ?,
                    tahun_terbit = ?,
                    kategori = ?,
                    cover = ?,
                    stok = ?
                WHERE id_buku = ?";

        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param(
            $stmt,
            'ssssssii',
            $data['judul'],
            $data['penulis'],
            $data['penerbit'],
            $data['tahun_terbit'],
            $data['kategori'],
            $data['cover'],
            $data['stok'],
            $data['id_buku']
        );
        mysqli_stmt_execute($stmt);
        return mysqli_stmt_affected_rows($stmt);
    }

    public function hapusBuku($id)
    {
        $conn = self::getConnection();
        $sql = "DELETE FROM buku WHERE id_buku = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, 'i', $id);
        mysqli_stmt_execute($stmt);
        return mysqli_stmt_affected_rows($stmt);
    }

    public function getAvailableBooks()
    {
        $conn = self::getConnection();
        $query = "SELECT * FROM buku WHERE stok > 0 ORDER BY id_buku DESC";
        $result = mysqli_query($conn, $query);

        $books = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $books[] = $row;
        }
        return $books;
    }

    public function searchBooks($keyword = '', $limit = 5, $offset = 0)
    {
        $conn = self::getConnection();

        if (!empty($keyword)) {
            $sql = "SELECT * FROM buku 
                    WHERE stok > 0 
                    AND (judul LIKE ? OR penulis LIKE ? OR penerbit LIKE ?)
                    ORDER BY id_buku DESC
                    LIMIT ? OFFSET ?";
            $stmt = mysqli_prepare($conn, $sql);
            $search = "%" . $keyword . "%";
            mysqli_stmt_bind_param($stmt, 'sssii', $search, $search, $search, $limit, $offset);
        } else {
            $sql = "SELECT * FROM buku 
                    WHERE stok > 0
                    ORDER BY id_buku DESC
                    LIMIT ? OFFSET ?";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, 'ii', $limit, $offset);
        }

        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        $books = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $books[] = $row;
        }

        mysqli_stmt_close($stmt);

        return $books;
    }

    public function countBooks($keyword = '')
    {
        $conn = self::getConnection();

        if (!empty($keyword)) {
            $sql = "SELECT COUNT(*) as total FROM buku 
                    WHERE stok > 0 
                    AND (judul LIKE ? OR penulis LIKE ? OR penerbit LIKE ?)";
            $stmt = mysqli_prepare($conn, $sql);
            $search = "%" . $keyword . "%";
            mysqli_stmt_bind_param($stmt, 'sss', $search, $search, $search);
        } else {
            $sql = "SELECT COUNT(*) as total FROM buku WHERE stok > 0";
            $stmt = mysqli_prepare($conn, $sql);
        }

        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_assoc($result);

        mysqli_stmt_close($stmt);

        return $row['total'];
    }
}
