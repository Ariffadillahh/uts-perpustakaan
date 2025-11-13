<?php
require_once __DIR__ . "/BaseModel.php";

class Anggota extends BaseModel
{
    public function getAllAnggota($keyword = '', $limit = 10, $offset = 0)
    {
        $conn = self::getConnection();

        if (!empty($keyword)) {
            $sql = "SELECT * FROM anggota
                WHERE (nama LIKE ? OR no_telp LIKE ? OR alamat LIKE ?)
                ORDER BY id_anggota DESC
                LIMIT ? OFFSET ?";
            $stmt = mysqli_prepare($conn, $sql);
            $search = "%" . $keyword . "%";
            mysqli_stmt_bind_param($stmt, 'sssii', $search, $search, $search, $limit, $offset);
        } else {
            $sql = "SELECT * FROM anggota
                ORDER BY id_anggota DESC
                LIMIT ? OFFSET ?";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, 'ii', $limit, $offset);
        }

        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        $anggotaList = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $anggotaList[] = $row;
        }

        return $anggotaList;
    }


    public function countAnggota($keyword = '')
    {
        $conn = self::getConnection();

        if (!empty($keyword)) {
            $sql = "SELECT COUNT(*) AS total 
            FROM anggota 
            WHERE (nama LIKE ? OR no_telp LIKE ? OR alamat LIKE ?)";
            $stmt = mysqli_prepare($conn, $sql);
            $search = "%" . $keyword . "%";
            mysqli_stmt_bind_param($stmt, 'sss', $search, $search, $search);
        } else {
            $sql = "SELECT COUNT(*) AS total FROM anggota";
            $stmt = mysqli_prepare($conn, $sql);
        }


        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_assoc($result);

        return $row['total'];
    }

    public function getAnggotaById($id)
    {
        $conn = self::getConnection();
        $sql = "SELECT * FROM anggota WHERE id_anggota = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, 'i', $id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        return mysqli_fetch_assoc($result);
    }

    public function tambahAnggota($data)
    {
        $conn = self::getConnection();

        $nama = $data['nama'];
        $alamat = $data['alamat'];
        $no_telp = $data['no_telp'];

        $sql = "INSERT INTO anggota (nama, alamat, no_telp) VALUES (?, ?, ?)";
        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param($stmt, 'sss', $nama, $alamat, $no_telp);
        mysqli_stmt_execute($stmt);

        return mysqli_stmt_affected_rows($stmt);
    }

    public function updateAnggota($data)
    {
        $conn = self::getConnection();
        $sql = "UPDATE anggota SET 
                    nama = ?,
                    alamat = ?,
                    no_telp = ?
                WHERE id_anggota = ?";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            'sssi',
            $data['nama'],
            $data['alamat'],
            $data['no_telp'],
            $data['id_anggota']
        );
        mysqli_stmt_execute($stmt);
        return mysqli_stmt_affected_rows($stmt);
    }

    public function hapusAnggota($id)
    {
        $conn = self::getConnection();
        $sql = "DELETE FROM anggota WHERE id_anggota = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, 'i', $id);
        mysqli_stmt_execute($stmt);
        return mysqli_stmt_affected_rows($stmt);
    }
}
