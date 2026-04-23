<?php

namespace App\DataTables;

use App\Models\Customer;
use Illuminate\Database\Eloquent\Builder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Services\DataTable;

class CustomerDataTable extends DataTable
{
    public function dataTable(Builder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addColumn('total_appointments', fn($row) => $row->appointments_count ?? 0)
            ->addColumn('loyalty_badge', function ($row) {
                if (!$row->is_loyalty_member) return '<span class="badge bg-secondary">Non-member</span>';
                return '<span class="badge bg-warning text-dark">' . $row->loyalty_points . ' pts</span>';
            })
            ->addColumn('branch_name', fn($row) => $row->branch?->name ?? 'N/A')
            ->addColumn('action', function ($row) {
                return '<div class="btn-group btn-group-sm">
                    <a href="' . route('admin.customers.show', $row) . '" class="btn btn-info"><i class="bi bi-eye"></i></a>
                    <a href="' . route('admin.customers.edit', $row) . '" class="btn btn-primary"><i class="bi bi-pencil"></i></a>
                    <button class="btn btn-danger btn-delete" data-url="' . route('admin.customers.destroy', $row) . '"><i class="bi bi-trash"></i></button>
                </div>';
            })
            ->rawColumns(['loyalty_badge', 'action']);
    }

    public function query(Customer $model): Builder
    {
        $query = $model->newQuery()->with('branch')->withCount('appointments');

        if ($branchId = request('branch_id')) {
            $query->where('branch_id', $branchId);
        }
        if (request('loyalty') === 'yes') {
            $query->where('is_loyalty_member', true);
        }

        return $query;
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('customers-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->dom('Bfrtip')
            ->orderBy(0, 'asc')
            ->buttons([
                Button::make('excel')->text('<i class="bi bi-file-earmark-excel"></i> Excel'),
                Button::make('csv')->text('<i class="bi bi-filetype-csv"></i> CSV'),
                Button::make('pdf')->text('<i class="bi bi-file-earmark-pdf"></i> PDF'),
                Button::make('colvis')->text('<i class="bi bi-columns-gap"></i> Columns'),
            ])
            ->parameters(['responsive' => true, 'autoWidth' => false]);
    }

    protected function getColumns(): array
    {
        return [
            Column::make('name')->title('Name'),
            Column::make('phone')->title('Phone'),
            Column::make('email')->title('Email'),
            Column::make('branch_name')->title('Branch')->orderable(false),
            Column::make('loyalty_badge')->title('Loyalty Points'),
            Column::make('total_appointments')->title('Appointments'),
            Column::computed('action')->title('Actions')->exportable(false)->printable(false)->width(120),
        ];
    }

    protected function filename(): string
    {
        return 'Customers_' . date('YmdHis');
    }
}