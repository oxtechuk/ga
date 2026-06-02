<?php

namespace App\Http\Controllers\CRM;

use App\Http\Controllers\Controller;
use App\Models\Task;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->get('status');
        $tasks = Task::with(['assignedTo', 'createdBy'])
            ->when($status, fn($q) => $q->where('status', $status))
            ->orderByRaw("FIELD(priority, 'high', 'medium', 'low')")
            ->latest()
            ->paginate(20);

        $employees = Employee::where('is_active', true)->get();

        $counts = [
            'new'         => Task::where('status', 'new')->count(),
            'in_progress' => Task::where('status', 'in_progress')->count(),
            'done'        => Task::where('status', 'done')->count(),
            'total'       => Task::count(),
        ];

        return view('crm.tasks.index', compact('tasks', 'employees', 'counts', 'status'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'status'      => 'required|in:new,in_progress,done',
            'priority'    => 'required|in:low,medium,high',
            'assigned_to' => 'nullable|exists:employees,id',
            'due_date'    => 'nullable|date',
        ]);

        $data['created_by'] = Auth::guard('employee')->id();

        Task::create($data);

        return back()->with('success', 'تم إضافة المهمة بنجاح');
    }

    public function toggle(Task $task)
    {
        $next = match($task->status) {
            'new'         => 'in_progress',
            'in_progress' => 'done',
            'done'        => 'new',
            default       => 'new',
        };
        $task->update(['status' => $next]);
        return back()->with('success', 'تم تحديث حالة المهمة');
    }

    public function destroy(Task $task)
    {
        $task->delete();
        return back()->with('success', 'تم حذف المهمة');
    }
}
