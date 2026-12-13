<?php

namespace Modules\Setting\Http\DataTables;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Modules\Setting\Entities\ActivityLog;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class ActivityLogDataTable extends DataTable
{
    /** Never shown in the change list, whatever model they come from. */
    private const HIDDEN_FIELDS = ['password', 'remember_token', 'api_token', 'token', 'secret', 'store_password', 'api_key'];

    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        $canDelete = auth()->user()->can('delete_activity_log');

        return (new EloquentDataTable($query))
            ->addIndexColumn()

            ->addColumn('checkbox', fn($row) => '<input type="checkbox" class="checkbox form-check" onclick="singleProductSelect()" data-id="' . $row->id . '">')

            ->editColumn('created_at', fn($row) => $row->created_at ? Carbon::parse($row->created_at)->format('d M Y, h:i A') : '-')

            ->editColumn('event', function ($row) {
                $class = ['created' => 'success', 'updated' => 'brand', 'deleted' => 'error'][$row->event] ?? 'gray';

                return '<span class="badge badge-' . $class . '">' . e(ucfirst($row->event ?: 'other')) . '</span>';
            })

            // What it was done to: the kind of record and its id
            ->addColumn('subject', fn($row) => $row->subject_type ? class_basename($row->subject_type) . ' #' . $row->subject_id : '-')

            // A log written by the system, or by a user since deleted, has no user to show
            ->addColumn('done_by', fn($row) => $row->user?->full_name ?? ($row->causer_id ? __('Deleted user') . ' #' . $row->causer_id : __('System')))

            ->addColumn('changes', fn($row) => $this->changes($row))

            ->addColumn('action', function ($row) use ($canDelete) {
                if (!$canDelete) {
                    return '';
                }

                return '<a href="javascript:void(0)" class="btn btn-soft-danger btn-sm btn-icon delete-log" title="' . e(__('Delete')) . '" data-route="' . route('activity_log_destroy', $row->id) . '"><svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg></a>';
            })

            ->filterColumn('done_by', fn($query, $keyword) => $query->whereHas('user', fn($q) => $q->where('full_name', 'like', "%{$keyword}%")))
            ->filterColumn('created_at', fn($query, $keyword) => $query->where('activity_log.created_at', 'like', "%{$keyword}%"))
            ->filterColumn('subject', fn($query, $keyword) => $query->where('activity_log.subject_type', 'like', "%{$keyword}%"))

            ->rawColumns(['checkbox', 'event', 'changes', 'action']);
    }

    /** Which fields changed, as a small table that opens on click. */
    private function changes($row): string
    {
        $properties = is_array($row->properties) ? $row->properties : json_decode((string) $row->properties, true);
        $new = $properties['attributes'] ?? [];
        $old = $properties['old'] ?? [];

        $fields = array_values(array_filter(array_unique(array_merge(array_keys($new), array_keys($old))), function ($field) use ($new, $old) {
            if (in_array($field, self::HIDDEN_FIELDS, true) || in_array($field, ['updated_at', 'created_at'], true)) {
                return false;
            }

            // For an update only what actually changed; for a create or delete every value
            return !array_key_exists($field, $old) || !array_key_exists($field, $new) || $old[$field] != $new[$field];
        }));

        if ($fields === []) {
            return '<span class="text-gray-400">-</span>';
        }

        $show = fn($value) => e(is_scalar($value) || $value === null ? \Illuminate\Support\Str::limit((string) ($value ?? 'empty'), 60) : json_encode($value));
        $rows = '';
        foreach ($fields as $field) {
            $rows .= '<tr><td class="text-muted-foreground">' . e($field) . '</td>'
                . ($old ? '<td>' . $show($old[$field] ?? null) . '</td>' : '')
                . '<td>' . $show($new[$field] ?? null) . '</td></tr>';
        }
        $head = '<tr><th>' . e(__('Field')) . '</th>' . ($old ? '<th>' . e(__('Before')) . '</th>' : '') . '<th>' . e(__($old ? 'After' : 'Value')) . '</th></tr>';

        return '<details class="log-changes"><summary class="font-medium font-medium text-foreground underline-offset-4 hover:underline">' . count($fields) . ' ' . e(__(count($fields) === 1 ? 'field' : 'fields')) . '</summary>'
            . '<table class="mt-2 w-full text-xs [&_td]:border-t [&_td]:border-gray-100 [&_td]:px-2 [&_td]:py-1 [&_th]:px-2 [&_th]:py-1 [&_th]:text-left [&_th]:font-medium [&_th]:text-gray-500 dark:[&_td]:border-gray-800 dark:[&_th]:text-gray-400"><thead>' . $head . '</thead><tbody>' . $rows . '</tbody></table></details>';
    }

    public function query(ActivityLog $model): QueryBuilder
    {
        $userId = $this->request->get('user_name');
        $logDate = $this->request->get('log_date');
        $event = $this->request->get('event');

        return $model->newQuery()
            ->with('user')
            ->when($userId, fn($query) => $query->where('activity_log.causer_id', $userId))
            ->when($event, fn($query) => $query->where('activity_log.event', $event))
            ->when($logDate, function ($query) use ($logDate) {
                // "2026-10-01 - 2026-10-29": split on the spaced dash, the dates have dashes of their own
                $dates = array_map('trim', explode(' - ', $logDate));
                if (count($dates) === 2 && strtotime($dates[0]) && strtotime($dates[1])) {
                    $query->whereBetween('activity_log.created_at', [
                        date('Y-m-d 00:00:00', strtotime($dates[0])),
                        date('Y-m-d 23:59:59', strtotime($dates[1])),
                    ]);
                }
            })
            ->select('activity_log.*');
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('activity-log-table')
            ->setTableAttribute('class', 'table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->orderBy(auth()->user()->can('delete_activity_log') ? 2 : 1, 'desc') // the date column: newest first
            ->selectStyleSingle()
            ->lengthMenu([[10, 25, 50, 100], [10, 25, 50, 100]])
            ->buttons([]);
    }

    public function getColumns(): array
    {
        $columns = [
            Column::make('DT_RowIndex')->title('SL.')->addClass('text-center')->searchable(false)->orderable(false),
        ];

        if (auth()->user()->can('delete_activity_log')) {
            $columns[] = Column::computed('checkbox')
                ->title('<input type="checkbox" id="check_all" class="form-check" onclick="selectAll()" title="' . e(__('All')) . '">')
                ->addClass('text-center')->orderable(false)->exportable(false)->printable(false)->width(40);
        }

        return array_merge($columns, [
            Column::make('created_at')->title(__('language.date')),
            Column::make('log_name')->title(__('language.log_name')),
            Column::make('event')->title(__('Action')),
            Column::make('description')->title(__('language.description')),
            Column::make('subject')->title(__('Record'))->orderable(false),
            Column::make('done_by')->title(__('language.done_by'))->orderable(false),
            Column::make('changes')->title(__('Changes'))->orderable(false)->searchable(false),
            Column::make('action')->title('')->orderable(false)->searchable(false)->printable(false)->exportable(false),
        ]);
    }

    protected function filename(): string
    {
        return 'ActivityLog-' . date('YmdHis');
    }
}
