<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Company;
use App\Models\Site;
use App\Models\Ticket;
use App\Models\WorkLog;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

/**
 * UserController
 * 
 * This controller handles CRUD operations for users in the production management API.
 * Users represent all people in the system (admins, managers, developers, clients).
 * 
 * Key Laravel features used:
 * - Resource controller with standard CRUD methods
 * - Request validation with FormRequests
 * - JSON response handling
 * - Eloquent ORM for database operations
 * - Eager loading for performance
 * - Aggregation methods for reporting
 */
class UserController extends Controller
{
    /**
     * Display a listing of users
     * 
     * In vanilla PHP, you'd manually build SQL queries with WHERE clauses,
     * handle pagination, and format results. Laravel's Eloquent ORM
     * and pagination features handle this automatically.
     * 
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        try {
            // Build query with filters
            // In vanilla PHP, you'd manually construct SQL with WHERE clauses
            $query = User::with(['role']);

            // Apply filters
            if ($request->has('role_id')) {
                $query->where('role_id', $request->role_id);
            }

            if ($request->has('company')) {
                $query->where('company', 'like', '%' . $request->company . '%');
            }

            if ($request->has('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('username', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%")
                      ->orWhere('full_name', 'like', "%{$search}%");
                });
            }

            // Paginate results
            // In vanilla PHP, you'd manually calculate LIMIT and OFFSET
            $users = $query->paginate($request->get('per_page', 15));

            return response()->json([
                'success' => true,
                'data' => $users
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch users',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store a newly created user
     * 
     * In vanilla PHP, you'd manually validate input, handle database transactions,
     * and manage relationships. Laravel's validation and Eloquent ORM
     * handle this automatically.
     * 
     * @param Request $request
     * @return JsonResponse
     */
    public function store(Request $request): JsonResponse
    {
        // Validate the request data
        // In vanilla PHP, you'd manually check each field and return errors
        $validator = Validator::make($request->all(), [
            'username' => 'required|string|max:100|unique:users',
            'email' => 'required|string|email|max:150|unique:users',
            'password' => 'required|string|min:8',
            'full_name' => 'nullable|string|max:150',
            'role_id' => 'nullable|exists:roles,id',
            'company' => 'nullable|string|max:150',
            'photo' => 'nullable|string|max:255',
            'job_title' => 'nullable|string|max:100',
            'phone' => 'nullable|string|max:20',
            'date_of_birth' => 'nullable|date',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Use database transaction for data consistency
            // In vanilla PHP, you'd manually handle BEGIN/COMMIT/ROLLBACK
            DB::beginTransaction();

            // Create the user
            // In vanilla PHP, you'd manually insert into database
            $user = User::create([
                'username' => $request->username,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'full_name' => $request->full_name,
                'role_id' => $request->role_id,
                'company' => $request->company,
                'photo' => $request->photo,
                'job_title' => $request->job_title,
                'phone' => $request->phone,
                'date_of_birth' => $request->date_of_birth,
            ]);

            // Load relationships for response
            $user->load(['role']);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'User created successfully',
                'data' => $user
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to create user',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified user
     * 
     * In vanilla PHP, you'd manually query the database and handle relationships.
     * Laravel's Eloquent ORM with eager loading handles this automatically.
     * 
     * @param User $user
     * @return JsonResponse
     */
    public function show(User $user): JsonResponse
    {
        try {
            // Load all relationships
            // In vanilla PHP, you'd manually join tables or make multiple queries
            $user->load([
                'role',
                'companies',
                'managedSites.company',
                'assignedTickets.status',
                'workLogs.ticket',
                'approvedWorkLogs.ticket'
            ]);

            return response()->json([
                'success' => true,
                'data' => $user
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch user',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update the specified user
     * 
     * In vanilla PHP, you'd manually validate input, handle database updates,
     * and manage permissions. Laravel's validation and Eloquent ORM
     * handle this automatically.
     * 
     * @param Request $request
     * @param User $user
     * @return JsonResponse
     */
    public function update(Request $request, User $user): JsonResponse
    {
        // Validate the request data
        $validator = Validator::make($request->all(), [
            'username' => 'sometimes|string|max:100|unique:users,username,' . $user->id,
            'email' => 'sometimes|string|email|max:150|unique:users,email,' . $user->id,
            'password' => 'sometimes|string|min:8',
            'full_name' => 'nullable|string|max:150',
            'role_id' => 'nullable|exists:roles,id',
            'company' => 'nullable|string|max:150',
            'photo' => 'nullable|string|max:255',
            'job_title' => 'nullable|string|max:100',
            'phone' => 'nullable|string|max:20',
            'date_of_birth' => 'nullable|date',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            DB::beginTransaction();

            // Prepare update data
            $updateData = $request->only([
                'username',
                'email',
                'full_name',
                'role_id',
                'company',
                'photo',
                'job_title',
                'phone',
                'date_of_birth'
            ]);

            // Hash password if provided
            if ($request->has('password')) {
                $updateData['password'] = Hash::make($request->password);
            }

            // Update the user
            $user->update($updateData);

            // Load relationships for response
            $user->load(['role']);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'User updated successfully',
                'data' => $user
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to update user',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified user (soft delete)
     * 
     * In vanilla PHP, you'd manually update the is_deleted flag or delete records.
     * Laravel's soft deletes feature handles this automatically.
     * 
     * @param User $user
     * @return JsonResponse
     */
    public function destroy(User $user): JsonResponse
    {
        try {
            // Check if user has any active tickets or work logs
            $activeTickets = $user->assignedTickets()->where('is_deleted', false)->count();
            $activeWorkLogs = $user->workLogs()->where('is_deleted', false)->count();

            if ($activeTickets > 0 || $activeWorkLogs > 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cannot delete user with active tickets or work logs'
                ], 422);
            }

            // Soft delete the user
            // In vanilla PHP, you'd manually update is_deleted = 1
            $user->delete();

            return response()->json([
                'success' => true,
                'message' => 'User deleted successfully'
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete user',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get user statistics
     * 
     * In vanilla PHP, you'd manually write SQL queries with COUNT and SUM.
     * Laravel's Eloquent ORM with aggregation methods handles this automatically.
     * 
     * @param User $user
     * @return JsonResponse
     */
    public function statistics(User $user): JsonResponse
    {
        try {
            $stats = [
                'assigned_tickets' => $user->assignedTickets()->where('is_deleted', false)->count(),
                'work_logs' => $user->workLogs()->where('is_deleted', false)->count(),
                'total_work_time_minutes' => $user->workLogs()->where('is_deleted', false)->sum('work_time_minutes'),
                'total_work_time_hours' => round($user->workLogs()->where('is_deleted', false)->sum('work_time_minutes') / 60, 2),
                'managed_sites' => $user->managedSites()->count(),
                'companies' => $user->companies()->count(),
                'work_logs_by_status' => $user->workLogs()
                    ->where('is_deleted', false)
                    ->groupBy('status')
                    ->selectRaw('status, count(*) as count')
                    ->pluck('count', 'status'),
                'recent_work_logs' => $user->workLogs()
                    ->where('is_deleted', false)
                    ->orderBy('work_date', 'desc')
                    ->limit(5)
                    ->get(['work_date', 'work_time_minutes', 'ticket_desc']),
            ];

            return response()->json([
                'success' => true,
                'data' => $stats
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch user statistics',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get user's work logs
     * 
     * In vanilla PHP, you'd manually query the work_log table with user_id filter.
     * Laravel's Eloquent relationships handle this automatically.
     * 
     * @param Request $request
     * @param User $user
     * @return JsonResponse
     */
    public function workLogs(Request $request, User $user): JsonResponse
    {
        try {
            $query = $user->workLogs()
                          ->with(['ticket', 'site', 'category'])
                          ->where('is_deleted', false);

            // Apply date range filter
            if ($request->has('date_from')) {
                $query->where('work_date', '>=', $request->date_from);
            }

            if ($request->has('date_to')) {
                $query->where('work_date', '<=', $request->date_to);
            }

            // Apply status filter
            if ($request->has('status')) {
                $query->where('status', $request->status);
            }

            $workLogs = $query->orderBy('work_date', 'desc')
                             ->paginate($request->get('per_page', 15));

            return response()->json([
                'success' => true,
                'data' => $workLogs
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch user work logs',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get user's assigned tickets
     * 
     * In vanilla PHP, you'd manually query the tickets table with assigned_to_id filter.
     * Laravel's Eloquent relationships handle this automatically.
     * 
     * @param Request $request
     * @param User $user
     * @return JsonResponse
     */
    public function tickets(Request $request, User $user): JsonResponse
    {
        try {
            $query = $user->assignedTickets()
                          ->with(['site', 'status', 'priority', 'tags'])
                          ->where('is_deleted', false);

            // Apply status filter
            if ($request->has('status_id')) {
                $query->where('status_id', $request->status_id);
            }

            // Apply priority filter
            if ($request->has('priority_id')) {
                $query->where('priority_id', $request->priority_id);
            }

            $tickets = $query->orderBy('created_at', 'desc')
                             ->paginate($request->get('per_page', 15));

            return response()->json([
                'success' => true,
                'data' => $tickets
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch user tickets',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}