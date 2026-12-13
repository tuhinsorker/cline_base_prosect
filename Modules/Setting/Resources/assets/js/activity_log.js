function selectAll() {
    $(".checkbox").prop('checked', $('#check_all').is(':checked'));
}

function singleProductSelect() {
    $('#check_all').prop('checked', $('.checkbox:checked').length === $('.checkbox').length);
}

$(function () {
    "use strict";

    var csrf = $('meta[name="csrf-token"]').attr('content');
    var $table = $('#activity-log-table');

    function reload() {
        $('#check_all').prop('checked', false);
        $table.DataTable().ajax.reload(null, false);
    }

    // "2026-10-01 - 2026-10-29" from the two date fields; one side alone uses it for both
    function dateRange() {
        var from = $('#log_from').val(), to = $('#log_to').val();
        if (!from && !to) {
            return '';
        }
        return (from || to) + ' - ' + (to || from);
    }

    // Filters are read on every load, so they never pile up
    $table.on('preXhr.dt', function (e, settings, data) {
        $('#log_date').val(dateRange());
        data.user_name = $('#user_name').val() || '';
        data.event = $('#log_event').val() || '';
        data.log_date = $('#log_date').val() || '';
    });

    $('#user_name').select2({
        placeholder: 'All users',
        allowClear: true,
        width: '100%',
        ajax: {
            url: $('#user_name').data('url'),
            type: 'GET',
            headers: { 'X-CSRF-TOKEN': csrf },
            dataType: 'json'
        }
    });

    $('#filter').on('click', function () {
        $table.DataTable().ajax.reload();
    });

    $('#search-reset').on('click', function () {
        $('#user_name').val(null).trigger('change');
        $('#log_event').val('').trigger('change');
        $('#log_from, #log_to, #log_date').val('');
        $table.DataTable().ajax.reload();
    });

    function remove(url, data, question) {
        window.confirmAction({ title: 'Are you sure?', text: question, confirm: 'Yes, delete' }).then(function (ok) {
            if (!ok) {
                return;
            }
            $.ajax({
                type: 'DELETE',
                dataType: 'json',
                url: url,
                data: $.extend({ _token: csrf }, data),
                success: function (response) {
                    if (response.status) {
                        toastr.success(response.message);
                        reload();
                    } else {
                        toastr.error(response.message || 'Something went wrong');
                    }
                },
                error: function (xhr) {
                    toastr.error(xhr.status === 403 ? 'You are not allowed to delete logs.' : 'Something went wrong');
                }
            });
        });
    }

    // One row
    $table.on('click', '.delete-log', function () {
        remove($(this).data('route'), {}, 'This log will be deleted.');
    });

    // The ticked rows
    $('.delete-all').on('click', function () {
        var ids = $('.checkbox:checked').map(function () {
            return $(this).data('id');
        }).get();

        if (!ids.length) {
            Swal.fire({ icon: 'info', title: 'Nothing selected', text: 'Tick the logs you want to delete.' });
            return;
        }
        remove($('input[name="delete_activity_log_url"]').val(), { ids: ids.join(',') }, ids.length + ' log(s) will be deleted.');
    });
});
