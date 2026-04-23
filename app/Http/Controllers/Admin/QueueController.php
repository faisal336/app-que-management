<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\DataTables\QueueDataTable;
use App\Services\QueueManagementService;
use App\Models\Queue;
use App\Models\Branch;
use App\Models\User;
use App\Models\Customer;
use Illuminate\Http\Request;

class QueueController extends Controller
{
    public function __construct(private QueueManagementService $queueService) {}

    public function index(QueueDataTable $dataTable)
    {
        $branches = Branch::active()->get();
        $staff = User::staff()->active()->get();
        $branchId = auth()->user()->branch_id ?? $branches->first()?->id;
        $stats = $branchId ? $this->queueService->getBranchQueueStats($branchId) : [];

        return $dataTable->render('admin.queue.index', compact('branches', 'staff', 'stats'));
    }

    public function display(Branch $branch)
    {
        $queues = Queue::where('branch_id', $branch->id)
            ->where('queue_date', now()->toDateString())
            ->whereIn('status', ['waiting', 'serving'])
            ->orderBy('status', 'desc')
            ->orderBy('queue_number')
            ->with(['customer', 'staff'])
            ->get();

        $stats = $this->queueService->getBranchQueueStats($branch->id);

        return view('admin.queue.display', compact('branch', 'queues', 'stats'));
    }

    public function addWalkIn(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'branch_id' => 'required|exists:branches,id',
            'staff_id' => 'nullable|exists:users,id',
        ]);

        $queue = $this->queueService->addWalkIn($request->only(['customer_id', 'branch_id', 'staff_id', 'notes']));

        return back()->with('success', "Added to queue. Queue number: #{$queue->queue_number}");
    }

    public function action(Queue $queue, string $action)
    {
        match ($action) {
            'serve' => $this->queueService->callNext($queue->branch_id, $queue->staff_id),
            'complete' => $this->queueService->completeService($queue),
            'skip' => $this->queueService->skipCustomer($queue),
            'cancel' => $this->queueService->cancelQueue($queue),
            default => abort(400, 'Invalid action'),
        };

        return response()->json(['success' => true, 'message' => ucfirst($action) . ' action completed.']);
    }

    public function callNext(Request $request)
    {
        $queue = $this->queueService->callNext(
            $request->branch_id,
            $request->staff_id
        );

        if ($queue) {
            return response()->json(['success' => true, 'queue' => $queue->load('customer')]);
        }

        return response()->json(['success' => false, 'message' => 'No customers waiting in queue.']);
    }
}