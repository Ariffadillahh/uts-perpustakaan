<div id="modal-tambah-buku" class="hidden fixed inset-0 z-[9999] justify-center items-center w-full h-full bg-black/50 p-5 md:p-0">
    <div class="relative p-4 w-full max-w-2xl max-h-full">
        <div class="relative bg-white rounded-lg shadow-sm">
            <div class="flex items-center justify-between p-4 border-b border-gray-200 rounded-t">
                <h3 class="text-xl font-semibold text-gray-900">
                    Tambah Buku
                </h3>
                <button type="button" id="close-modal"
                    class="text-gray-400 rounded-lg text-sm w-8 h-8 flex justify-center items-center cursor-pointer">
                    <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                        viewBox="0 0 14 14">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                    </svg>
                    <span class="sr-only">Close modal</span>
                </button>
            </div>

            <div class="p-4">
                <p id="modal-error-message"
                    class="bg-red-600 p-2 text-white text-center rounded-lg hidden mb-4"></p>

                <form action="<?php echo BASEURL?>/dashboard/tambah-buku" method="post" enctype="multipart/form-data">
                    <div>
                        <div>
                            <label for="judul" class="block mb-2 text-sm font-medium text-gray-900">Judul</label>
                            <input type="text" id="judul" name="judul"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                                placeholder="Masukkan judul buku" required>
                        </div>

                        <div class="grid md:grid-cols-3 gap-3 my-3">
                            <div>
                                <label for="penulis" class="block mb-2 text-sm font-medium text-gray-900">Penulis</label>
                                <input type="text" id="penulis" name="penulis"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                                    placeholder="Nama penulis" required>
                            </div>

                            <div>
                                <label for="penerbit" class="block mb-2 text-sm font-medium text-gray-900">Penerbit</label>
                                <input type="text" id="penerbit" name="penerbit"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                                    placeholder="Nama penerbit" required>
                            </div>

                            <div>
                                <label for="tahun_terbit" class="block mb-2 text-sm font-medium text-gray-900">Tahun Terbit</label>
                                <input type="number" id="tahun_terbit" name="tahun_terbit"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                                    placeholder="2024" required>
                            </div>
                        </div>

                        <div class="grid md:grid-cols-3 gap-3 my-3">
                            <div>
                                <label for="kategori" class="block mb-2 text-sm font-medium text-gray-900">Kategori</label>
                                <input type="text" id="kategori" name="kategori"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                                    placeholder="Misal: Novel, Edukasi, dll" required>
                            </div>

                            <div>
                                <label for="cover" class="block mb-2 text-sm font-medium text-gray-900">Cover (File)</label>
                                <input type="file" id="cover" name="cover"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                                    accept="image/*">
                            </div>

                            <div>
                                <label for="stok" class="block mb-2 text-sm font-medium text-gray-900">Stok</label>
                                <input type="number" id="stok" name="stok"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                                    placeholder="Jumlah stok" required>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="text-white bg-blue-900 hover:bg-blue-950 duration-200 p-3 rounded-xl w-full">Tambah Buku</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    const btnOpen = document.getElementById("btnOpenModal")
    const btnClose = document.getElementById("close-modal")
    const modal = document.getElementById("modal-tambah-buku")

    btnOpen.addEventListener('click', () => {
        modal.classList.remove("hidden")
        modal.classList.add("flex")
    })

    btnClose.addEventListener('click', () => {
        modal.classList.add("hidden")
        modal.classList.remove("flex")
    })
</script>