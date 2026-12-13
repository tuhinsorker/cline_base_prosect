<?php

namespace Modules\UserManagement\Http\DataTables;

use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Modules\UserManagement\Support\ProtectedRoles;
use Yajra\DataTables\Services\DataTable;
use Modules\UserManagement\Support\TableUi;

class RoleListDataTable extends DataTable
{
    /**
     * Build DataTable class.
     *
     * @param QueryBuilder $query Results from query() method.
     * @return \Yajra\DataTables\EloquentDataTable
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addIndexColumn()

            ->editColumn('name', function ($data) {
                $name = '<span class="font-medium text-foreground">' . e($data->name) . '</span>';
                if (ProtectedRoles::contains($data->name)) {
                    $name .= ' <span class="badge badge-gray ms-1" title="' . e(__('language.system_role_hint')) . '">' . TableUi::icon('lock', 'size-3') . e(__('language.system')) . '</span>';
                }
                return $name;
            })

            ->editColumn('permissions_count', function ($data) {
                if ($data->name === ProtectedRoles::SUPER_ADMIN) {
                    return TableUi::badge(__('language.all_permissions'), 'success');
                }
                return TableUi::badge((string) $data->permissions_count);
            })

            ->editColumn('users_count', fn ($data) => TableUi::badge((string) $data->users_count))

            ->addColumn('action', function ($data) {

                $button = '';
                if ($data->name !== ProtectedRoles::SUPER_ADMIN && auth()->user()?->can('update_role_list')) {
                    $button .= TableUi::action('edit', __('language.edit'), 'soft-primary', ['href' => route('role.edit', $data->id), 'class' => 'js-role-modal']);
                }
                if (!ProtectedRoles::contains($data->name) && auth()->user()?->can('delete_role_list')) {
                    if ($data->users_count > 0) {
                        // Wrapped so the tooltip still shows on a disabled button.
                        $button .= '<span class="inline-flex" title="' . e(__('language.role_has_users', ['count' => $data->users_count])) . '">' . TableUi::action('trash', __('language.delete'), 'soft-danger', ['class' => 'pointer-events-none opacity-50'], true) . '</span>';
                    } else {
                        $button .= TableUi::action('trash', __('language.delete'), 'soft-danger', ['onclick' => 'deleteRole(' . $data->id . ')', 'id' => 'deleteRole' . $data->id, 'data-role_delete_url' => route('role.delete'), 'data-role_name' => $data->name]);
                    }
                }
                return TableUi::actions($button);

            })

            ->rawColumns(['name', 'permissions_count', 'users_count', 'action']);

    }

    /**
     * Get query source of dataTable.
     */
    public function query(Role $model): QueryBuilder
    {
        return $model->newQuery()->withCount(['users', 'permissions']);
    }

    /**
     * Optional method if you want to use html builder.
     *
     * @return \Yajra\DataTables\Html\Builder
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('role-table')
            ->setTableAttribute('class', 'table w-full')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->selectStyleSingle()
            ->lengthMenu([[10, 25, 50, 100, -1], [10, 25, 50, 100, 'All']])
            ->buttons([]);
    }

    /**
     * Get the dataTable columns definition.
     *
     * @return array
     */
    public function getColumns(): array
    {
        return [

            Column::make('DT_RowIndex')
                ->width(10)
                ->title(__('language.sl'))
                ->addClass('text-center')
                ->searchable(false)
                ->orderable(false),
            Column::make('name')
                ->title(__('language.name'))
                ->searchable(true),
                
            Column::make('description')
                ->title(__('language.description'))
                ->searchable(true),

            Column::make('users_count')
                ->title(__('language.users'))
                ->addClass('text-center')
                ->searchable(false),

            Column::make('permissions_count')
                ->title(__('language.permissions'))
                ->addClass('text-center')
                ->searchable(false),

            Column::make('action')
                ->width(90)
                ->title(__('language.action'))
                ->searchable(false)
                ->printable(false)
                ->exportable(false),
        ];
    }

    /**
     * Get filename for export.
     *
     * @return string
     */
    protected function filename(): string
    {
        return 'roles-' . date('YmdHis');
    }
}
