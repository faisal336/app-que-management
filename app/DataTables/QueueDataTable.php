<?php

namespace App\DataTables;

use App\Models\Queue;
use Illuminate\Database\Eloquent\Builder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Services\DataTable;

class QueueDataTable extends DataTable
{
    public function dataTable(Builder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addColumn('customer_name', fn($row) => $row->customer?->name ?? 'N/A')
            ->addColumn('staff_name', fn($row) => $row->staff?->name ?? 'Unassigned')
            ->addColumn('branch_name', fn($row) => $row->branch?->name ?? 'N/A')
            ->addColumn('status_badge', fn($row) => '<span class="badge bg-' . $row->status_badge . '">' . ucfirst($row->status) . '</span>')
            ->addColumn('appointment_time', fn($row) => $row->appointment ? $row->appointment->start_time : 'Walk-in')
            ->addColumn('wait_time', fn($row) => $row->wait_time)
            ->addColumn('action', function ($row) {
                $buttons = '<div class="btn-group btn-group-sm">';
                if ($row->status === 'waiting') {
                    $buttons .= '<button class="btn btn-success btn-queue-action" data-action="serve" data-id="' . $row->id . '"><i class="bi bi-play-fill"></i></button>';
                    $buttons .= '<button class="btn btn-warning btn-queue-action" data-action="skip" data-id="' . $row->id . '"><i class="bi bi-skip-forward"></i></button>';
                }
                if ($row->status === 'serving') {
                    $buttons .= '<button class="btn btn-success btn-queue-action" data-action="complete" data-id="' . $row->id . '"><i class="bi bi-check-lg"></i></button>';
                }
                $buttons .= '<button class="btn btn-danger btn-queue-action" data-action="cancel" data-id="' . $row->id . '"><i class="bi bi-x-lg"></i></button>';
                $buttons .= '</div>';
                return $buttons;
            })
            ->rawColumns(['status_badge', 'action']);
    }

    public function query(Queue $model): Builder
    {
        $query = $model->newQuery()
            ->with(['customer', 'staff', 'branch', 'appointment'])
            ->where('queue_date', now()->toDateString());

        if ($branchId = request('branch_id')) {
            $query->where('branch_id', $branchId);
        }
        if ($staffId = request('staff_id')) {
            $query->where('staff_id', $staffId);
        }
        if ($status = request('status')) {
            $query->where('status', $status);
        }

        if (auth()->check() && !auth()->user()->isSuperAdmin() && auth()->user()->branch_id) {
            $query->where('branch_id', auth()->user()->branch_id);
        }

        return $query->orderBy('queue_number');
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('queue-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->dom('Bfrtip')
            ->orderBy(0, 'asc')
            ->buttons([
                Button::make('csv')->text('<i class="bi bi-filetype-csv"></i> CSV'),
                Button::make('excel')->text('<i class="bi bi-file-earmark-excel"></i> Excel'),
                Button::make('colvis')->text('<i class="bi bi-columns-gap"></i> Columns'),
            ])
            ->parameters(['responsive' => true, 'autoWidth' => false]);
    }

    protected function getColumns(): array
    {
        return [
            Column::make('queue_number')->title('#'),
            Column::make('customer_name')->title('Customer')->orderable(false),
            Column::make('staff_name')->title('Staff')->orderable(false),
            Column::make('branch_name')->title('Branch')->orderable(false),
            Column::make('status_badge')->title('Status'),
            Column::make('appointment_time')->title('Appt. Time'),
            Column::make('wait_time')->title('Wait Time'),
            Column::computed('action')->title('Actions')->exportable(false)->printable(false)->width(140),
        ];
    }

    protected function filename(): string
    {
        return 'Queue_' . date('YmdHis');
    }
}