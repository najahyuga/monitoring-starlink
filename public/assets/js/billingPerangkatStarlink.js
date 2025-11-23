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

// Dummy modal data
document.addEventListener("DOMContentLoaded", function () {
    const editModal = new bootstrap.Modal(document.getElementById("editModal"));
    const detailModal = new bootstrap.Modal(document.getElementById("detailModal"));

    // Attach event listeners to buttons
    document.querySelectorAll(".edit-btn").forEach((button) => {
        button.addEventListener("click", function () {
        const row = this.closest("tr");
        const accountID = row.children[1].textContent.trim();  // Account ID
        const accountCode = row.children[2].textContent.trim();  // Account Code
        const accountLogin = row.children[3].textContent.trim();  // Account Login
        const accountBill = row.children[4].textContent.trim();  // Account Bill
        const activationDate = row.children[5].textContent.trim();  // Activation Date
        const expiredDate = row.children[6].textContent.trim();  // Expired Date
        const cost = row.children[7].textContent.trim();  // Cost
        const serviceType = row.children[8].textContent.trim();  // Service Type

        if (this.classList.contains("btn-warning")) {
            // Edit Modal
            document.getElementById("editAccountID").value = accountID;
            document.getElementById("editAccountCode").value = accountCode;
            document.getElementById("editAccountLogin").value = accountLogin;
            document.getElementById("editAccountBill").value = accountBill;
            document.getElementById("editActivationDate").value = activationDate;
            document.getElementById("editExpiredDate").value = expiredDate;
            document.getElementById("editCost").value = cost;
            document.getElementById("editServiceType").value = serviceType;
            editModal.show();
        } else if (this.classList.contains("btn-primary")) {
            // Detail Modal
            document.getElementById("detailAccountID").textContent = accountID;
            document.getElementById("detailAccountCode").textContent = accountCode;
            document.getElementById("detailAccountLogin").textContent = accountLogin;
            document.getElementById("detailAccountBill").textContent = accountBill;
            document.getElementById("detailActivationDate").textContent = activationDate;
            document.getElementById("detailExpiredDate").textContent = expiredDate;
            document.getElementById("detailCost").textContent = cost;
            document.getElementById("detailServiceType").textContent = serviceType;
            detailModal.show();
        }
        });
    });

    // Save Edit Changes
    document.getElementById("saveEdit").addEventListener("click", function () {
        const accountID = document.getElementById("editAccountID").value;
        const accountCode = document.getElementById("editAccountCode").value;
        const accountLogin = document.getElementById("editAccountLogin").value;
        const accountBill = document.getElementById("editAccountBill").value;
        const activationDate = document.getElementById("editActivationDate").value;
        const expiredDate = document.getElementById("editExpiredDate").value;
        const cost = document.getElementById("editCost").value;
        const serviceType = document.getElementById("editServiceType").value;

        console.log(`Saved changes for ${accountID}: Account Code=${accountCode}, Account Login=${accountLogin}, Account Bill=${accountBill}, Activation Date=${activationDate}, Expired Date=${expiredDate}, Cost=${cost}, Service Type=${serviceType}`);
        editModal.hide();
    });
});