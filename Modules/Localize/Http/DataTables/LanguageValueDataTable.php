<?php

namespace Modules\Localize\Http\DataTables;

use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Modules\Localize\Entities\Langstrval;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;
use Yajra\DataTables\Html\Button;

class LanguageValueDataTable extends DataTable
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

            ->addColumn('language_phrase', function ($languageValue) {
                return $languageValue->langstring->key;
            })

            ->filterColumn('language_phrase', function ($query, $keyword) {
                $query->whereHas('langstring', function ($query) use ($keyword) {
                    $query->where('key', 'like', "%{$keyword}%");
                });
            })
            
            ->addColumn('value', function ($languageValue) {
                $input = '<input type="text" class="form-input h-10" name="lanstrvalue[]" value="'.e($languageValue->phrase_value).'">';
                $input .= '<input type="hidden" name="lanstrvalueid[]" value="'.$languageValue->id.'">';
                $input .= '<input type="hidden" name="localizeid[]" value="'.$languageValue->localize_id.'">';
                $input .= '<input type="hidden" name="langstringid[]" value="'.$languageValue->langstring_id.'">';
                $input .= '<input type="hidden" id="lanfolder" name="lanfolder" value="'.$languageValue->language->value.'">';
                return $input;
            })

            ->filterColumn('value', function ($query, $keyword) {
                $query->where('phrase_value', 'like', "%{$keyword}%");
            })

            ->rawColumns(['language_phrase', 'value']);

    }

    /**
     * Get query source of dataTable.
     */
    public function query(Langstrval $model)
    {
        return $model->newQuery()
            ->with(['language', 'langstring'])
            ->where('localize_id', $this->id)
            ->latest();

    }

    /**
     * Optional method if you want to use html builder.
     *
     * @return \Yajra\DataTables\Html\Builder
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('language-value-table')
            ->setTableAttribute('class', 'table w-full')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->lengthMenu([[10, 25, 50, 100, -1], [10, 25, 50, 100, 'All']])
            ->selectStyleSingle()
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
            //addIndexColumn is added here
            Column::make('DT_RowIndex')
                ->title(__('language.sl'))
                ->addClass('w-16')
                ->searchable(false)
                ->orderable(false)
                ->width(10),

            Column::make('language_phrase')
                ->title(__('language.language_phrase'))
                ->searchable(true),
            Column::make('value')
                ->title(__('language.value'))
                ->searchable(true),
        ];
    }

    /**
     * Get filename for export.
     *
     * @return string
     */
    protected function filename(): string
    {
        return 'Language-Value-' . date('YmdHis');
    }

}
