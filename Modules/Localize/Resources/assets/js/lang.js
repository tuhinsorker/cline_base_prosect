/*
 * Localize: language list + string list.
 * Loaded after jQuery/Swal/toastr (classic scripts); confirmAction() comes from resources/js/app.js.
 */
$(function () {
    'use strict';

    // Add language: the code and the display name follow the selected language
    $(document).on('change', '#langName', function () {
        $('#langCode').val($(this).val());
        $('#langNameText').val($(this).find('option:selected').text().trim());
    });

    // Sync takes a while (machine translation): show it is working
    $(document).on('click', '.syncr', function () {
        $(this).addClass('pointer-events-none opacity-60').html('<span class="spinner"></span>');
    });

    // Delete a language / string
    $(document).on('click', '.delete-confirm', function () {
        var url = $(this).data('route');
        var csrf = $(this).data('csrf');
        var ask = window.confirmAction
            ? window.confirmAction({ title: 'Are you sure?', text: 'You want to Delete Data', confirm: 'Yes, delete it!' })
            : Promise.resolve(window.confirm('Are you sure?'));

        ask.then(function (ok) {
            if (!ok) {
                return;
            }
            $.ajax({
                type: 'POST',
                dataType: 'json',
                url: url,
                data: { _token: csrf, _method: 'DELETE' },
            }).done(function () {
                location.reload();
            }).fail(function (xhr) {
                toastr.error((xhr.responseJSON && xhr.responseJSON.message) || 'Something went wrong.');
            });
        });
    });
});
