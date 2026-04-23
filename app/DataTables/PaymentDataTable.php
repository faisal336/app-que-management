<?php

namespace App\DataTables;

use App\Models\Payment;
use Illuminate\Database\Eloquent\Builder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Services\DataTable;

class PaymentDataTable extends DataTable
{
    public function dataTable(Builder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addColumn('customer_name', fn($row) => $row->customer?->name ?? 'N/A')
            ->addColumn('staff_name', fn($row) => $row->staff?->name ?? 'N/A')
            ->addColumn('branch_name', fn($row) => $row->branch?->name ?? 'N/A')
            ->addColumn('service_names', function ($row) {
                return $row->appointment?->services?->pluck('name')->implode(', ') ?? 'N/A';
            })
            ->addColumn('formatted_amount', fn($row) => '$' . number_format($row->total_amount, 2))
            ->addColumn('status_badge', fn($row) => '<span class="badge bg-' . $row->status_badge . '">' . ucfirst($row->payment_status) . '</span>')
            ->addColumn('payment_date', fn($row) => $row->paid_at?->format('M d, Y H:i') ?? 'Unpaid')
            ->addColumn('action', function ($row) {
                return '<div class="btn-group btn-group-sm">
                    <a href="' . route('admin.payments.show', $row) . '" class="btn btn-info"><i class="bi bi-eye"></i></a>
                    <a href="' . route('admin.payments.invoice', $row) . '" class="btn btn-warning"><i class="bi bi-receipt"></i></a>
                </div>';
            })
            ->rawColumns(['status_badge', 'action']);
    }

    public function query(Payment $model): Builder
    {
        $query = $model->newQuery()->with(['customer', 'staff', 'branch', 'appointment.services']);

        if ($branchId = request('branch_id')) {
            $query->where('branch_id', $branchId);
        }
        if ($staffId = request('staff_id')) {
            $query->where('staff_id', $staffId);
        }
        if ($status = request('payment_status')) {
            $query->where('payment_status', $status);
        }
        if ($dateFrom = request('date_from')) {
            $query->whereDate('paid_at', '>=', $dateFrom);
        }
        if ($dateTo = request('date_to')) {
            $query->whereDate('paid_at', '<=', $dateTo);
        }

        if (auth()->check() && !auth()->user()->isSuperAdmin() && auth()->user()->branch_id) {
            $query->where('branch_id', auth()->user()->branch_id);
        }

        return $query;
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('payments-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->dom('Bfrtip')
            ->orderBy(6, 'desc')
            ->buttons([
                Button::make('excel')->text('<i class="bi bi-file-earmark-excel"></i> Excel'),
                Button::make('csv')->text('<i class="bi bi-filetype-csv"></i> CSV'),
                Button::make('pdf')->text('<i class="bi bi-file-earmark-pdf"></i> PDF'),
                Button::make('print')->text('<i class="bi bi-printer"></i> Print'),
                Button::make('colvis')->text('<i class="bi bi-columns-gap"></i> Columns'),
            ])
            ->parameters(['responsive' => true, 'autoWidth' => false]);
    }

    protected function getColumns(): array
    {
        return [
            Column::make('invoice_number')->title('Invoice ID'),
            Column::make('customer_name')->title('Customer')->orderable(false),
            Column::make('service_names')->title('Service')->orderable(false),
            Column::make('branch_name')->title('Branch')->orderable(false),
            Column::make('staff_name')->title('Staff')->orderable(false),
            Column::make('formatted_amount')->title('Amount'),
            Column::make('status_badge')->title('Status'),
            Column::make('payment_date')->title('Payment Date'),
            Column::computed('action')->title('Actions')->exportable(false)->printable(false)->width(100),
        ];
    }

    protected function filename(): string
    {
        return 'Payments_' . date('YmdHis');
    }
}