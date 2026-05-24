<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Lead;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TaskController extends Controller
{
    /**
     * Display a listing of tasks
     */
    public function index(Request $request)
    {
        $query = Task::where('user_id', auth()->id())
            ->with('lead');

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        } else {
            // Show pending tasks by default
            $query->where('status', 'pending');
        }

        // Filter by priority
        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        // Filter by due date range
        if ($request->filled('due_date_from')) {
            $query->where('due_date', '>=', $request->due_date_from);
        }

        if ($request->filled('due_date_to')) {
            $query->where('due_date', '<=', $request->due_date_to);
        }

        // Sorting
        $sortBy = $request->input('sort_by', 'due_date');
        $sortOrder = $request->input('sort_order', 'asc');
        $query->orderBy($sortBy, $sortOrder);

        $tasks = $query->paginate(15);

        // Statistics
        $stats = [
            'total' => Task::where('user_id', auth()->id())->count(),
            'pending' => Task::where('user_id', auth()->id())->where('status', 'pending')->count(),
            'completed' => Task::where('user_id', auth()->id())->where('status', 'completed')->count(),
            'overdue' => Task::where('user_id', auth()->id())
                ->where('status', 'pending')
                ->where('due_date', '<', now())
                ->count(),
            'high_priority' => Task::where('user_id', auth()->id())
                ->where('priority', 'high')
                ->where('status', 'pending')
                ->count()
        ];

        // Get leads for task assignment
        $leads = Lead::where('user_id', auth()->id())
            ->where('status', '!=', 'closed')
            ->get(['id', 'buyer_name', 'property_id']);

        // Get upcoming tasks for calendar
        $upcomingTasks = Task::where('user_id', auth()->id())
            ->where('status', 'pending')
            ->whereBetween('due_date', [now(), now()->addDays(7)])
            ->orderBy('due_date')
            ->get();

        if ($request->ajax()) {
            return response()->json([
                'tasks' => $tasks,
                'stats' => $stats,
                'upcoming_tasks' => $upcomingTasks
            ]);
        }

        return view('dashboard.tasks', compact('tasks', 'stats', 'leads', 'upcomingTasks'));
    }

    /**
     * Store a newly created task
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'required|date|after_or_equal:today',
            'priority' => 'required|in:low,medium,high',
            'lead_id' => 'nullable|exists:leads,id'
        ]);

        DB::beginTransaction();
        try {
            $task = Task::create([
                'user_id' => auth()->id(),
                'title' => $validated['title'],
                'description' => $validated['description'],
                'due_date' => $validated['due_date'],
                'priority' => $validated['priority'],
                'lead_id' => $validated['lead_id'] ?? null,
                'status' => 'pending'
            ]);

            DB::commit();

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Task created successfully!',
                    'task' => $task->load('lead')
                ]);
            }

            return back()->with('success', 'Task created successfully!');
        } catch (\Exception $e) {
            DB::rollback();
            if ($request->ajax()) {
                return response()->json(['error' => 'Error creating task. Please try again.'], 500);
            }
            \Log::error('Task creation failed: ' . $e->getMessage());
            return back()->with('error', 'Error creating task. Please try again.');
        }
    }

    /**
     * Display the specified task
     */
    public function show($id)
    {
        $task = Task::where('user_id', auth()->id())
            ->with(['lead', 'lead.property'])
            ->findOrFail($id);

        return view('tasks.show', compact('task'));
    }

    /**
     * Update the specified task
     */
    public function update(Request $request, $id)
    {
        $task = Task::where('user_id', auth()->id())->findOrFail($id);

        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'sometimes|required|date|after_or_equal:today',
            'priority' => 'sometimes|required|in:low,medium,high',
            'status' => 'sometimes|required|in:pending,completed',
            'lead_id' => 'nullable|exists:leads,id'
        ]);

        DB::beginTransaction();
        try {
            if (isset($validated['status']) && $validated['status'] == 'completed' && !$task->completed_at) {
                $validated['completed_at'] = now();
            }

            $task->update($validated);

            DB::commit();

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Task updated successfully!',
                    'task' => $task->fresh('lead')
                ]);
            }

            return back()->with('success', 'Task updated successfully!');
        } catch (\Exception $e) {
            DB::rollback();
            if ($request->ajax()) {
                return response()->json(['error' => 'Error updating task. Please try again.'], 500);
            }
            \Log::error('Task update failed: ' . $e->getMessage());
            return back()->with('error', 'Error updating task. Please try again.');
        }
    }

    /**
     * Mark task as completed
     */
    public function complete($id)
    {
        DB::beginTransaction();
        try {
            $task = Task::where('user_id', auth()->id())->findOrFail($id);
            $task->update([
                'status' => 'completed',
                'completed_at' => now()
            ]);

            DB::commit();

            if (request()->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Task marked as completed!'
                ]);
            }

            return back()->with('success', 'Task marked as completed!');
        } catch (\Exception $e) {
            DB::rollback();
            if (request()->ajax()) {
                return response()->json(['error' => 'Error completing task. Please try again.'], 500);
            }
            \Log::error('Task completion failed: ' . $e->getMessage());
            return back()->with('error', 'Error completing task. Please try again.');
        }
    }

    /**
     * Remove the specified task
     */
    public function destroy($id)
    {
        DB::beginTransaction();
        try {
            $task = Task::where('user_id', auth()->id())->findOrFail($id);
            $task->delete();

            DB::commit();

            if (request()->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Task deleted successfully!'
                ]);
            }

            return back()->with('success', 'Task deleted successfully!');
        } catch (\Exception $e) {
            DB::rollback();
            if (request()->ajax()) {
                return response()->json(['error' => 'Error deleting task. Please try again.'], 500);
            }
            \Log::error('Task deletion failed: ' . $e->getMessage());
            return back()->with('error', 'Error deleting task. Please try again.');
        }
    }

    /**
     * Get tasks for calendar view
     */
    public function calendar(Request $request)
    {
        $start = $request->input('start', now()->startOfMonth());
        $end = $request->input('end', now()->endOfMonth());

        $tasks = Task::where('user_id', auth()->id())
            ->whereBetween('due_date', [$start, $end])
            ->get(['id', 'title', 'due_date', 'priority', 'status']);

        $events = $tasks->map(function ($task) {
            return [
                'id' => $task->id,
                'title' => $task->title,
                'start' => $task->due_date->format('Y-m-d'),
                'className' => 'bg-' . ($task->priority == 'high' ? 'danger' : ($task->priority == 'medium' ? 'warning' : 'info')),
                'extendedProps' => [
                    'status' => $task->status,
                    'priority' => $task->priority
                ]
            ];
        });

        if ($request->ajax()) {
            return response()->json($events);
        }

        return view('tasks.calendar', compact('events'));
    }

    /**
     * Get task statistics
     */
    public function statistics(Request $request)
    {
        $userId = auth()->id();

        $stats = [
            'completion_rate' => $this->calculateCompletionRate($userId),
            'tasks_by_priority' => [
                'high' => Task::where('user_id', $userId)->where('priority', 'high')->count(),
                'medium' => Task::where('user_id', $userId)->where('priority', 'medium')->count(),
                'low' => Task::where('user_id', $userId)->where('priority', 'low')->count(),
            ],
            'tasks_by_status' => [
                'pending' => Task::where('user_id', $userId)->where('status', 'pending')->count(),
                'completed' => Task::where('user_id', $userId)->where('status', 'completed')->count(),
            ],
            'weekly_trend' => $this->getWeeklyTaskTrend($userId),
            'avg_completion_time' => $this->getAverageCompletionTime($userId)
        ];

        if ($request->ajax()) {
            return response()->json($stats);
        }

        return view('tasks.statistics', compact('stats'));
    }

    /**
     * Calculate completion rate
     */
    private function calculateCompletionRate($userId)
    {
        $total = Task::where('user_id', $userId)->count();
        $completed = Task::where('user_id', $userId)->where('status', 'completed')->count();

        if ($total == 0) {
            return 0;
        }

        return round(($completed / $total) * 100, 2);
    }

    /**
     * Get weekly task trend
     */
    private function getWeeklyTaskTrend($userId)
    {
        $trend = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $trend[$date->format('Y-m-d')] = Task::where('user_id', $userId)
                ->whereDate('created_at', $date)
                ->count();
        }
        return $trend;
    }

    /**
     * Get average completion time in days
     */
    private function getAverageCompletionTime($userId)
    {
        $completedTasks = Task::where('user_id', $userId)
            ->where('status', 'completed')
            ->whereNotNull('completed_at')
            ->get();

        if ($completedTasks->isEmpty()) {
            return 0;
        }

        $totalDays = $completedTasks->sum(function ($task) {
            return $task->created_at->diffInDays($task->completed_at);
        });

        return round($totalDays / $completedTasks->count(), 1);
    }
}