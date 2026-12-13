<?php

namespace Modules\UserManagement\Http\DataTables;

use Yajra\DataTables\Html\Column;
use Spatie\Permission\Models\Role;
use Yajra\DataTables\EloquentDataTable;
use Modules\UserManagement\Entities\PerMenu;
use Spatie\Permission\Models\Permission;
use Yajra\DataTables\Services\DataTable;
use Modules\UserManagement\Support\TableUi;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;

class MenuListDataTable extends DataTable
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
            ->addColumn('parent_menu_name', function ($data) {
                return  empty(parentMenu($data->parentmenu_id)) ? "" : __('language.'.parentMenu($data->parentmenu_id));
            })

            ->addColumn('action', function ($data) {

                $button = '';
                if (auth()->user()?->can('update_menu_list')) {
                    $button .= TableUi::action('edit', __('language.edit'), 'soft-primary', ['onclick' => 'detailsView(' . $data->id . ')', 'id' => 'detailsView-' . $data->id, 'data-url' => route('role.menu.edit', $data->id)]);
                }

                if (auth()->user()?->can('delete_menu_list')) {
                    $button .= TableUi::action('trash', __('language.delete'), 'soft-danger', ['onclick' => 'deleteMenu(' . $data->id . ')', 'id' => 'deleteMenu' . $data->id, 'data-menu_delete_url' => route('role.menu.delete')]);
                }
                return TableUi::actions($button);

            })

            ->rawColumns(['parent_menu_name','status', 'action']);

    }

    /**
     * Get query source of dataTable.
     */
    public function query(PerMenu $model): QueryBuilder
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
            ->setTableId('menu-table')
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
            Column::make('menu_name')
                ->title(__('language.menu_name'))
                ->searchable(true),
            Column::make('parent_menu_name')
                ->title(__('language.parent_menu'))
                ->searchable(true),
            Column::make('lable')
                ->title(__('language.label'))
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
