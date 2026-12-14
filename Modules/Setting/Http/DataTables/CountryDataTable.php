<?php

namespace Modules\Setting\Http\DataTables;

use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Modules\Setting\Entities\Country;
use Modules\UserManagement\Support\TableUi;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

/** Countries list (Settings → Countries): server-side search, sort and paging. */
class CountryDataTable extends DataTable
{
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        $user = auth()->user();
        $canEdit = $user->can('update_country');
        $canDelete = $user->can('delete_country');

        return (new EloquentDataTable($query))
            ->addIndexColumn()
            ->editColumn('country_code', fn (Country $c) => $c->country_code ?: '—')
            ->editColumn('is_active', fn (Country $c) => $c->is_active
                ? TableUi::badge(__('language.active'), 'success')
                : TableUi::badge(__('language.inactive'), 'error'))
            ->addColumn('action', function (Country $c) use ($canEdit, $canDelete) {
                $buttons = '';
                if ($canEdit) {
                    $buttons .= TableUi::action('edit', __('language.edit'), 'soft-primary', [
                        'class' => 'js-country-edit',
                        'data-url' => route('countries.update', $c->uuid),
                        'data-name' => $c->country_name,
                        'data-code' => $c->country_code ?? '',
                        'data-active' => (int) $c->is_active,
                    ]);
                }
                if ($canDelete) {
                    $buttons .= TableUi::action('trash', __('language.delete'), 'soft-danger', [
                        'class' => 'js-country-delete',
                        'data-url' => route('countries.destroy', $c->uuid),
                    ]);
                }

                return TableUi::actions($buttons);
            })
            ->rawColumns(['is_active', 'action']);
    }

    public function query(Country $model): QueryBuilder
    {
        return $model->newQuery()->select(['id', 'uuid', 'country_name', 'country_code', 'is_active']);
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('country-table')
            ->setTableAttribute('class', 'table w-full')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->orderBy(1, 'asc')
            ->parameters([
                'scrollX' => true,
                'autoWidth' => false,
            ])
            ->lengthMenu([[10, 25, 50, 100, -1], [10, 25, 50, 100, 'All']]);
    }

    public function getColumns(): array
    {
        return [
            Column::make('DT_RowIndex')
                ->title(__('language.sl'))
                ->width(60)
                ->searchable(false)
                ->orderable(false),
            Column::make('country_name')
                ->title(__('language.country_name')),
            Column::make('country_code')
                ->title(__('language.country_code')),
            Column::make('is_active')
                ->title(__('language.status'))
                ->searchable(false),
            Column::computed('action')
                ->title(__('language.action'))
                ->width(90)
                ->exportable(false)
                ->printable(false),
        ];
    }

    protected function filename(): string
    {
        return 'countries-' . date('YmdHis');
    }
}
