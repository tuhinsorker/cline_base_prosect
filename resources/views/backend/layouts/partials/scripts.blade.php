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
    // Table load errors: a toast with the HTTP status instead of a browser alert(); details in the console
    $.fn.dataTable.ext.errMode = function (settings, techNote, message) {
        var xhr = settings.jqXHR;
        var status = xhr && xhr.status ? xhr.status : null;
        var reasons = { 401: @js(__('Your session has expired. Please sign in again.')), 403: @js(__('You do not have permission to view this.')), 419: @js(__('The page has expired. Please refresh.')), 500: @js(__('Server error while loading the table.')) };
        toastr.error((reasons[status] || @js(__('Could not load the table.'))) + (status ? ' (' + status + ')' : ''));
        console.error('DataTables:', message, xhr);
    };
    /*
     * Every <select> becomes searchable (Select2), including ones added later (AJAX-loaded modals).
     * Opt out with <select data-search="false">. A page can still call .select2({...}) on its own
     * select to change the options (ajax, tags...): that replaces this setup.
     * Re-run by hand with: initSearchableSelects(container)
     */
    window.initSearchableSelects = function (root) {
        $(root || document).find('select').addBack('select')
            .not('.select2-hidden-accessible, [data-search="false"], .dataTables_wrapper select, template select')
            .each(function () {
                var $select = $(this);
                var $modal = $select.closest('[data-modal]');
                var $empty = $select.find('option[value=""]').first();
                var placeholder = $select.data('placeholder') || $empty.text() || '';
                $select.select2({
                    width: '100%',
                    placeholder: placeholder,
                    allowClear: !!placeholder && !$select.prop('required') && !$select.prop('multiple'),
                    dropdownParent: $modal.length ? $modal : $(document.body),
                    language: { noResults: function () { return @js(__('No results found.')); } },
                });
            });
    };

    $(function () {
        initSearchableSelects(document);

        // Selects that arrive later (modal forms loaded over AJAX, DataTables filters...)
        var pending = null;
        new MutationObserver(function (mutations) {
            var found = mutations.some(function (m) {
                return [].some.call(m.addedNodes, function (n) {
                    return n.nodeType === 1 && (n.tagName === 'SELECT' || n.querySelector('select'));
                });
            });
            if (found && !pending) {
                pending = setTimeout(function () { pending = null; initSearchableSelects(document); }, 0);
            }
        }).observe(document.body, { childList: true, subtree: true });

        // form.reset() does not tell Select2: refresh its display once the reset is done
        $(document).on('reset', 'form', function () {
            var form = this;
            setTimeout(function () { $(form).find('select.select2-hidden-accessible').trigger('change.select2'); }, 0);
        });

        // Focus the search box as soon as a single select opens
        $(document).on('select2:open', function () {
            setTimeout(function () { document.querySelector('.select2-container--open .select2-search__field')?.focus(); }, 0);
        });
    });
</script>
{!! Toastr::message() !!}
@stack('js')
