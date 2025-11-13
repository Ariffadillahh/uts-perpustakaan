<div id="modal-edit-buku" class="hidden fixed inset-0 z-[9999] justify-center items-center w-full h-full bg-black/50 p-5">
    <div class="relative p-4 w-full max-w-2xl">
        <div class="relative bg-white rounded-lg shadow-sm">
            <div class="flex items-center justify-between p-4 border-b rounded-t">
                <h3 class="text-xl font-semibold text-gray-900">Edit Data Buku</h3>
                <button type="button" id="close-modal-edit" class="text-gray-400 rounded-lg text-sm w-8 h-8 flex justify-center items-center">
                    <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                    </svg>
                    <span class="sr-only">Close modal</span>
                </button>
            </div>
            <div class="p-4 md:p-5">
                <form id="form-edit-buku" action="<?php echo BASEURL ?>/dashboard/edit-buku" method="post" enctype="multipart/form-data">
                    <input type="hidden" id="edit_id_buku" name="id_buku">

                    <div class="mb-4">
                        <label for="edit_judul" class="block mb-2 text-sm font-medium text-gray-900">Judul</label>
                        <input type="text" id="edit_judul" name="judul" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" required>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                        <div>
                            <label for="edit_penulis" class="block mb-2 text-sm font-medium">Penulis</label>
                            <input type="text" id="edit_penulis" name="penulis" class="bg-gray-50 border border-gray-300 ... w-full p-2.5" required>
                        </div>
                        <div>
                            <label for="edit_penerbit" class="block mb-2 text-sm font-medium">Penerbit</label>
                            <input type="text" id="edit_penerbit" name="penerbit" class="bg-gray-50 border border-gray-300 ... w-full p-2.5" required>
                        </div>
                        <div>
                            <label for="edit_tahun_terbit" class="block mb-2 text-sm font-medium">Tahun Terbit</label>
                            <input type="number" id="edit_tahun_terbit" name="tahun_terbit" class="bg-gray-50 border border-gray-300 ... w-full p-2.5" required>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                        <div>
                            <label for="edit_kategori" class="block mb-2 text-sm font-medium">Kategori</label>
                            <input type="text" id="edit_kategori" name="kategori" class="bg-gray-50 border border-gray-300 ... w-full p-2.5" required>
                        </div>
                        <div>
                            <input type="hidden" id="old_cover" name="old_cover">
                            <label for="edit_cover" class="block mb-2 text-sm font-medium">Ganti Cover (Opsional)</label>
                            <input type="file" id="edit_cover" name="cover" class="bg-gray-50 border border-gray-300 ... w-full p-2.5" accept="image/*">
                        </div>
                        <div>
                            <label for="edit_stok" class="block mb-2 text-sm font-medium">Stok</label>
                            <input type="number" id="edit_stok" name="stok" class="bg-gray-50 border border-gray-300 ... w-full p-2.5" required>
                        </div>
                    </div>

                    <button type="submit" class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center w-full">
                        Update Data Buku
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const modalEdit = document.getElementById('modal-edit-buku');
        const btnCloseEdit = document.getElementById('close-modal-edit');
        const btnEdit = document.querySelectorAll('.btn-edit-modal'); 
        const formEdit = document.getElementById('form-edit-buku');
        const inputEditId = document.getElementById('edit_id_buku');
        const inputEditJudul = document.getElementById('edit_judul');
        const inputEditPenulis = document.getElementById('edit_penulis');
        const inputEditPenerbit = document.getElementById('edit_penerbit');
        const inputEditTahun = document.getElementById('edit_tahun_terbit');
        const inputEditKategori = document.getElementById('edit_kategori');
        const inputEditStok = document.getElementById('edit_stok');
        const oldCover = document.getElementById('old_cover');

        if (modalEdit) {
            const openModal = () => {
                modalEdit.classList.remove('hidden');
                modalEdit.classList.add('flex');
            };

            const closeModal = () => {
                modalEdit.classList.add('hidden');
                modalEdit.classList.remove('flex');
                formEdit.reset(); 
            };

            btnEdit.forEach(button => {
                button.addEventListener('click', () => {
                    const data = button.dataset;

                    inputEditId.value = data.id;
                    inputEditJudul.value = data.judul;
                    inputEditPenulis.value = data.penulis;
                    inputEditPenerbit.value = data.penerbit;
                    inputEditTahun.value = data.tahun;
                    inputEditKategori.value = data.kategori;
                    inputEditStok.value = data.stok;
                    oldCover.value = data.cover;

                    openModal();
                });
            });

            btnCloseEdit.addEventListener('click', closeModal);

            modalEdit.addEventListener('click', (event) => {
                if (event.target === modalEdit) {
                    closeModal();
                }
            });
        }
    });
</script>