<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Models\TicketStatus;
use App\Models\TicketPriority;
use App\Models\Site;
use App\Models\User;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

/**
 * TicketController
 * 
 * This controller handles CRUD operations for tickets in the production management API.
 * It's similar to a plain PHP class that would handle ticket operations,
 * but Laravel provides built-in features like request validation, JSON responses,
 * and Eloquent ORM for database operations.
 * 
 * Key Laravel features used:
 * - Resource controller with standard CRUD methods
 * - Request validation with FormRequests
 * - JSON response handling
 * - Eloquent ORM for database operations
 * - Eager loading for performance
 * - Pagination for large datasets
 */
class TicketController extends Controller
{
    /**
     * Display a listing of tickets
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
            $query = Ticket::with(['site', 'assignedTo', 'status', 'priority', 'tags'])
                          ->where('is_deleted', false);

            // Apply filters
            if ($request->has('status_id')) {
                $query->where('status_id', $request->status_id);
            }

            if ($request->has('priority_id')) {
                $query->where('priority_id', $request->priority_id);
            }

            if ($request->has('assigned_to_id')) {
                $query->where('assigned_to_id', $request->assigned_to_id);
            }

            if ($request->has('site_id')) {
                $query->where('domain_id', $request->site_id);
            }

            if ($request->has('search')) {
                $search = $request->search;
                $query->where('subject', 'like', "%{$search}%");
            }

            // Paginate results
            // In vanilla PHP, you'd manually calculate LIMIT and OFFSET
            $tickets = $query->paginate($request->get('per_page', 15));

            return response()->json([
                'success' => true,
                'data' => $tickets
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch tickets',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store a newly created ticket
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
            'domain_id' => 'required|exists:sites,id',
            'subject' => 'required|string|max:255',
            'assigned_to_id' => 'nullable|exists:users,id',
            'status_id' => 'nullable|exists:ticket_statuses,id',
            'priority_id' => 'nullable|exists:ticket_priorities,id',
            'tags' => 'nullable|array',
            'tags.*' => 'exists:tags,id',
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

            // Create the ticket
            // In vanilla PHP, you'd manually insert into database
            $ticket = Ticket::create([
                'domain_id' => $request->domain_id,
                'subject' => $request->subject,
                'assigned_to_id' => $request->assigned_to_id,
                'status_id' => $request->status_id ?? 1, // Default to 'New'
                'priority_id' => $request->priority_id ?? 1, // Default to 'Normal'
            ]);

            // Attach tags if provided
            if ($request->has('tags')) {
                $ticket->tags()->attach($request->tags);
            }

            // Load relationships for response
            $ticket->load(['site', 'assignedTo', 'status', 'priority', 'tags']);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Ticket created successfully',
                'data' => $ticket
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to create ticket',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified ticket
     * 
     * In vanilla PHP, you'd manually query the database and handle relationships.
     * Laravel's Eloquent ORM with eager loading handles this automatically.
     * 
     * @param Ticket $ticket
     * @return JsonResponse
     */
    public function show(Ticket $ticket): JsonResponse
    {
        try {
            // Load all relationships
            // In vanilla PHP, you'd manually join tables or make multiple queries
            $ticket->load([
                'site.company',
                'assignedTo',
                'status',
                'priority',
                'tags',
                'comments.user',
                'attachments.user',
                'workLogs.user',
                'auditLogs.user'
            ]);

            return response()->json([
                'success' => true,
                'data' => $ticket
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch ticket',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update the specified ticket
     * 
     * In vanilla PHP, you'd manually validate input, handle database updates,
     * and manage audit trails. Laravel's validation and Eloquent ORM
     * handle this automatically.
     * 
     * @param Request $request
     * @param Ticket $ticket
     * @return JsonResponse
     */
    public function update(Request $request, Ticket $ticket): JsonResponse
    {
        // Validate the request data
        $validator = Validator::make($request->all(), [
            'domain_id' => 'sometimes|exists:sites,id',
            'subject' => 'sometimes|string|max:255',
            'assigned_to_id' => 'nullable|exists:users,id',
            'status_id' => 'sometimes|exists:ticket_statuses,id',
            'priority_id' => 'sometimes|exists:ticket_priorities,id',
            'tags' => 'nullable|array',
            'tags.*' => 'exists:tags,id',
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

            // Track changes for audit log
            $oldValues = $ticket->toArray();

            // Update the ticket
            $ticket->update($request->only([
                'domain_id',
                'subject',
                'assigned_to_id',
                'status_id',
                'priority_id'
            ]));

            // Update tags if provided
            if ($request->has('tags')) {
                $ticket->tags()->sync($request->tags);
            }

            // Create audit log for changes
            // In vanilla PHP, you'd manually track changes and insert audit records
            $this->createAuditLog($ticket, $oldValues, $request->user());

            // Load relationships for response
            $ticket->load(['site', 'assignedTo', 'status', 'priority', 'tags']);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Ticket updated successfully',
                'data' => $ticket
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to update ticket',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified ticket (soft delete)
     * 
     * In vanilla PHP, you'd manually update the is_deleted flag or delete records.
     * Laravel's soft deletes feature handles this automatically.
     * 
     * @param Ticket $ticket
     * @return JsonResponse
     */
    public function destroy(Ticket $ticket): JsonResponse
    {
        try {
            // Soft delete the ticket
            // In vanilla PHP, you'd manually update is_deleted = 1
            $ticket->update(['is_deleted' => true]);

            return response()->json([
                'success' => true,
                'message' => 'Ticket deleted successfully'
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete ticket',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get ticket statistics
     * 
     * In vanilla PHP, you'd manually write SQL queries with COUNT and GROUP BY.
     * Laravel's Eloquent ORM with aggregation methods handles this automatically.
     * 
     * @return JsonResponse
     */
    public function statistics(): JsonResponse
    {
        try {
            $stats = [
                'total_tickets' => Ticket::where('is_deleted', false)->count(),
                'by_status' => Ticket::where('is_deleted', false)
                    ->join('ticket_statuses', 'tickets.status_id', '=', 'ticket_statuses.id')
                    ->groupBy('ticket_statuses.name')
                    ->selectRaw('ticket_statuses.name, count(*) as count')
                    ->pluck('count', 'name'),
                'by_priority' => Ticket::where('is_deleted', false)
                    ->join('ticket_priorities', 'tickets.priority_id', '=', 'ticket_priorities.id')
                    ->groupBy('ticket_priorities.name')
                    ->selectRaw('ticket_priorities.name, count(*) as count')
                    ->pluck('count', 'name'),
                'unassigned' => Ticket::where('is_deleted', false)
                    ->whereNull('assigned_to_id')
                    ->count(),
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

    /**
     * Create audit log for ticket changes
     * 
     * This is a helper method for tracking changes.
     * In vanilla PHP, you'd manually compare old and new values.
     * 
     * @param Ticket $ticket
     * @param array $oldValues
     * @param User $user
     */
    private function createAuditLog(Ticket $ticket, array $oldValues, User $user): void
    {
        $changes = [];
        
        foreach (['status_id', 'assigned_to_id', 'priority_id'] as $field) {
            if (isset($oldValues[$field]) && $oldValues[$field] != $ticket->$field) {
                $changes[] = [
                    'field' => $field,
                    'old_value' => $oldValues[$field],
                    'new_value' => $ticket->$field,
                ];
            }
        }

        if (!empty($changes)) {
            $ticket->auditLogs()->create([
                'user_id' => $user->id,
                'action_type' => 'Ticket Edited',
                'old_value' => json_encode($oldValues),
                'new_value' => json_encode($ticket->toArray()),
                'comment' => 'Ticket updated via API',
            ]);
        }
    }
}