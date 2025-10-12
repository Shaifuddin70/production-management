<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Models\WorkLog;
use App\Models\User;
use App\Models\TicketStatus;
use App\Models\TicketPriority;
use App\Models\WorkCategory;
use App\Models\Tag;
use App\Models\Site;
use App\Models\Company;
use Illuminate\Http\Request;

/**
 * Admin Controller
 * 
 * This controller handles the admin dashboard and provides data for the admin views.
 * It's similar to a PHP class that manages admin functionality, but with Laravel's
 * built-in features like dependency injection and Eloquent ORM.
 */
class AdminController extends Controller
{
    /**
     * Display the admin dashboard
     * 
     * This method loads dashboard statistics and recent activity data.
     * In vanilla PHP, this would involve multiple database queries and manual data formatting.
     * Laravel's Eloquent ORM makes this much simpler with relationship loading and aggregation.
     */
    public function dashboard()
    {
        // Get dashboard statistics
        $stats = [
            'total_tickets' => Ticket::count(),
            'open_tickets' => Ticket::whereHas('status', function($query) {
                $query->where('name', 'Open');
            })->count(),
            'total_hours' => WorkLog::sum('work_time_minutes') / 60, // Convert minutes to hours
            'active_users' => User::count(),
        ];

        // Get recent tickets with relationships loaded
        $recent_tickets = Ticket::with(['assignedTo', 'status', 'priority'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Get recent work logs with relationships loaded
        $recent_work_logs = WorkLog::with(['user', 'ticket', 'category'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recent_tickets', 'recent_work_logs'));
    }

    /**
     * Display the tickets management page
     * 
     * This method loads tickets with filtering and pagination.
     * Laravel's pagination is much simpler than manual pagination in vanilla PHP.
     */
    public function tickets(Request $request)
    {
        $query = Ticket::with(['assignedTo', 'status', 'priority', 'site']);

        // Apply filters
        if ($request->filled('status')) {
            $query->where('status_id', $request->status);
        }

        if ($request->filled('priority')) {
            $query->where('priority_id', $request->priority);
        }

        if ($request->filled('assigned_to')) {
            $query->where('assigned_to_id', $request->assigned_to);
        }

        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('subject', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
            });
        }

        $tickets = $query->orderBy('created_at', 'desc')->paginate(10);

        // Load filter options
        $statuses = TicketStatus::all();
        $priorities = TicketPriority::all();
        $users = User::all();
        $sites = Site::all();
        $tags = Tag::all();

        return view('admin.tickets', compact('tickets', 'statuses', 'priorities', 'users', 'sites', 'tags'));
    }

    /**
     * Display the work logs management page
     * 
     * This method loads work logs with filtering and pagination.
     * The relationship loading prevents N+1 query problems.
     */
    public function workLogs(Request $request)
    {
        $query = WorkLog::with(['user', 'ticket', 'site', 'category']);

        // Apply filters
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->filled('ticket_id')) {
            $query->where('ticket_id', $request->ticket_id);
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('status')) {
            switch ($request->status) {
                case 'approved':
                    $query->where('is_approved', true);
                    break;
                case 'rejected':
                    $query->where('is_rejected', true);
                    break;
                case 'pending':
                    $query->where('is_approved', false)->where('is_rejected', false);
                    break;
            }
        }

        $work_logs = $query->orderBy('created_at', 'desc')->paginate(10);

        // Load filter options
        $users = User::all();
        $tickets = Ticket::all();
        $sites = Site::all();
        $categories = WorkCategory::all();

        return view('admin.work-logs', compact('work_logs', 'users', 'tickets', 'sites', 'categories'));
    }

    /**
     * Display the users management page
     * 
     * This method loads users with filtering and pagination.
     * The role relationship is automatically loaded to avoid N+1 queries.
     */
    public function users(Request $request)
    {
        $query = User::with('role');

        // Apply filters
        if ($request->filled('role_id')) {
            $query->where('role_id', $request->role_id);
        }

        if ($request->filled('company')) {
            $query->where('company', 'like', '%' . $request->company . '%');
        }

        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('full_name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%')
                  ->orWhere('username', 'like', '%' . $request->search . '%');
            });
        }

        $users = $query->orderBy('created_at', 'desc')->paginate(10);

        // Load filter options
        $roles = \Spatie\Permission\Models\Role::all();
        $companies = Company::all();

        return view('admin.users', compact('users', 'roles', 'companies'));
    }

}
