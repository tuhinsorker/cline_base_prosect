<?php

namespace Modules\UserManagement\Http\DataTables;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;
use Modules\UserManagement\Support\TableUi;
use Modules\UserManagement\Support\ProtectedRoles;

class UserListDataTable extends DataTable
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
            ->addColumn('user_role', function ($data) {
                $role = '';
                foreach ($data->userRole as $key => $value) {
                    $role .= TableUi::badge($value->name, 'brand', 'me-1');
                }
                return $role;
            })
            ->addColumn('image', function ($data) {
                if (!empty($data->profile_image)) {
                    return TableUi::avatar(asset('public/storage/' . $data->profile_image), $data->full_name);
                } else {
                    $image = '';
                    return $image;
                }
            })
            ->addColumn('created_at', function ($data) {
                $created_at = date('d M Y h:i A', strtotime($data->created_at));
                return $created_at;
            })
            ->addColumn('status', function ($data) {
                $status = '';
                if ($data->is_active == 1) {
                    $status .= TableUi::badge(__('language.active'), 'success');
                } else {
                    $status .= TableUi::badge(__('language.inactive'), 'error');
                }
                return $status;
            })

            ->addColumn('action', function ($data) {
                $button = '';
                // Only a Super Admin may change another Super Admin.
                if (!ProtectedRoles::canManageUser($data)) {
                    return $button;
                }
                if (auth()->user()?->can('update_user_list')) {
                    $button .= TableUi::action('edit', __('language.edit'), 'soft-primary', ['onclick' => 'detailsView(' . $data->id . ')', 'id' => 'detailsView-' . $data->id, 'data-url' => route('role.user.edit', $data->id)]);
                }

                if ($data->id !== auth()->id() && auth()->user()?->can('delete_user_list')) {
                    $button .= TableUi::action('trash', __('language.delete'), 'soft-danger', ['onclick' => 'deleteUser(' . $data->id . ')', 'id' => 'deleteUser' . $data->id, 'data-user_delete_url' => route('role.user.delete')]);
                }
                return TableUi::actions($button);
            })

            ->rawColumns(['user_role', 'image', 'status', 'action']);
    }

    /**
     * Get query source of dataTable.
     */
    public function query(User $model): QueryBuilder
    {
        return $model->newQuery()
            ->with('userRole')
            ->whereIn('user_type_id', [1, 2])
            ->orderBy('id', orderByData($this->request->get('order')));
    }

    /**
     * Optional method if you want to use html builder.
     *
     * @return \Yajra\DataTables\Html\Builder
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('user-table')
            ->setTableAttribute('class', 'table w-full')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->parameters([
                'scrollX' => true,
                'autoWidth' => false,
            ])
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
            Column::make('full_name')
                ->title(__('language.name'))
                ->searchable(true),
            Column::make('email')
                ->title(__('language.email'))
                ->searchable(true),
            // Column::make('contact_no')
            //     ->title(__('language.mobile'))
            // ->searchable(true),
            Column::make('user_role')
                ->title(__('language.role'))
                ->searchable(true),
            Column::make('image')
                ->addClass('text-center')
                ->title(__('language.image'))
                ->searchable(false),
            Column::make('created_at')
                ->title(__('language.created_date'))
                ->searchable(false),
            Column::make('status')
                ->title(__('language.status'))
                ->searchable(false),
            Column::make('action')
                ->width(70)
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
