/* Menu list: add / edit in modals (AJAX), delete with a confirm. */
$(function () {
    'use strict';

    $(document).on('submit', '.js-menu-form', function (e) {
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
                $('#menu-table').DataTable().ajax.reload(null, false);
                Modal.close($form.closest('[data-modal]')[0]);
                $form.trigger('reset');
            }
        }).fail(function (xhr) {
            var errors = xhr.responseJSON && xhr.responseJSON.errors;
            if (errors) {
                $.each(errors, function (field, messages) {
                    $form.find('[name="' + field + '"]').closest('div').find('.form-error').text(messages[0]);
                });
            } else {
                toastr.error((xhr.responseJSON && xhr.responseJSON.message) || 'Something went wrong!');
            }
        });
    });

    $('#editMenu').on('hidden.bs.modal', function () {
        $('#editMenuData').empty();
    });
});

function detailsView(id) {
    'use strict';
    $.get($('#detailsView-' + id).data('url'), { id: id }).done(function (html) {
        $('#editMenuData').html(html);
        Modal.open('#editMenu');
    }).fail(function (xhr) {
        toastr.error((xhr.responseJSON && xhr.responseJSON.message) || 'Something went wrong!');
    });
}

function deleteMenu(id) {
    'use strict';
    var url = $('#deleteMenu' + id).data('menu_delete_url');
    confirmAction({ title: 'Are you sure?', text: 'This menu will be deleted.', confirm: 'Yes, delete it!' }).then(function (ok) {
        if (!ok) {
            return;
        }
        $.post(url, { id: id }).done(function (data) {
            if (data.status === 'success') {
                toastr.success(data.message);
                $('#menu-table').DataTable().ajax.reload(null, false);
            }
        }).fail(function (xhr) {
            toastr.error((xhr.responseJSON && xhr.responseJSON.message) || 'Something went wrong!');
        });
    });
}
