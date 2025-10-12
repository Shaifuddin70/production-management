<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\WorkLog;
use App\Models\Ticket;
use App\Models\Site;
use App\Models\User;
use App\Models\WorkCategory;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

/**
 * WorkLogController
 * 
 * This controller handles CRUD operations for work logs in the production management API.
 * Work logs track time spent on tickets and are essential for time tracking and reporting.
 * 
 * Key Laravel features used:
 * - Resource controller with standard CRUD methods
 * - Request validation with FormRequests
 * - JSON response handling
 * - Eloquent ORM for database operations
 * - Eager loading for performance
 * - Aggregation methods for reporting
 */
class WorkLogController extends Controller
{
    /**
     * Display a listing of work logs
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
            $query = WorkLog::with(['ticket', 'site', 'user', 'category', 'approver'])
                           ->where('is_deleted', false);

            // Apply filters
            if ($request->has('user_id')) {
                $query->where('user_id', $request->user_id);
            }

            if ($request->has('ticket_id')) {
                $query->where('ticket_id', $request->ticket_id);
            }

            if ($request->has('site_id')) {
                $query->where('site_id', $request->site_id);
            }

            if ($request->has('status')) {
                $query->where('status', $request->status);
            }

            if ($request->has('work_date_from')) {
                $query->where('work_date', '>=', $request->work_date_from);
            }

            if ($request->has('work_date_to')) {
                $query->where('work_date', '<=', $request->work_date_to);
            }

            if ($request->has('category_id')) {
                $query->where('category_id', $request->category_id);
            }

            // Paginate results
            // In vanilla PHP, you'd manually calculate LIMIT and OFFSET
            $workLogs = $query->orderBy('work_date', 'desc')
                             ->paginate($request->get('per_page', 15));

            return response()->json([
                'success' => true,
                'data' => $workLogs
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch work logs',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store a newly created work log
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
            'ticket_id' => 'required|exists:tickets,id',
            'site_id' => 'required|exists:sites,id',
            'ticket_desc' => 'required|string',
            'work_time_minutes' => 'required|integer|min:1',
            'work_date' => 'required|date',
            'ticket_cat' => 'required|string|max:100',
            'category_id' => 'nullable|exists:work_categories,id',
            'comment' => 'nullable|string',
            'status' => 'nullable|in:draft,submitted,approved,rejected',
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

            // Create the work log
            // In vanilla PHP, you'd manually insert into database
            $workLog = WorkLog::create([
                'ticket_id' => $request->ticket_id,
                'site_id' => $request->site_id,
                'user_id' => $request->user()->id, // Get from authenticated user
                'ticket_desc' => $request->ticket_desc,
                'work_time_minutes' => $request->work_time_minutes,
                'work_date' => $request->work_date,
                'ticket_cat' => $request->ticket_cat,
                'category_id' => $request->category_id,
                'comment' => $request->comment,
                'status' => $request->status ?? 'draft',
            ]);

            // Load relationships for response
            $workLog->load(['ticket', 'site', 'user', 'category']);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Work log created successfully',
                'data' => $workLog
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to create work log',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified work log
     * 
     * In vanilla PHP, you'd manually query the database and handle relationships.
     * Laravel's Eloquent ORM with eager loading handles this automatically.
     * 
     * @param WorkLog $workLog
     * @return JsonResponse
     */
    public function show(WorkLog $workLog): JsonResponse
    {
        try {
            // Load all relationships
            // In vanilla PHP, you'd manually join tables or make multiple queries
            $workLog->load([
                'ticket.site',
                'site.company',
                'user',
                'category',
                'approver'
            ]);

            return response()->json([
                'success' => true,
                'data' => $workLog
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch work log',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update the specified work log
     * 
     * In vanilla PHP, you'd manually validate input, handle database updates,
     * and manage permissions. Laravel's validation and Eloquent ORM
     * handle this automatically.
     * 
     * @param Request $request
     * @param WorkLog $workLog
     * @return JsonResponse
     */
    public function update(Request $request, WorkLog $workLog): JsonResponse
    {
        // Validate the request data
        $validator = Validator::make($request->all(), [
            'ticket_desc' => 'sometimes|string',
            'work_time_minutes' => 'sometimes|integer|min:1',
            'work_date' => 'sometimes|date',
            'ticket_cat' => 'sometimes|string|max:100',
            'category_id' => 'nullable|exists:work_categories,id',
            'comment' => 'nullable|string',
            'status' => 'sometimes|in:draft,submitted,approved,rejected',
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

            // Update the work log
            $workLog->update($request->only([
                'ticket_desc',
                'work_time_minutes',
                'work_date',
                'ticket_cat',
                'category_id',
                'comment',
                'status'
            ]));

            // Load relationships for response
            $workLog->load(['ticket', 'site', 'user', 'category']);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Work log updated successfully',
                'data' => $workLog
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to update work log',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified work log (soft delete)
     * 
     * In vanilla PHP, you'd manually update the is_deleted flag or delete records.
     * Laravel's soft deletes feature handles this automatically.
     * 
     * @param WorkLog $workLog
     * @return JsonResponse
     */
    public function destroy(WorkLog $workLog): JsonResponse
    {
        try {
            // Soft delete the work log
            // In vanilla PHP, you'd manually update is_deleted = 1
            $workLog->update(['is_deleted' => true]);

            return response()->json([
                'success' => true,
                'message' => 'Work log deleted successfully'
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete work log',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Approve a work log
     * 
     * In vanilla PHP, you'd manually update the status and approval fields.
     * Laravel's Eloquent ORM handles this automatically.
     * 
     * @param Request $request
     * @param WorkLog $workLog
     * @return JsonResponse
     */
    public function approve(Request $request, WorkLog $workLog): JsonResponse
    {
        try {
            DB::beginTransaction();

            // Update work log status
            $workLog->update([
                'status' => 'approved',
                'approved_by' => $request->user()->id,
                'approved_at' => now(),
            ]);

            // Load relationships for response
            $workLog->load(['ticket', 'site', 'user', 'category', 'approver']);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Work log approved successfully',
                'data' => $workLog
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to approve work log',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Reject a work log
     * 
     * In vanilla PHP, you'd manually update the status field.
     * Laravel's Eloquent ORM handles this automatically.
     * 
     * @param Request $request
     * @param WorkLog $workLog
     * @return JsonResponse
     */
    public function reject(Request $request, WorkLog $workLog): JsonResponse
    {
        try {
            DB::beginTransaction();

            // Update work log status
            $workLog->update([
                'status' => 'rejected',
                'approved_by' => $request->user()->id,
                'approved_at' => now(),
            ]);

            // Load relationships for response
            $workLog->load(['ticket', 'site', 'user', 'category', 'approver']);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Work log rejected successfully',
                'data' => $workLog
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to reject work log',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get work log statistics
     * 
     * In vanilla PHP, you'd manually write SQL queries with COUNT and SUM.
     * Laravel's Eloquent ORM with aggregation methods handles this automatically.
     * 
     * @param Request $request
     * @return JsonResponse
     */
    public function statistics(Request $request): JsonResponse
    {
        try {
            $query = WorkLog::where('is_deleted', false);

            // Apply date range filter
            if ($request->has('date_from')) {
                $query->where('work_date', '>=', $request->date_from);
            }

            if ($request->has('date_to')) {
                $query->where('work_date', '<=', $request->date_to);
            }

            $stats = [
                'total_work_logs' => $query->count(),
                'total_time_minutes' => $query->sum('work_time_minutes'),
                'total_time_hours' => round($query->sum('work_time_minutes') / 60, 2),
                'by_status' => $query->groupBy('status')
                    ->selectRaw('status, count(*) as count')
                    ->pluck('count', 'status'),
                'by_category' => $query->join('work_categories', 'work_log.category_id', '=', 'work_categories.id')
                    ->groupBy('work_categories.name')
                    ->selectRaw('work_categories.name, count(*) as count')
                    ->pluck('count', 'name'),
                'by_user' => $query->join('users', 'work_log.user_id', '=', 'users.id')
                    ->groupBy('users.username')
                    ->selectRaw('users.username, count(*) as count, sum(work_time_minutes) as total_minutes')
                    ->get(),
            ];

            return response()->json([
                'success' => true,
                'data' => $stats
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch statistics',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}