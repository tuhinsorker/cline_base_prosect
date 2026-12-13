{{--
    Classic scripts, before the page's own: the inline code that yajra/datatables prints needs jQuery
    and DataTables as globals. resources/js/app.js (Alpine, Modal) is a module and runs after these.
--}}
<script src="{{ asset('public/assets/vendor/jquery.min.js') }}"></script>
<script src="{{ asset('public/assets/vendor/datatables.min.js') }}"></script>
<script src="{{ asset('public/assets/vendor/datatables.buttons.min.js') }}"></script>
<script src="{{ asset('public/assets/vendor/select2.min.js') }}"></script>
<script src="{{ asset('public/assets/vendor/sweetalert2.min.js') }}"></script>
<script src="{{ asset('public/assets/vendor/toastr.min.js') }}"></script>
<script>
    $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content } });
    toastr.options = { closeButton: true, progressBar: true, positionClass: 'toast-top-right', timeOut: 4000 };

    // DataTables: one layout for every table (toolbar on top, info + pages below)
    $.extend(true, $.fn.dataTable.defaults, {
        dom: "<'dt-toolbar'lf>rt<'dt-footer'ip>",
        language: { processing: '<span class="spinner"></span>', search: '', searchPlaceholder: @js(__('Search...')), lengthMenu: '_MENU_' },
    });
    // Select2 on any <select class="select2"> (also inside modals)
    $(function () {
        $('select.select2').each(function () {
            $(this).select2({ width: '100%', dropdownParent: $(this).closest('[data-modal]').length ? $(this).closest('[data-modal]') : $(document.body) });
        });
    });
</script>
{!! Toastr::message() !!}
@stack('js')
