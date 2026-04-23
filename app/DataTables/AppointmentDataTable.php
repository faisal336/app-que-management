<?php

namespace App\DataTables;

use App\Models\Appointment;
use Illuminate\Database\Eloquent\Builder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Services\DataTable;

class AppointmentDataTable extends DataTable
{
    public function dataTable(Builder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addColumn('customer_name', fn($row) => $row->customer?->name ?? 'N/A')
            ->addColumn('staff_name', fn($row) => $row->staff?->name ?? 'Unassigned')
            ->addColumn('service_names', fn($row) => $row->services->pluck('name')->implode(', '))
            ->addColumn('branch_name', fn($row) => $row->branch?->name ?? 'N/A')
            ->addColumn('date_time', fn($row) => $row->appointment_date->format('M d, Y') . ' ' . $row->start_time)
            ->addColumn('status_badge', fn($row) => '<span class="badge bg-' . $row->status_badge . '">' . ucfirst($row->status) . '</span>')
            ->addColumn('payment_status', function ($row) {
                $payment = $row->payment;
                if (!$payment) return '<span class="badge bg-secondary">No Payment</span>';
                return '<span class="badge bg-' . $payment->status_badge . '">' . ucfirst($payment->payment_status) . '</span>';
            })
            ->addColumn('action', function ($row) {
                return '<div class="btn-group btn-group-sm">
                    <a href="' . route('admin.appointments.show', $row) . '" class="btn btn-info"><i class="bi bi-eye"></i></a>
                    <a href="' . route('admin.appointments.edit', $row) . '" class="btn btn-primary"><i class="bi bi-pencil"></i></a>
                    <button class="btn btn-danger btn-delete" data-url="' . route('admin.appointments.destroy', $row) . '"><i class="bi bi-trash"></i></button>
                </div>';
            })
            ->rawColumns(['status_badge', 'payment_status', 'action'])
            ->filterColumn('customer_name', function ($query, $keyword) {
                $query->whereHas('customer', fn($q) => $q->where('name', 'like', "%{$keyword}%"));
            })
            ->filterColumn('staff_name', function ($query, $keyword) {
                $query->whereHas('staff', fn($q) => $q->where('name', 'like', "%{$keyword}%"));
            });
    }

    public function query(Appointment $model): Builder
    {
        $query = $model->newQuery()->with(['customer', 'staff', 'branch', 'services', 'payment']);

        if ($branchId = request('branch_id')) {
            $query->where('branch_id', $branchId);
        }
        if ($staffId = request('staff_id')) {
            $query->where('staff_id', $staffId);
        }
        if ($status = request('status')) {
            $query->where('status', $status);
        }
        if ($dateFrom = request('date_from')) {
            $query->where('appointment_date', '>=', $dateFrom);
        }
        if ($dateTo = request('date_to')) {
            $query->where('appointment_date', '<=', $dateTo);
        }

        // Branch restriction for non-super-admin
        if (auth()->check() && !auth()->user()->isSuperAdmin() && auth()->user()->branch_id) {
            $query->where('branch_id', auth()->user()->branch_id);
        }

        return $query;
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('appointments-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->dom('Bfrtip')
            ->orderBy(5, 'desc')
            ->buttons([
                Button::make('excel')->text('<i class="bi bi-file-earmark-excel"></i> Excel'),
                Button::make('csv')->text('<i class="bi bi-filetype-csv"></i> CSV'),
                Button::make('pdf')->text('<i class="bi bi-file-earmark-pdf"></i> PDF'),
                Button::make('print')->text('<i class="bi bi-printer"></i> Print'),
                Button::make('colvis')->text('<i class="bi bi-columns-gap"></i> Columns'),
            ])
            ->parameters([
                'responsive' => true,
                'autoWidth' => false,
                'lengthMenu' => [[10, 25, 50, 100, -1], [10, 25, 50, 100, 'All']],
            ]);
    }

    protected function getColumns(): array
    {
        return [
            Column::make('appointment_number')->title('ID'),
            Column::make('customer_name')->title('Customer')->orderable(false),
            Column::make('staff_name')->title('Staff')->orderable(false),
            Column::make('service_names')->title('Services')->orderable(false),
            Column::make('branch_name')->title('Branch')->orderable(false),
            Column::make('date_time')->title('Date/Time'),
            Column::make('status_badge')->title('Status'),
            Column::make('payment_status')->title('Payment'),
            Column::computed('action')->title('Actions')->exportable(false)->printable(false)->width(120),
        ];
    }

    protected function filename(): string
    {
        return 'Appointments_' . date('YmdHis');
    }
}