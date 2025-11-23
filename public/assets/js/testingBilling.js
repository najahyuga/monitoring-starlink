$(document).ready(function() {
    // Create Data
    $('#createForm').submit(function(e) {
        e.preventDefault();
        $.ajax({
            url: '/thirdparty',
            method: 'POST',
            data: $(this).serialize(),
            success: function(response) {
                Swal.fire('Success', 'Data berhasil ditambahkan', 'success');
                $('#createModal').modal('hide');
                location.reload();
            },
            error: function() {
                Swal.fire('Error', 'Terjadi kesalahan', 'error');
            }
        });
    });

    // Load Data to Update
    // $('.edit-btn').click(function() {
    //     let pk = $(this).data('pk');
    //     $.get(`/thirdparty/${pk}`, function(data) {
    //         console.log(data); // Cek apa yang diterima dari server
    //         $('#update_id').val(data.pk);
    //         $('#update_account_id').val(data.account_id);
    //         $('#updateModal').modal('show');
    //     });
    // });

    // Ketika tombol edit diklik
    // Load Data to Update (Modal Edit)
    $('.edit-btn').click(function() {
        let pk = $(this).data('pk');  // Ambil pk dari tombol yang diklik
        $.get(`/thirdparty/${pk}`, function(data) {
            // Isi form dengan data yang diterima
            $('#update_id').val(data.pk);
            $('#update_account_id').val(data.account_id);
            $('#update_account_code').val(data.account_code);
            $('#update_account_email').val(data.account_email);
            $('#update_account_bill').val(data.account_bill);
            $('#update_activation_date').val(data.activation_date);
            $('#update_expired_date').val(data.expired_date);
            $('#update_cost').val(data.cost);
            $('#update_service').val(data.service);
            $('#update_device_id').val(data.device_id);
            $('#updateModal').modal('show');
        }).fail(function() {
            Swal.fire('Error', 'Gagal memuat data', 'error');
        });
    });

    // Load Detail Data
    $('.detail-btn').click(function() {
        let pk = $(this).data('pk');  // Ambil pk dari tombol yang diklik
        $.get(`/thirdparty/${pk}`, function(data) {
            $('#detail_account_id').text(data.account_id);
            $('#detail_account_code').text(data.account_code);
            $('#detail_account_email').text(data.account_email);
            $('#detail_account_bill').text(data.account_bill);
            $('#detail_activation_date').text(data.activation_date);
            $('#detail_expired_date').text(data.expired_date);
            $('#detail_cost').text(data.cost);
            $('#detail_service').text(data.service);
            $('#detail_device_id').text(data.device_id);
            $('#detailModal').modal('show');
        }).fail(function() {
            Swal.fire('Error', 'Gagal memuat detail', 'error');
        });
    });

    // Update Data
    // $('#updateForm').submit(function(e) {
    //     e.preventDefault();
    //     let pk = $('#update_id').val();
    //     $.ajax({
    //         url: `/thirdparty/${pk}`,
    //         method: 'PUT',
    //         data: $(this).serialize(),
    //         success: function(response) {
    //             Swal.fire('Updated', 'Data berhasil diperbarui', 'success');
    //             $('#updateModal').modal('hide');
    //             location.reload();
    //         },
    //         error: function() {
    //             Swal.fire('Error', 'Gagal memperbarui data', 'error');
    //         }
    //     });
    // });

    $('#updateForm').submit(function(e) {
        e.preventDefault();
        let pk = $('#update_id').val();  // Ambil pk dari hidden field
        $.ajax({
            url: `/thirdparty/${pk}`,
            method: 'PUT',
            data: $(this).serialize(),
            success: function(response) {
                Swal.fire('Updated', 'Data berhasil diperbarui', 'success');
                $('#updateModal').modal('hide');
                location.reload();
            },
            error: function() {
                Swal.fire('Error', 'Gagal memperbarui data', 'error');
            }
        });
    });


    // Load Detail Data
    // $('.detail-btn').click(function() {
    //     let id = $(this).data('id');
    //     $.get(`/thirdparty/${id}`, function(data) {
    //         $('#detail_account_id').text(data.account_id);
    //         $('#detailModal').modal('show');
    //     });
    // });
});
