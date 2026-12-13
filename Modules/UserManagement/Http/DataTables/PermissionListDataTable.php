<?php

namespace Modules\UserManagement\Http\DataTables;

use Yajra\DataTables\Html\Column;
use Spatie\Permission\Models\Role;
use Yajra\DataTables\EloquentDataTable;
use Modules\UserManagement\Entities\PerMenu;
use Spatie\Permission\Models\Permission;
use Modules\UserManagement\Entities\Permission as OurPermission;
use Yajra\DataTables\Services\DataTable;
use Modules\UserManagement\Support\TableUi;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;

class PermissionListDataTable extends DataTable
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
                // Show the translated label when there is one, otherwise the permission's own name.
                return \Illuminate\Support\Facades\Lang::has('language.' . $data->name) ? __('language.' . $data->name) : $data->name; // escaped by DataTables
            })
            ->addColumn('parent_menu_name', function ($data) {
                return  __('language.' . $data?->perMenu?->menu_name);
            })

            ->addColumn('action', function ($data) {

                $button = '';

                if (auth()->user()?->can('delete_permission_list')) {
                    $button .= TableUi::action('trash', __('language.delete'), 'soft-danger', ['onclick' => 'deletePermission(' . $data->id . ')', 'id' => 'deletePermission' . $data->id, 'data-permission_delete_url' => route('role.permission.delete')]);
                }
                return TableUi::actions($button);

            })

            ->rawColumns(['parent_menu_name', 'action']);

    }

    /**
     * Get query source of dataTable.
     */
    public function query(OurPermission $model): QueryBuilder
    {
        return $model->newQuery()->orderBy('id', orderByData($this->request->get('order')));
    }

    /**
     * Optional method if you want to use html builder.
     *
     * @return \Yajra\DataTables\Html\Builder
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('permission-table')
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
                ->title(__('language.permission_name'))
                ->searchable(true),
            Column::make('parent_menu_name')
                ->title(__('language.menu_name'))
                ->searchable(true),
            Column::make('action')
                ->width(80)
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
