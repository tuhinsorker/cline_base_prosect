/* User list: add / edit in modals (AJAX), delete with a confirm. */
$(function () {
    'use strict';

    // Select2 inside a modal needs the modal as its dropdown parent.
    function initSelects($scope) {
        $scope.find('select[multiple]').each(function () {
            $(this).select2({
                width: '100%',
                placeholder: $(this).data('placeholder') || '',
                dropdownParent: $(this).closest('[data-modal]'),
            });
        });
    }

    function clearErrors($form) {
        $form.find('.form-error').text('');
        $form.find('.is-invalid').removeClass('is-invalid');
    }

    function showErrors($form, errors) {
        var first = null;
        $.each(errors || {}, function (field, messages) {
            var key = field.split('.')[0];
            var $input = $form.find('[name="' + key + '"], [name="' + key + '[]"]').addClass('is-invalid');
            $input.first().closest('.grid > *').find('.form-error').text(messages[0]);
            first = first || $input;
        });
        if (first) {
            first.trigger('focus');
        }
    }

    initSelects($('#addUser'));

    $(document).on('submit', '.js-user-form', function (e) {
        e.preventDefault();
        var $form = $(this);
        var $submit = $form.closest('[data-modal]').find('button[type="submit"]').prop('disabled', true);
        clearErrors($form);

        $.ajax({
            url: $form.attr('action'),
            type: $form.attr('method'),
            data: new FormData(this),
            cache: false,
            contentType: false,
            processData: false,
        }).done(function (data) {
            if (data.status === 'success') {
                toastr.success(data.message);
                $('#user-table').DataTable().ajax.reload(null, false);
                Modal.close($form.closest('[data-modal]')[0]);
                $form.trigger('reset');
                $form.find('select[multiple]').val(null).trigger('change');
            } else {
                showErrors($form, data.errors);
            }
        }).fail(function (xhr) {
            if (xhr.status === 422 && xhr.responseJSON) {
                showErrors($form, xhr.responseJSON.errors);
            } else {
                toastr.error((xhr.responseJSON && xhr.responseJSON.message) || 'Something went wrong!');
            }
        }).always(function () {
            $submit.prop('disabled', false);
        });
    });

    // Drop the loaded edit form once closed so stale ids don't clash with the add form.
    $('#editUser').on('hidden.bs.modal', function () {
        $('#editUserData').empty();
    });
});

function detailsView(id) {
    'use strict';
    $.get($('#detailsView-' + id).data('url'), { id: id }).done(function (html) {
        $('#editUserData').html(html);
        $('#editUserData select[multiple]').each(function () {
            $(this).select2({ width: '100%', dropdownParent: $('#editUser') });
        });
        Modal.open('#editUser');
    }).fail(function (xhr) {
        toastr.error((xhr.responseJSON && xhr.responseJSON.message) || 'Something went wrong!');
    });
}

function deleteUser(id) {
    'use strict';
    var url = $('#deleteUser' + id).data('user_delete_url');
    confirmAction({ title: 'Are you sure?', text: 'This user will be removed.', confirm: 'Yes, delete it!' }).then(function (ok) {
        if (!ok) {
            return;
        }
        $.post(url, { id: id }).done(function (data) {
            if (data.status === 'success') {
                toastr.success(data.message);
                $('#user-table').DataTable().ajax.reload(null, false);
            }
        }).fail(function (xhr) {
            toastr.error((xhr.responseJSON && xhr.responseJSON.message) || 'Something went wrong!');
        });
    });
}
