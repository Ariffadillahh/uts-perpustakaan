<div id="modal-anggota" class="hidden fixed inset-0 z-[9999] justify-center items-center w-full h-full bg-black/50 p-5 md:p-0">
    <div class="relative p-4 w-full max-w-2xl max-h-full">
        <div class="relative bg-white rounded-lg shadow-sm">
            <div class="flex items-center justify-between p-4 border-b border-gray-200 rounded-t">
                <h3 class="text-xl font-semibold text-gray-900">
                    Tambah Anggota
                </h3>
                <button type="button" id="close-modal-anggota"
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

                <form action="<?php echo BASEURL ?>/dashboard/tambah-anggota" method="post" enctype="multipart/form-data">
                    <div>
                        <div>
                            <label for="nama" class="block mb-2 text-sm font-medium text-gray-900">Nama</label>
                            <input type="text" id="nama" name="nama"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                                placeholder="Masukkan Nama" required>
                        </div>
                        <div class="my-3">
                            <label for="alamat" class="block mb-2 text-sm font-medium text-gray-900">Alamat</label>
                            <input type="text" id="alamat" name="alamat"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                                placeholder="Masukkan alamat" required>
                        </div>
                        <div>
                            <label for="no_telp" class="block mb-2 text-sm font-medium text-gray-900">No Telp</label>
                            <input type="text" id="no_telp" name="no_telp"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                                placeholder="Masukkan No Telp" required>
                        </div>
                    </div>

                    <button type="submit" class="text-white mt-3 bg-blue-900 hover:bg-blue-950 duration-200 p-3 rounded-xl w-full">Tambah Buku</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    const btnOpen = document.getElementById("btnOpenModalAngggota")
    const btnClose = document.getElementById("close-modal-anggota")
    const modal = document.getElementById("modal-anggota")

    btnOpen.addEventListener('click', () => {
        modal.classList.remove("hidden")
        modal.classList.add("flex")
    })

    btnClose.addEventListener('click', () => {
        modal.classList.add("hidden")
        modal.classList.remove("flex")
    })
</script>