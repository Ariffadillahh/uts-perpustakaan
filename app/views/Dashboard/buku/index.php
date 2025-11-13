<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Buku</title>
</head>

<body>
    <div>
        <div class="flex justify-between">
            <button id="btnOpenModal"
                class="flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white 
           font-semibold px-5 py-2.5 rounded-xl shadow-md transition-all duration-200
           hover:scale-105 active:scale-95">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                </svg>
                Tambah Buku
            </button>
            <form method="GET" action="<?= BASEURL ?>/dashboard/buku" class="relative mt-4 md:mt-0 md:ml-6 w-full md:w-64">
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
                    placeholder="Cari buku...">
            </form>
        </div>

        <div class="relative overflow-x-auto my-5">
            <table class="w-full text-sm text-left rtl:text-right">
                <thead class="text-xs text-white uppercase bg-blue-900">
                    <tr>
                        <th scope="col" class="px-6 py-3">Judul</th>
                        <th scope="col" class="px-6 py-3">Penulis</th>
                        <th scope="col" class="px-6 py-3">Penerbit</th>
                        <th scope="col" class="px-6 py-3">Cover</th>
                        <th scope="col" class="px-6 py-3">Stock</th>
                        <th scope="col" class="px-6 py-3">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($books)) : ?>
                        <tr class="bg-white border-b">
                            <td colspan="6" class="px-6 py-6 text-center text-gray-500 italic">
                                Belum ada buku yang terdaftar di perpustakaan 📚
                            </td>
                        </tr>
                    <?php else : ?>
                        <?php foreach ($books as $buku) : ?>
                            <tr class="bg-white border-b hover:bg-gray-50 transition duration-150">
                                <td class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">
                                    <?= htmlspecialchars($buku['judul']) ?>
                                </td>
                                <td class="px-6 py-4"><?= htmlspecialchars($buku['penulis']) ?></td>
                                <td class="px-6 py-4"><?= htmlspecialchars($buku['penerbit']) ?></td>
                                <td class="px-6 py-4">
                                    <img src="<?= BASEURL ?>/storage/buku/<?= htmlspecialchars($buku['cover']) ?>"
                                        alt="<?= htmlspecialchars($buku['judul']) ?>"
                                        class="w-20 h-28 object-cover rounded-md border">
                                </td>
                                <td class="px-6 py-4"><?= htmlspecialchars($buku['stok']) ?></td>
                                <td class="px-6 py-4 flex gap-3 justify-center items-center">
                                    <button class="btn-edit-modal"
                                        data-id="<?= htmlspecialchars($buku['id_buku']) ?>"
                                        data-judul="<?= htmlspecialchars($buku['judul']) ?>"
                                        data-penulis="<?= htmlspecialchars($buku['penulis']) ?>"
                                        data-penerbit="<?= htmlspecialchars($buku['penerbit']) ?>"
                                        data-tahun="<?= htmlspecialchars($buku['tahun_terbit']) ?>"
                                        data-kategori="<?= htmlspecialchars($buku['kategori']) ?>"
                                        data-stok="<?= htmlspecialchars($buku['stok']) ?>"
                                        data-cover="<?= htmlspecialchars($buku['cover']) ?>"
                                        title="Edit Buku">
                                        <svg class="w-5 h-5 text-blue-500 hover:text-blue-700" xmlns="http://www.w3.org/2000/svg"
                                            fill="none" viewBox="0 0 24 24">
                                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                                stroke-width="2"
                                                d="M12 20h9M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4 12.5-12.5z" />
                                        </svg>
                                    </button>

                                    <form action="<?php echo BASEURL ?>/dashboard/hapus-buku" method="POST"
                                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus buku ini?');">
                                        <input type="hidden" name="id_buku"
                                            value="<?= htmlspecialchars($buku['id_buku']) ?>">
                                        <button type="submit" class="cursor-pointer" title="Hapus Buku">
                                            <svg class="w-5 h-5 text-red-500 hover:text-red-700" xmlns="http://www.w3.org/2000/svg"
                                                fill="none" viewBox="0 0 24 24">
                                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                                    stroke-width="2"
                                                    d="M5 7h14m-9 3v8m4-8v8M10 3h4a1 1 0 0 1 1 1v3H9V4a1 1 0 0 1 1-1ZM6 7h12v13a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V7Z" />
                                            </svg>
                                        </button>
                                    </form>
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

    <?php require_once 'app/views/components/ModalTambahbuku.php'; ?>
    <?php require_once 'app/views/components/ModalEditBuku.php'; ?>

</body>

</html>