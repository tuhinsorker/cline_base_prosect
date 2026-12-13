/* Permission list: add in a modal (AJAX), delete with a confirm. */
$(function () {
    'use strict';

    $('#addPermissionForm').on('submit', function (e) {
        e.preventDefault();
        var $form = $(this);
        $form.find('.form-error').text('');

        $.ajax({
            url: $form.attr('action'),
            type: $form.attr('method'),
            data: $form.serialize(),
            dataType: 'json',
        }).done(function (data) {
            if (data.status === 'success') {
                toastr.success(data.message);
                $('#permission-table').DataTable().ajax.reload(null, false);
                Modal.close('#addPermission');
                $form.trigger('reset');
            }
        }).fail(function (xhr) {
            var errors = xhr.responseJSON && xhr.responseJSON.errors;
            if (errors) {
                $.each(errors, function (field, messages) {
                    $form.find('.error_' + field).text(messages[0]);
                });
            } else {
                toastr.error((xhr.responseJSON && xhr.responseJSON.message) || 'Something went wrong!');
            }
        });
    });
});

function deletePermission(id) {
    'use strict';
    var url = $('#deletePermission' + id).data('permission_delete_url');
    confirmAction({ title: 'Are you sure?', text: 'This permission will be deleted.', confirm: 'Yes, delete it!' }).then(function (ok) {
        if (!ok) {
            return;
        }
        $.post(url, { id: id }).done(function (data) {
            if (data.status === 'success') {
                toastr.success(data.message);
                $('#permission-table').DataTable().ajax.reload(null, false);
            }
        }).fail(function (xhr) {
            toastr.error((xhr.responseJSON && xhr.responseJSON.message) || 'Something went wrong!');
        });
    });
}
