<div id="modal-edit-anggota" class="hidden fixed inset-0 z-[9999] justify-center items-center w-full h-full bg-black/50 p-5 md:p-0">
    <div class="relative p-4 w-full max-w-2xl max-h-full">
        <div class="relative bg-white rounded-lg shadow-sm">
            <div class="flex items-center justify-between p-4 border-b border-gray-200 rounded-t">
                <h3 class="text-xl font-semibold text-gray-900">
                    Edit Anggota
                </h3>
                <button type="button" id="close-modal-edit-anggota" class="text-gray-400 rounded-lg text-sm w-8 h-8 flex justify-center items-center cursor-pointer">
                    <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                    </svg>
                    <span class="sr-only">Close modal</span>
                </button>
            </div>

            <div class="p-4">
                <form action="<?php echo BASEURL ?>/dashboard/edit-anggota" method="post">
                    <input type="hidden" id="edit_id_anggota" name="id_anggota">
                    <div>
                        <div>
                            <label for="edit_nama" class="block mb-2 text-sm font-medium text-gray-900">Nama</label>
                            <input type="text" id="edit_nama" name="nama" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" placeholder="Masukkan Nama" required>
                        </div>
                        <div class="my-3">
                            <label for="edit_alamat" class="block mb-2 text-sm font-medium text-gray-900">Alamat</label>
                            <input type="text" id="edit_alamat" name="alamat" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" placeholder="Masukkan alamat" required>
                        </div>
                        <div>
                            <label for="edit_no_telp" class="block mb-2 text-sm font-medium text-gray-900">No Telp</label>
                            <input type="text" id="edit_no_telp" name="no_telp" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" placeholder="Masukkan No Telp" required>
                        </div>
                    </div>

                    <button type="submit" class="text-white bg-blue-900 hover:bg-blue-950 duration-200 p-3 rounded-xl w-full mt-4">Update Anggota</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const modalEdit = document.getElementById("modal-edit-anggota");
        const btnCloseEdit = document.getElementById("close-modal-edit-anggota");

        const allBtnOpenEdit = document.querySelectorAll(".btn-edit-anggota");

        const inputId = document.getElementById('edit_id_anggota');
        const inputNama = document.getElementById('edit_nama');
        const inputAlamat = document.getElementById('edit_alamat');
        const inputNoTelp = document.getElementById('edit_no_telp');

        const openModal = () => {
            modalEdit.classList.remove("hidden");
            modalEdit.classList.add("flex");
        };

        const closeModal = () => {
            modalEdit.classList.add("hidden");
            modalEdit.classList.remove("flex");
        };

        allBtnOpenEdit.forEach(button => {
            button.addEventListener('click', () => {
                const data = button.dataset;

                inputId.value = data.id;
                inputNama.value = data.nama;
                inputAlamat.value = data.alamat;
                inputNoTelp.value = data.no_telp;

                openModal();
            });
        });

        if (btnCloseEdit) {
            btnCloseEdit.addEventListener('click', closeModal);
        }
    });
</script>