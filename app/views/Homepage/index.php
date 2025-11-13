<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="<?php echo BASEURL; ?>/src/css/output.css" rel="stylesheet">
    <title>Perpustakaan </title>
</head>

<body>
    <nav class="relative bg-gradient-to-r from-blue-800 to-blue-900 shadow-md">
        <div class="container mx-auto flex flex-wrap items-center justify-between px-6 py-4">
            <a href="<?= BASEURL ?>/" class="text-2xl font-bold text-white hover:text-gray-100 transition">
                Perpus<span class="text-yellow-300">Gue</span>
            </a>

            <button id="menu-toggle" type="button"
                class="text-white hover:text-gray-200 focus:outline-none focus:text-gray-300 md:hidden"
                aria-label="toggle menu">
                <svg id="menu-open-icon" xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 8h16M4 16h16" />
                </svg>
                <svg id="menu-close-icon" xmlns="http://www.w3.org/2000/svg" class="w-7 h-7 hidden" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>

            <div id="mobile-menu"
                class="absolute left-0 right-0 top-full z-20 w-full bg-white/95 backdrop-blur-md shadow-md opacity-0 -translate-y-5 scale-95 transition-all duration-300 ease-in-out md:relative md:top-0 md:w-auto md:opacity-100 md:translate-y-0 md:scale-100 md:bg-transparent md:shadow-none md:flex md:items-center p-5 md:p-0">

                <div class="flex flex-col md:flex-row md:space-x-6 mt-4 md:mt-0 text-center text-balck md:text-white">
                    <a href="<?= BASEURL ?>/" class=" px-3 py-2 rounded-md transition">Home</a>
                    <a href="<?= BASEURL ?>/sign-in" class=" px-3 py-2 rounded-md transition">Sign In</a>
                </div>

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
                        placeholder="Cari buku...">
                </form>
            </div>
        </div>
    </nav>

    <section class="container mx-auto px-6 py-10">
        <h1 class="text-2xl font-bold mb-6 text-gray-800">Buku yang Tersedia</h1>

        <?php if (empty($availableBooks)) : ?>
            <p class="text-gray-500 text-center">Tidak ada buku yang tersedia saat ini.</p>
        <?php else : ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-6">
                <?php foreach ($availableBooks as $book): ?>
                    <div class="p-4 bg-white shadow rounded-lg">
                        <img src="<?= BASEURL ?>/storage/buku/<?= $book['cover'] ?>" alt="<?= $book['judul'] ?>" class="w-full h-[350px] object-fit rounded">
                        <h3 class="text-lg font-semibold mt-2"><?= $book['judul'] ?></h3>
                        <p class="text-sm text-gray-600">Penulis: <?= $book['penulis'] ?></p>
                        <p class="text-sm text-green-600 font-semibold">Stok: <?= $book['stok'] ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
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
    </section>


    <footer class="mt-10 bg-gradient-to-r from-blue-800 to-blue-900 text-white py-4 text-center border-t">
        <p class="text-sm">
            &copy; <?= date('Y'); ?> Perpustakaan Digital — Dibuat oleh Arif Fadillah Wicaksono
        </p>
    </footer>


    <script>
        const menuToggle = document.getElementById('menu-toggle');
        const mobileMenu = document.getElementById('mobile-menu');
        const openIcon = document.getElementById('menu-open-icon');
        const closeIcon = document.getElementById('menu-close-icon');

        menuToggle.addEventListener('click', () => {
            mobileMenu.classList.toggle('opacity-0');
            mobileMenu.classList.toggle('-translate-y-5');
            mobileMenu.classList.toggle('scale-95');
            openIcon.classList.toggle('hidden');
            closeIcon.classList.toggle('hidden');
        });
    </script>

</body>

</html>