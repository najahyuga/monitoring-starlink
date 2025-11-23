document.addEventListener("DOMContentLoaded", function () {
    const dataTable = document.getElementById("data-table");
    const modal = new bootstrap.Modal(document.getElementById("exampleModal"));
    const form = document.getElementById("form-data");
    const saveButton = document.getElementById("save-data");
    const createButton = document.getElementById("create-data");

    let editingRow = null; // Untuk menyimpan baris yang sedang diedit

    // Reset form dan state modal
    function resetForm() {
        form.reset();
        editingRow = null;
        Array.from(form.querySelectorAll(".is-invalid")).forEach(el => {
            el.classList.remove("is-invalid");
        });
    }

    // Validasi form sebelum menyimpan
    function validateForm() {
        let isValid = true;
        Array.from(form.elements).forEach(input => {
            if (input.hasAttribute("required") && !input.value.trim()) {
                input.classList.add("is-invalid");
                isValid = false;
            } else {
                input.classList.remove("is-invalid");
            }

            if (input.name === "kit_number" && input.value.trim() && !/^[0-9]+$/.test(input.value)) {
                input.classList.add("is-invalid");
                isValid = false;
            }
        });
        return isValid;
    }

    // Isi modal dengan data dari baris yang dipilih
    function populateModal(row) {
        const cells = row.querySelectorAll("td");
        form.starlinkID.value = cells[0].textContent.trim();
        form.nama_barang.value = cells[1].textContent.trim();
        form.kit_number.value = cells[2].textContent.trim();
        form.kode_warehouse_fni.value = cells[3].textContent.trim();
        editingRow = row;
    }

    // Simpan data dari modal ke tabel
    function saveData() {
        if (!validateForm()) {
            return; // Jika form tidak valid, hentikan proses
        }

        const formData = new FormData(form);
        const starlinkID = formData.get("starlinkID");
        const namaBarang = formData.get("nama_barang");
        const kitNumber = formData.get("kit_number");
        const kodeWarehouse = formData.get("kode_warehouse_fni");

        if (editingRow) {
            // Update baris yang sudah ada
            const cells = editingRow.querySelectorAll("td");
            cells[0].textContent = starlinkID;
            cells[1].textContent = namaBarang;
            cells[2].textContent = kitNumber;
            cells[3].textContent = kodeWarehouse;
        } else {
            // Tambah baris baru
            const newRow = document.createElement("tr");
            newRow.innerHTML = `
                <td>${starlinkID}</td>
                <td>${namaBarang}</td>
                <td>${kitNumber}</td>
                <td>${kodeWarehouse}</td>
                <td><button class="btn btn-sm btn-primary edit-btn">Edit</button></td>
            `;
            dataTable.appendChild(newRow);
            attachRowHandlers(newRow);
        }

        modal.hide();
        resetForm();
    }

    // Tambahkan event handler ke tombol edit di setiap baris
    function attachRowHandlers(row) {
        const editButton = row.querySelector(".edit-btn");
        if (editButton) {
            editButton.addEventListener("click", function () {
                populateModal(row);
                modal.show();
            });
        }
    }

    // Pasang handler untuk semua baris yang sudah ada di tabel
    Array.from(dataTable.querySelectorAll("tr")).forEach(attachRowHandlers);

    // Pasang handler ke tombol Create
    createButton.addEventListener("click", resetForm);

    // Pasang handler ke tombol Save
    saveButton.addEventListener("click", saveData);

    // Reset form saat modal ditutup
    document.getElementById("exampleModal").addEventListener("hidden.bs.modal", resetForm);
});

// Script untuk modal Edit Dummy
document.addEventListener("DOMContentLoaded", function () {
    const editModal = new bootstrap.Modal(document.getElementById("editModal"));
    const detailModal = new bootstrap.Modal(document.getElementById("detailModal"));
    const saveEditButton = document.getElementById("saveEdit");

    const editForm = document.getElementById("editForm");
    let editingRow = null;

    // Event listener untuk tombol Edit
    document.querySelectorAll(".btn-warning").forEach(button => {
        button.addEventListener("click", function () {
            const row = this.closest("tr");
            const cells = row.querySelectorAll("td");

            // Isi data ke dalam modal Edit
            document.getElementById("edit-accountID").value = cells[0].textContent.trim();
            document.getElementById("edit-starlinkID").value = cells[1].textContent.trim();
            document.getElementById("edit-serialNumber").value = cells[2].textContent.trim();
            document.getElementById("edit-snUTR211").value = cells[3].textContent.trim();
            document.getElementById("edit-kitNumber").value = cells[4].textContent.trim();
            document.getElementById("edit-name").value = cells[5].textContent.trim();
            document.getElementById("edit-warehouseCode").value = cells[6].textContent.trim();

            editingRow = row; // Simpan referensi baris
            editModal.show();
        });
    });

    // Event listener untuk tombol Detail
    document.querySelectorAll(".btn-primary").forEach(button => {
        button.addEventListener("click", function () {
            const row = this.closest("tr");
            const cells = row.querySelectorAll("td");

            // Isi data ke dalam modal Detail
            document.getElementById("detail-accountID").textContent = cells[0].textContent.trim();
            document.getElementById("detail-starlinkID").textContent = cells[1].textContent.trim();
            document.getElementById("detail-serialNumber").textContent = cells[2].textContent.trim();
            document.getElementById("detail-snUTR211").textContent = cells[3].textContent.trim();
            document.getElementById("detail-kitNumber").textContent = cells[4].textContent.trim();
            document.getElementById("detail-name").textContent = cells[5].textContent.trim();
            document.getElementById("detail-warehouseCode").textContent = cells[6].textContent.trim();

            detailModal.show();
        });
    });

    // Simpan perubahan dari modal Edit
    saveEditButton.addEventListener("click", function () {
        if (!editForm.checkValidity()) {
            editForm.classList.add("was-validated");
            return;
        }

        const formData = new FormData(editForm);

        // Update data di tabel
        editingRow.cells[0].textContent = formData.get("edit-accountID");
        editingRow.cells[1].textContent = formData.get("edit-starlinkID");
        editingRow.cells[2].textContent = formData.get("edit-serialNumber");
        editingRow.cells[3].textContent = formData.get("edit-snUTR211");
        editingRow.cells[4].textContent = formData.get("edit-kitNumber");
        editingRow.cells[5].textContent = formData.get("edit-name");
        editingRow.cells[6].textContent = formData.get("edit-warehouseCode");

        editModal.hide();
        editForm.classList.remove("was-validated");
    });
});