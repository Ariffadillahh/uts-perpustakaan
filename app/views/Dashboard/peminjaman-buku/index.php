<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <title>Dashboard - Peminjaman Buku</title>
</head>

<body>
    <h1 class="text-2xl font-semibold mb-5">Peminjaman Buku</h1>
    <form method="post" class="" action="<?php echo BASEURL ?>/dashboard/peminjaman-buku/action">
        <div class="grid md:grid-cols-2 gap-6">
            <div>
                <label for="user" class="block mb-2 text-sm font-medium text-gray-900">Nama Peminjam</label>
                <select id="user" name="id_anggota" class="js-example-basic-single w-full">
                    <option disabled selected>-- Pilih Peminjam ---</option>
                    <?php foreach ($users as $anggota) { ?>
                        <option value="<?= $anggota['id_anggota'] ?>"><?= $anggota['nama'] ?></option>
                    <?php } ?>
                </select>
            </div>

            <div>
                <label for="buku" class="block mb-2 text-sm font-medium text-gray-900">Buku yang Dipinjam</label>
                <select id="buku" name="id_buku" class="js-example-basic-single w-full">
                    <option disabled selected>-- Pilih Buku ---</option>
                    <?php foreach ($books as $buku) { ?>
                        <?php if ($buku['stok'] > 0) { ?>
                            <option value="<?= $buku['id_buku'] ?>">
                                <?= $buku['judul'] ?> (Stok: <?= $buku['stok'] ?>)
                            </option>
                        <?php } ?>
                    <?php } ?>
                </select>
            </div>
        </div>


        <div class="flex justify-end w-full my-5">
            <button type="submit" class="text-white bg-gradient-to-r from-blue-500 via-blue-600 to-blue-700 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center me-2 mb-2">Simpan</button>
        </div>
    </form>

    <div>
        <div class="flex justify-between">
            <h1 class="text-xl font-semibold">Daftar Peminjaman Buku</h1>
            <form method="GET" action="<?= BASEURL ?>/" class="relative mt-4 md:mt-0 md:ml-6 w-full md:w-64">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                    <svg class="w-5 h-5 text-gray-400" viewBox="0 0 24 24" fill="none">
                        <path d="M21 21L15 15M17 10C17 13.866 13.866 17 10 17
                        C6.13401 17 3 13.866 3 10
                        C3 6.13401 6.13401 3 10 3
                        C13.866 3 17 6.13401 17 10Z"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" />
                    </svg>
                </span>

                <input
                    type="text"
                    name="search"
                    value="<?= htmlspecialchars($_GET['search'] ?? '') ?>"
                    class="w-full py-2 pl-10 pr-4 text-gray-700 bg-white border border-gray-300 rounded-lg focus:border-blue-400 focus:ring focus:ring-blue-300 focus:ring-opacity-40 transition"
                    placeholder="Cari peminjam...">
            </form>
        </div>
        <div class="relative overflow-x-auto my-5">
            <table class="w-full text-sm text-left rtl:text-right">
                <thead class="text-xs text-white uppercase bg-blue-900">
                    <tr>
                        <th scope="col" class="px-6 py-3">Nama Peminjam</th>
                        <th scope="col" class="px-6 py-3">Judul Buku</th>
                        <th scope="col" class="px-6 py-3">Tanggal Pinjam</th>
                        <th scope="col" class="px-6 py-3">Tanggal Kembali</th>
                        <th scope="col" class="px-6 py-3">Status Peminjaman</th>
                        <th scope="col" class="px-6 py-3">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($peminjaman)) : ?>
                        <tr class="bg-white border-b">
                            <td colspan="6" class="px-6 py-4 text-center text-gray-500">
                                Belum ada peminjam.
                            </td>
                        </tr>
                    <?php else : ?>
                        <?php foreach ($peminjaman as $item): ?>
                            <tr class="bg-white border-b hover:bg-gray-50">
                                <td class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">
                                    <?= htmlspecialchars($item['nama_anggota']) ?>
                                </td>
                                <td class="px-6 py-4"><?= htmlspecialchars($item['judul_buku']) ?></td>
                                <td class="px-6 py-4"><?= htmlspecialchars($item['tanggal_pinjam']) ?></td>
                                <td class="px-6 py-4">
                                    <?php if (empty($item['tanggal_kembali'])) : ?>
                                        <p class="text-center">-</p>
                                    <?php else: ?>
                                        <p><?= htmlspecialchars($item['tanggal_kembali']) ?></p>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4">
                                    <?php if ($item['status'] === 'Dipinjam'): ?>
                                        <span class="bg-yellow-100 text-yellow-800 text-xs font-medium px-2.5 py-0.5 rounded-full uppercase">
                                            Dipinjam
                                        </span>
                                    <?php else: ?>
                                        <span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded-full uppercase">
                                            Dikembalikan
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4">
                                    <?php
                                    if ($item['status'] === 'Dipinjam') {
                                    ?>
                                        <form action="<?= BASEURL ?>/dashboard/edit-peminjaman" method="POST"
                                            onsubmit="return confirm('Apakah Anda yakin buku ini sudah dikembalikan?');">
                                            <input type="hidden" name="id_peminjaman" value="<?= htmlspecialchars($item['id_peminjaman']) ?>">
                                            <button type="submit"
                                                class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-white bg-green-600 rounded-lg shadow-sm hover:bg-green-700 hover:shadow-md focus:ring-2 focus:ring-green-400 focus:outline-none transition-all duration-200">
                                                <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                                    fill="none" viewBox="0 0 24 24">
                                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M12 20h9M16.5 3.5a2.1 2.1 0 013 3L7 19l-4 1 1-4 12.5-12.5z" />
                                                </svg>
                                                Sudah Mengembalikan
                                            </button>
                                        </form>

                                    <?php
                                    } elseif ($item['status'] === 'Dikembalikan') {
                                        $tanggal_pinjam = new DateTime($item['tanggal_pinjam']);
                                        $tanggal_kembali = new DateTime($item['tanggal_kembali']);
                                        $selisih_hari = $tanggal_pinjam->diff($tanggal_kembali)->days;
                                        $maxHari = 6;
                                        $selisih_final = $selisih_hari - $maxHari;

                                        if ($selisih_hari > $maxHari) {
                                            $denda = ($selisih_hari - $maxHari) * 1000;
                                            echo "<span class='inline-block px-3 py-1 text-sm font-medium text-red-600 bg-red-100 rounded-full'>
                                                Terlambat {$selisih_final} hari — Denda: Rp " . number_format($denda, 0, ',', '.') . "
                                            </span>";
                                        } else {
                                            echo "<span class='inline-block px-3 py-1 text-sm font-medium text-green-700 bg-green-100 rounded-full'>
                                                Dikembalikan Tepat Waktu
                                            </span>";
                                        }
                                    }
                                    ?>
                                </td>

                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
            <div class="flex justify-center mt-10">
                <ul class="inline-flex -space-x-px text-sm">
                    <?php if ($page > 1): ?>
                        <a href="?page=<?= $page - 1 ?>&search=<?= urlencode($searchKeyword) ?>" class="flex items-center justify-center px-3 h-8 ms-0 leading-tight text-gray-500 bg-white border border-e-0 border-gray-300 rounded-s-lg hover:bg-gray-100">Previous</a>
                    <?php endif; ?>
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <a href="?page=<?= $i ?>&search=<?= urlencode($searchKeyword) ?>"
                            class="flex items-center justify-center px-3 h-8 leading-tight text-gray-500 bg-white border border-gray-300 hover:bg-gray-100 hover:text-gray-700" style="<?= $i == $page ? 'font-weight:bold; color: blue;' : '' ?>">
                            <?= $i ?>
                        </a>
                    <?php endfor; ?>
                    <?php if ($page < $totalPages): ?>
                        <a href="?page=<?= $page + 1 ?>&search=<?= urlencode($searchKeyword) ?>" class="flex items-center justify-center px-3 h-8 leading-tight text-gray-500 bg-white border border-gray-300 rounded-e-lg hover:bg-gray-100 hover:text-gray-700 ">Previous</a>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </div>


    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#user').select2({
                placeholder: "Cari Anggota...",
                allowClear: true
            });
        });
        $(document).ready(function() {
            $('#buku').select2({
                placeholder: "Cari Buku...",
                allowClear: true
            });
        });
    </script>

</body>

</html>