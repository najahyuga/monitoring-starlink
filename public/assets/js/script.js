document.addEventListener("DOMContentLoaded", function () {
    const dataTable = document.getElementById("data-table");
    const modal = new bootstrap.Modal(document.getElementById("exampleModal"));
    const form = document.getElementById("form-data");
    const saveButton = document.getElementById("save-data");
    const createButton = document.getElementById("create-data");

    let editingRow = null; // Untuk menyimpan baris yang sedang diedit

    function resetForm() {
        form.reset();
        editingRow = null;
        Array.from(form.querySelectorAll(".is-invalid")).forEach(el => {
            el.classList.remove("is-invalid");
        });
    }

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

    function populateModal(row) {
        const cells = row.querySelectorAll("td");
        form.starlinkID.value = cells[0].textContent.trim();
        form.nama_barang.value = cells[1].textContent.trim();
        form.kit_number.value = cells[2].textContent.trim();
        form.kode_warehouse_fni.value = cells[3].textContent.trim();
        editingRow = row;
    }

    function saveData() {
        if (!validateForm()) {
            return;
        }

        const formData = new FormData(form);
        const starlinkID = formData.get("starlinkID");
        const namaBarang = formData.get("nama_barang");
        const kitNumber = formData.get("kit_number");
        const kodeWarehouse = formData.get("kode_warehouse_fni");

        if (editingRow) {
            const cells = editingRow.querySelectorAll("td");
            cells[0].textContent = starlinkID;
            cells[1].textContent = namaBarang;
            cells[2].textContent = kitNumber;
            cells[3].textContent = kodeWarehouse;
        } else {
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

    function attachRowHandlers(row) {
        const editButton = row.querySelector(".edit-btn");
        if (editButton) {
            editButton.addEventListener("click", function () {
                populateModal(row);
                modal.show();
            });
        }
    }

    Array.from(dataTable.querySelectorAll("tr")).forEach(attachRowHandlers);
    createButton.addEventListener("click", resetForm);
    saveButton.addEventListener("click", saveData);
    document.getElementById("exampleModal").addEventListener("hidden.bs.modal", resetForm);
});

// load dummy data
document.addEventListener("DOMContentLoaded", function () {
    const editModal = new bootstrap.Modal(document.getElementById("editModal"));
    const detailModal = new bootstrap.Modal(document.getElementById("detailModal"));
    // const historyModal = new bootstrap.Modal(document.getElementById("historyModal"));

    // Attach event listeners to buttons
    document.querySelectorAll(".edit-btn").forEach((button) => {
        button.addEventListener("click", function (event) {
            const row = this.closest("tr");
            const starlinkID = row.children[1].textContent.trim();
            const name = row.children[3].textContent.trim();
            const location = row.children[3].textContent.trim();

            if (this.classList.contains("btn-warning")) {
                // Edit Button Logic
                document.getElementById("editStarlinkID").value = starlinkID;
                document.getElementById("editName").value = name;
                document.getElementById("editLocation").value = location;
                editModal.show();
            }
            else if (this.classList.contains("btn-primary")) {
                // Detail Button Logic
                document.getElementById("detailStarlinkID").textContent = starlinkID;
                document.getElementById("detailName").textContent = name;
                document.getElementById("detailLocation").textContent = location;
                detailModal.show();
            }
            // else if (this.classList.contains("btn-secondary")) {
            //     // History Button Logic
            //     const historyList = document.getElementById("historyList");
            //     historyList.innerHTML = `
            //         <li class="list-group-item">History customer John Doe for Account ID ${starlinkID}</li>
            //         <li class="list-group-item">History customer Doe John for Account ID ${starlinkID}</li>
            //     `;
            //     historyModal.show();
            // }
        });
    });

    // Save Edit Changes
    document.getElementById("saveEdit").addEventListener("click", function () {
        const starlinkID = document.getElementById("editStarlinkID").value;
        const name = document.getElementById("editName").value;
        const location = document.getElementById("editLocation").value;

        console.log(`Saved changes for ${starlinkID}: Name=${name}, Location=${location}`);
        editModal.hide();
    });
});

// history installlasi starlink
document.addEventListener("DOMContentLoaded", function () {
    const urlParams = new URLSearchParams(window.location.search);
    const accountID = urlParams.get("accountID");
    const starlinkID = urlParams.get("starlinkID");

    // Tampilkan Account ID dan Starlink ID
    document.getElementById("accountID").textContent = accountID;
    document.getElementById("starlinkID").textContent = starlinkID;

    // Data Dummy Customer History
    const historyData = [
        { customer: "BNPP - PLBN LONG NAWANG" },
        { customer: "BNPP - Bekasi" },
        { customer: "BNPP - PLBN LONG JAKARTA" }
    ];

    // Customer History List
    const customerHistoryList = document.getElementById("customerHistory");
    historyData.forEach((item) => {
        const listItem = document.createElement("li");
        listItem.className = "list-group-item";
        listItem.textContent = `Customer: ${item.customer}`;
        customerHistoryList.appendChild(listItem);
    });
});

