/* Role list: Add / Edit open the role form in #roleModal instead of a new page. */
$(function () {
    'use strict';

    var $modal = $('#roleModal');

    $(document).on('click', '.js-role-modal', function (e) {
        e.preventDefault();
        var $trigger = $(this);
        if ($trigger.hasClass('is-loading')) {
            return;
        }

        $trigger.addClass('is-loading');
        $.ajax({
            url: $trigger.attr('href'),
            type: 'GET',
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
        }).done(function (html) {
            $modal.find('.modal-content').html(html);
            RoleForm.init($modal.find('#roleForm'));
            Modal.open($modal[0]);
        }).fail(function (xhr) {
            toastr.error((xhr.responseJSON && xhr.responseJSON.message) || 'Something went wrong!');
        }).always(function () {
            $trigger.removeClass('is-loading');
        });
    });

    // Close (X, Cancel, backdrop, Esc), asking first if the form has unsaved changes.
    function requestClose() {
        var isDirty = $modal.find('#roleForm').data('isDirty');
        if (typeof isDirty === 'function' && isDirty() && !window.confirm('Discard your unsaved changes?')) {
            return;
        }
        Modal.close($modal[0]);
    }

    $modal.on('click', '.js-role-modal-close', function (e) {
        e.preventDefault();
        requestClose();
    });

    $(document).on('keydown', function (e) {
        if (e.key === 'Escape' && $modal.hasClass('flex')) {
            requestClose();
        }
    });

    // Drop the old form once closed so the next open starts fresh.
    $modal.on('hidden.bs.modal', function () {
        $(this).find('.modal-content').empty();
    });
});

function deleteRole(id) {
    'use strict';
    var $button = $('#deleteRole' + id);
    confirmAction({
        title: 'Delete "' + $('<div>').text($button.data('role_name')).html() + '"?', // the title is HTML
        text: 'This role will be removed permanently.',
        confirm: 'Yes, delete it!',
    }).then(function (ok) {
        if (!ok) {
            return;
        }
        $.post($button.data('role_delete_url'), { id: id }).done(function (data) {
            if (data.status === 'success') {
                toastr.success(data.message);
                $('#role-table').DataTable().ajax.reload(null, false);
            }
        }).fail(function (xhr) {
            toastr.error((xhr.responseJSON && xhr.responseJSON.message) || 'Something went wrong!');
        });
    });
}
