/*
 * Role create/edit form: module list on the left, permission switches on the right.
 * RoleForm.init($form) is called for the full page on load, and by roleList.js each
 * time the form is loaded into the modal.
 */
window.RoleForm = (function ($) {
    'use strict';

    // Sets a "select all" box to checked / indeterminate / unchecked from its boxes,
    // and returns how many of them are checked.
    function syncToggle(toggle, $boxes) {
        var checkedCount = $boxes.filter(':checked').length;
        if (toggle) {
            toggle.checked = $boxes.length > 0 && checkedCount === $boxes.length;
            toggle.indeterminate = checkedCount > 0 && checkedCount < $boxes.length;
            toggle.disabled = $boxes.length === 0;
        }
        return checkedCount;
    }

    // Brief ring around a switch that was changed for the user (e.g. View auto-enabled).
    function flash($inputs) {
        var $cards = $inputs.closest('.role-card').addClass('role-perm-auto');
        setTimeout(function () {
            $cards.removeClass('role-perm-auto');
        }, 700);
    }

    function init($form) {
        if (!$form.length || $form.data('roleFormReady')) {
            return;
        }
        $form.data('roleFormReady', true);

        var inModal = Number($form.data('in-modal')) === 1;
        var $perms = $form.find('.js-perm');
        var $panels = $form.find('[data-group]');
        var $modules = $form.find('.role-module');
        var isDirty = false;

        function refresh() {
            $perms.each(function () {
                $(this).closest('.role-card').toggleClass('is-on', this.checked);
            });

            $form.find('.js-perm-row').each(function () {
                syncToggle($(this).find('.js-row-toggle')[0], $(this).find('.js-perm'));
            });

            $panels.each(function (index) {
                var $boxes = $(this).find('.js-perm');
                var checkedCount = syncToggle($(this).find('.js-group-toggle')[0], $boxes);
                $modules.eq(index).find('.js-group-count')
                    .text(checkedCount + '/' + $boxes.length)
                    .toggleClass('is-partial', checkedCount > 0 && checkedCount < $boxes.length)
                    .toggleClass('is-full', checkedCount > 0 && checkedCount === $boxes.length);
            });

            syncToggle($form.find('#selectAll')[0], $perms);
            $form.find('.js-selected-count').text($perms.filter(':checked').length);
            $form.find('.js-total-count').text($perms.length);
        }

        function markDirty() {
            isDirty = true;
        }

        function showModule($button) {
            $modules.removeClass('active').attr('aria-selected', 'false');
            $button.addClass('active').attr('aria-selected', 'true');
            $panels.addClass('hidden');
            $($button.data('panel')).removeClass('hidden');
            $form.find('.role-picker-panels').scrollTop(0);
        }

        // View is needed for create/edit/delete to be any use, so keep it in step.
        function applyViewRule($changed) {
            var action = $changed.data('action');
            if (action === 'extra') {
                return;
            }

            var $row = $changed.closest('.js-perm-row');
            var $read = $row.find('.js-perm[data-action="read"]');
            if (!$read.length) {
                return;
            }

            if (action !== 'read' && $changed.is(':checked') && !$read.is(':checked')) {
                $read.prop('checked', true);
                flash($read);
            }

            if (action === 'read' && !$changed.is(':checked')) {
                var $others = $row.find('.js-perm').not('[data-action="read"], [data-action="extra"]').filter(':checked');
                if ($others.length) {
                    $others.prop('checked', false);
                    flash($others);
                }
            }
        }

        $modules.on('click', function () {
            showModule($(this));
        });

        $form.on('change', '.js-perm', function () {
            applyViewRule($(this));
            refresh();
            markDirty();
        });

        $form.on('change', '.js-row-toggle', function () {
            $(this).closest('.js-perm-row').find('.js-perm').prop('checked', this.checked);
            refresh();
            markDirty();
        });

        $form.on('change', '.js-group-toggle', function () {
            $(this).closest('[data-group]').find('.js-perm').prop('checked', this.checked);
            refresh();
            markDirty();
        });

        $form.find('#selectAll').on('change', function () {
            $perms.prop('checked', this.checked);
            refresh();
            markDirty();
        });

        // Search narrows the module list and the menus inside each module.
        var searchTimer;
        $form.find('#permissionSearch').on('input', function () {
            var term = $.trim($(this).val()).toLowerCase();
            clearTimeout(searchTimer);
            searchTimer = setTimeout(function () {
                $panels.each(function (index) {
                    var visibleRows = 0;
                    $(this).find('.js-perm-row').each(function () {
                        var $row = $(this);
                        var text = String($row.data('search')) + ' ' + $row.find('.role-card').text().toLowerCase();
                        var show = term === '' || text.indexOf(term) !== -1;
                        $row.toggleClass('hidden', !show);
                        visibleRows += show ? 1 : 0;
                    });
                    $modules.eq(index).toggleClass('hidden', visibleRows === 0);
                });

                var $visibleModules = $modules.not('.hidden');
                var $active = $modules.filter('.active');
                $form.find('#permissionNoResults').toggleClass('hidden', $visibleModules.length > 0);

                if (!$visibleModules.length) {
                    $panels.addClass('hidden');
                } else {
                    // Stay on the current module if it still matches, otherwise jump to the first match.
                    showModule($active.hasClass('hidden') ? $visibleModules.first() : $active);
                }
            }, 150);
        });

        // Start from another role's permissions
        $form.find('#copyFromRole').on('change', function () {
            var $select = $(this);
            var $option = $select.find('option:selected');
            if (!$select.val()) {
                return;
            }

            var ids = ($option.data('permissions') || []).map(Number);
            var apply = function () {
                $perms.each(function () {
                    this.checked = ids.indexOf(Number(this.value)) !== -1;
                });
                refresh();
                markDirty();
                toastr.success($perms.filter(':checked').length + ' permissions copied from "' + $option.text() + '"');
                $select.val('');
            };

            if (!$perms.filter(':checked').length) {
                apply();
                return;
            }

            confirmAction({
                title: String($form.data('confirm-copy')).replace(':role', $option.text()),
                confirm: 'Yes, replace',
                danger: false,
            }).then(function (ok) {
                if (ok) {
                    apply();
                } else {
                    $select.val('');
                }
            });
        });

        function setSaving(saving) {
            $form.find('button[type="submit"]').prop('disabled', saving);
            $form.find('.js-submit-label').toggleClass('hidden', saving).toggleClass('inline-flex', !saving);
            $form.find('.js-submit-loading').toggleClass('hidden', !saving).toggleClass('inline-flex', saving);
        }

        function clearErrors() {
            $form.find('.is-invalid').removeClass('is-invalid');
            $form.find('[data-error-for]').text('');
            $form.find('[data-error-alert]').addClass('hidden').text('');
        }

        function showErrors(errors) {
            $.each(errors, function (field, messages) {
                var key = field.split('.')[0];
                $form.find('[data-error-for="' + key + '"]').text(messages[0]);
                $form.find('[data-error-alert="' + key + '"]').text(messages[0]).removeClass('hidden');
                $form.find('[name="' + key + '"]').addClass('is-invalid');
            });
        }

        $form.on('submit', function (e) {
            e.preventDefault();
            clearErrors();

            if (!$.trim($form.find('[name="name"]').val())) {
                showErrors({ name: [$form.data('error-name')] });
                $form.find('[name="name"]').trigger('focus');
                return;
            }
            if (!$perms.filter(':checked').length) {
                showErrors({ permission: [$form.data('error-empty')] });
                toastr.error($form.data('error-empty'));
                return;
            }

            setSaving(true);
            $.ajax({
                url: $form.attr('action'),
                type: 'POST',
                data: $form.serialize(),
                dataType: 'json',
                headers: { Accept: 'application/json' },
            }).done(function (response) {
                isDirty = false;
                toastr.success(response.message);
                if (inModal) {
                    Modal.close($form.closest('[data-modal]')[0]);
                    $('#role-table').DataTable().ajax.reload(null, false);
                } else {
                    window.location.href = response.redirect;
                }
            }).fail(function (xhr) {
                if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                    showErrors(xhr.responseJSON.errors);
                } else {
                    toastr.error((xhr.responseJSON && xhr.responseJSON.message) || 'Something went wrong!');
                }
            }).always(function () {
                setSaving(false);
            });
        });

        // Warn before throwing away unsaved changes
        $form.on('input', 'input[type="text"]', markDirty);
        if (inModal) {
            // roleList.js asks before closing the modal while there are unsaved changes.
            $form.data('isDirty', function () {
                return isDirty;
            });
        } else {
            $(window).on('beforeunload', function (e) {
                if (isDirty) {
                    e.preventDefault();
                    return '';
                }
            });
        }

        refresh();
    }

    $(function () {
        init($('#roleForm'));
    });

    return { init: init };
})(jQuery);
