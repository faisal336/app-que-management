<?php

namespace App\DataTables;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Services\DataTable;

class StaffDataTable extends DataTable
{
    public function dataTable(Builder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addColumn('branch_name', fn($row) => $row->branch?->name ?? 'N/A')
            ->addColumn('services_list', fn($row) => $row->staffServices->pluck('name')->implode(', ') ?: 'None')
            ->addColumn('total_appointments', fn($row) => $row->appointments_count ?? 0)
            ->addColumn('status_badge', fn($row) => $row->is_active
                ? '<span class="badge bg-success">Active</span>'
                : '<span class="badge bg-danger">Inactive</span>')
            ->addColumn('action', function ($row) {
                return '<div class="btn-group btn-group-sm">
                    <a href="' . route('admin.staff.show', $row) . '" class="btn btn-info"><i class="bi bi-eye"></i></a>
                    <a href="' . route('admin.staff.edit', $row) . '" class="btn btn-primary"><i class="bi bi-pencil"></i></a>
                    <button class="btn btn-danger btn-delete" data-url="' . route('admin.staff.destroy', $row) . '"><i class="bi bi-trash"></i></button>
                </div>';
            })
            ->rawColumns(['status_badge', 'action']);
    }

    public function query(User $model): Builder
    {
        $query = $model->newQuery()
            ->whereIn('role', ['staff', 'receptionist'])
            ->with(['branch', 'staffServices'])
            ->withCount('appointments');

        if ($branchId = request('branch_id')) {
            $query->where('branch_id', $branchId);
        }
        if ($role = request('role')) {
            $query->where('role', $role);
        }

        return $query;
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('staff-table')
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
            Column::make('email')->title('Email'),
            Column::make('role')->title('Role'),
            Column::make('branch_name')->title('Branch')->orderable(false),
            Column::make('services_list')->title('Services')->orderable(false),
            Column::make('total_appointments')->title('Appointments'),
            Column::make('status_badge')->title('Status'),
            Column::computed('action')->title('Actions')->exportable(false)->printable(false)->width(120),
        ];
    }

    protected function filename(): string
    {
        return 'Staff_' . date('YmdHis');
    }
}