<?php
require_once __DIR__ . "/BaseModel.php";

class PeminjamanBuku extends BaseModel
{
    public function getAllPeminjaman($keyword = '', $limit = 5, $offset = 0)
    {
        $conn = self::getConnection();

        if (!empty($keyword)) {
            $sql = "SELECT 
                    p.id_peminjaman, 
                    p.tanggal_pinjam, 
                    p.tanggal_kembali, 
                    p.status,
                    b.judul AS judul_buku, 
                    a.nama AS nama_anggota
                FROM peminjaman p
                JOIN buku b ON p.id_buku = b.id_buku
                JOIN anggota a ON p.id_anggota = a.id_anggota
                WHERE b.judul LIKE ? OR a.nama LIKE ? OR p.status LIKE ?
                ORDER BY p.status ASC, p.tanggal_pinjam DESC
                LIMIT ? OFFSET ?";

            $stmt = mysqli_prepare($conn, $sql);
            $search = "%" . $keyword . "%";
            mysqli_stmt_bind_param($stmt, 'sssii', $search, $search, $search, $limit, $offset);
        } else {
            $sql = "SELECT 
                    p.id_peminjaman, 
                    p.tanggal_pinjam, 
                    p.tanggal_kembali, 
                    p.status,
                    b.judul AS judul_buku, 
                    a.nama AS nama_anggota
                FROM peminjaman p
                JOIN buku b ON p.id_buku = b.id_buku
                JOIN anggota a ON p.id_anggota = a.id_anggota
                ORDER BY p.status ASC, p.tanggal_pinjam DESC
                LIMIT ? OFFSET ?";

            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, 'ii', $limit, $offset);
        }

        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        $peminjamanList = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $peminjamanList[] = $row;
        }

        mysqli_stmt_close($stmt);
        return $peminjamanList;
    }

    public function countPeminjaman($keyword = '')
    {
        $conn = self::getConnection();

        if (!empty($keyword)) {
            $sql = "SELECT COUNT(*) as total
                FROM peminjaman p
                JOIN buku b ON p.id_buku = b.id_buku
                JOIN anggota a ON p.id_anggota = a.id_anggota
                WHERE b.judul LIKE ? OR a.nama LIKE ? OR p.status LIKE ?";
            $stmt = mysqli_prepare($conn, $sql);
            $search = "%" . $keyword . "%";
            mysqli_stmt_bind_param($stmt, 'sss', $search, $search, $search);
        } else {
            $sql = "SELECT COUNT(*) as total FROM peminjaman";
            $stmt = mysqli_prepare($conn, $sql);
        }

        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_assoc($result);

        mysqli_stmt_close($stmt);
        return $row['total'];
    }


    public function pinjamBuku($data)
    {
        $conn = self::getConnection();
        $id_buku = $data['id_buku'];
        $id_anggota = $data['id _anggota'];
        $tanggal_pinjam = date('Y-m-d');

        mysqli_begin_transaction($conn);

        try {
            $sql1 = "INSERT INTO peminjaman (id_buku, id_anggota, tanggal_pinjam, tanggal_kembali) VALUES (?, ?, ?, ?)";
            $stmt1 = mysqli_prepare($conn, $sql1);
            mysqli_stmt_bind_param($stmt1, 'iiss', $id_buku, $id_anggota, $tanggal_pinjam, $tanggal_jatuh_tempo);
            mysqli_stmt_execute($stmt1);

            $sql2 = "UPDATE buku SET stok = stok - 1 WHERE id_buku = ?";
            $stmt2 = mysqli_prepare($conn, $sql2);
            mysqli_stmt_bind_param($stmt2, 'i', $id_buku);
            mysqli_stmt_execute($stmt2);

            mysqli_commit($conn);
            return true;
        } catch (mysqli_sql_exception $exception) {
            mysqli_rollback($conn);
            return false;
        }
    }

    public function kembalikanBuku($id_peminjaman)
    {
        $conn = self::getConnection();
        $tanggal_sekarang = date('Y-m-d');

        mysqli_begin_transaction($conn);

        try {
            $sql_get_id = "SELECT id_buku FROM peminjaman WHERE id_peminjaman = ?";
            $stmt_get_id = mysqli_prepare($conn, $sql_get_id);
            mysqli_stmt_bind_param($stmt_get_id, 'i', $id_peminjaman);
            mysqli_stmt_execute($stmt_get_id);
            $result = mysqli_stmt_get_result($stmt_get_id);
            $peminjaman_data = mysqli_fetch_assoc($result);

            if (!$peminjaman_data) {
                mysqli_rollback($conn);
                return false;
            }
            $id_buku = $peminjaman_data['id_buku'];

            $sql1 = "UPDATE peminjaman SET status = 'Dikembalikan', tanggal_kembali = ? WHERE id_peminjaman = ?";
            $stmt1 = mysqli_prepare($conn, $sql1);
            mysqli_stmt_bind_param($stmt1, 'si', $tanggal_sekarang, $id_peminjaman);
            mysqli_stmt_execute($stmt1);

            $sql2 = "UPDATE buku SET stok = stok + 1 WHERE id_buku = ?";
            $stmt2 = mysqli_prepare($conn, $sql2);
            mysqli_stmt_bind_param($stmt2, 'i', $id_buku);
            mysqli_stmt_execute($stmt2);

            mysqli_commit($conn);
            return true;
        } catch (mysqli_sql_exception $exception) {
            mysqli_rollback($conn);
            return false;
        }
    }
}
