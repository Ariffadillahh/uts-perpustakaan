<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Dashboard Admin</title>
</head>

<body class="bg-gray-100 ">
    <div class="max-w-6xl mx-auto bg-white p-6 rounded-xl shadow-md">
        <h1 class="text-2xl font-bold mb-6 text-blue-900">📚 Dashboard Denda Peminjaman Buku</h1>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
            <div class="bg-blue-100 text-blue-900 p-4 rounded-lg shadow-md border-l-4 border-blue-500">
                <h2 class="text-lg font-semibold">Total User</h2>
                <p class="text-2xl font-bold"><?= count($users) ?></p>
            </div>

            <div class="bg-green-100 text-green-900 p-4 rounded-lg shadow-md border-l-4 border-green-500">
                <h2 class="text-lg font-semibold">Total Buku Dipinjam</h2>
                <p class="text-2xl font-bold"><?= count($semuaPeminjaman) ?></p>
            </div>

            <div class="bg-red-100 text-red-900 p-4 rounded-lg shadow-md border-l-4 border-red-500">
                <h2 class="text-lg font-semibold">Total Denda</h2>
                <p class="text-2xl font-bold">Rp <?= number_format($totalDenda, 0, ',', '.') ?></p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
            <div class="bg-indigo-100 text-indigo-900 p-4 rounded-lg shadow-md border-l-4 border-indigo-500">
                <h2 class="text-lg font-semibold">Total Buku</h2>
                <p class="text-2xl font-bold"><?= count($books) ?></p>
            </div>

            <div class="bg-yellow-100 text-yellow-900 p-4 rounded-lg shadow-md border-l-4 border-yellow-500">
                <h2 class="text-lg font-semibold">Total Sedang Dipinjam</h2>
                <p class="text-2xl font-bold"><?= $totalDipinjam ?></p>
            </div>

            <div class="bg-gray-50 p-4 rounded-lg shadow-inner border border-gray-200 flex items-center justify-center text-gray-400 italic">
                Tidak ada data tambahan
            </div>
        </div>


        <div class="relative overflow-x-auto mt-4">
            <table class="w-full text-sm text-left border border-gray-200 rounded-lg overflow-hidden">
                <thead class="text-xs text-white uppercase bg-blue-900">
                    <tr>
                        <th scope="col" class="px-6 py-3">Nama Peminjam</th>
                        <th scope="col" class="px-6 py-3">Judul Buku</th>
                        <th scope="col" class="px-6 py-3">Tanggal Pinjam</th>
                        <th scope="col" class="px-6 py-3">Tanggal Kembali</th>
                        <th scope="col" class="px-6 py-3">Status Peminjaman</th>
                        <th scope="col" class="px-6 py-3">Denda</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($peminjaman)) : ?>
                        <tr class="bg-white border-b">
                            <td colspan="6" class="px-6 py-4 text-center text-gray-500">
                                Belum ada data peminjam.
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
                                <td class="px-6 py-4"><?= htmlspecialchars($item['tanggal_kembali']) ?></td>
                                <td class="px-6 py-4 text-red-600 font-medium">
                                    Terlambat <?= $item['terlambat'] ?> hari
                                </td>
                                <td class="px-6 py-4 font-semibold text-red-700">
                                    Rp <?= number_format($item['denda'], 0, ',', '.') ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>

</html>