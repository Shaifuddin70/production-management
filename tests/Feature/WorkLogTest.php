<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use App\Models\WorkLog;
use App\Models\Ticket;
use App\Models\Site;
use App\Models\WorkCategory;
use Illuminate\Support\Facades\Hash;

/**
 * Work Log Tests
 * 
 * This test class covers the work log CRUD operations including creation,
 * updating, deletion, approval, and rejection. It demonstrates Laravel's
 * testing capabilities for complex business logic and state management.
 */
class WorkLogTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Create test data
        $this->user = User::factory()->create();
        $this->ticket = Ticket::factory()->create();
        $this->site = Site::factory()->create();
        $this->category = WorkCategory::factory()->create(['name' => 'Development']);
        
        $this->token = $this->user->createToken('test-token')->plainTextToken;
    }

    /**
     * Test creating a new work log
     * 
     * This test verifies that an authenticated user can create a work log
     * with valid data. The work log system tracks time spent on tickets
     * and requires approval from managers.
     */
    public function test_authenticated_user_can_create_work_log()
    {
        $workLogData = [
            'ticket_id' => $this->ticket->id,
            'site_id' => $this->site->id,
            'work_date' => '2024-01-15',
            'hours_worked' => 8.5,
            'description' => 'Worked on ticket implementation',
            'category_id' => $this->category->id,
            'is_billable' => true
        ];

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token
        ])->postJson('/api/work-logs', $workLogData);

        $response->assertStatus(201)
                ->assertJsonStructure([
                    'success',
                    'message',
                    'data' => [
                        'id',
                        'ticket_id',
                        'site_id',
                        'work_date',
                        'hours_worked',
                        'description',
                        'category_id',
                        'is_billable',
                        'is_approved',
                        'is_rejected',
                        'created_at'
                    ]
                ]);

        // Verify work log was created in database
        $this->assertDatabaseHas('work_log', [
            'ticket_id' => $this->ticket->id,
            'site_id' => $this->site->id,
            'work_date' => '2024-01-15',
            'hours_worked' => 8.5,
            'description' => 'Worked on ticket implementation',
            'category_id' => $this->category->id,
            'is_billable' => true,
            'is_approved' => false,
            'is_rejected' => false
        ]);
    }

    /**
     * Test work log creation validation
     */
    public function test_work_log_creation_validation()
    {
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token
        ])->postJson('/api/work-logs', []);

        $response->assertStatus(422)
                ->assertJsonValidationErrors([
                    'ticket_id',
                    'site_id',
                    'work_date',
                    'hours_worked',
                    'description',
                    'category_id'
                ]);
    }

    /**
     * Test getting all work logs
     */
    public function test_authenticated_user_can_get_work_logs()
    {
        // Create some test work logs
        WorkLog::factory()->count(3)->create([
            'user_id' => $this->user->id
        ]);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token
        ])->getJson('/api/work-logs');

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'success',
                    'data' => [
                        'data' => [
                            '*' => [
                                'id',
                                'ticket_id',
                                'site_id',
                                'work_date',
                                'hours_worked',
                                'description',
                                'category_id',
                                'is_billable',
                                'is_approved',
                                'is_rejected',
                                'created_at'
                            ]
                        ],
                        'current_page',
                        'per_page',
                        'total'
                    ]
                ]);
    }

    /**
     * Test getting a specific work log
     */
    public function test_authenticated_user_can_get_specific_work_log()
    {
        $workLog = WorkLog::factory()->create([
            'user_id' => $this->user->id
        ]);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token
        ])->getJson('/api/work-logs/' . $workLog->id);

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'success',
                    'data' => [
                        'id',
                        'ticket_id',
                        'site_id',
                        'work_date',
                        'hours_worked',
                        'description',
                        'category_id',
                        'is_billable',
                        'is_approved',
                        'is_rejected',
                        'user',
                        'ticket',
                        'site',
                        'category',
                        'created_at'
                    ]
                ]);
    }

    /**
     * Test updating a work log
     */
    public function test_authenticated_user_can_update_work_log()
    {
        $workLog = WorkLog::factory()->create([
            'user_id' => $this->user->id
        ]);

        $updateData = [
            'work_date' => '2024-01-16',
            'hours_worked' => 7.0,
            'description' => 'Updated work log description',
            'is_billable' => false
        ];

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token
        ])->putJson('/api/work-logs/' . $workLog->id, $updateData);

        $response->assertStatus(200)
                ->assertJson([
                    'success' => true,
                    'message' => 'Work log updated successfully'
                ]);

        // Verify work log was updated in database
        $this->assertDatabaseHas('work_log', [
            'id' => $workLog->id,
            'work_date' => '2024-01-16',
            'hours_worked' => 7.0,
            'description' => 'Updated work log description',
            'is_billable' => false
        ]);
    }

    /**
     * Test deleting a work log
     */
    public function test_authenticated_user_can_delete_work_log()
    {
        $workLog = WorkLog::factory()->create([
            'user_id' => $this->user->id
        ]);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token
        ])->deleteJson('/api/work-logs/' . $workLog->id);

        $response->assertStatus(200)
                ->assertJson([
                    'success' => true,
                    'message' => 'Work log deleted successfully'
                ]);

        // Verify work log was deleted from database
        $this->assertDatabaseMissing('work_log', [
            'id' => $workLog->id
        ]);
    }

    /**
     * Test approving a work log
     * 
     * This test verifies that a manager can approve a work log,
     * which is a key business process in the system.
     */
    public function test_manager_can_approve_work_log()
    {
        $workLog = WorkLog::factory()->create([
            'user_id' => $this->user->id,
            'is_approved' => false,
            'is_rejected' => false
        ]);

        $approvalData = [
            'notes' => 'Work log approved by manager'
        ];

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token
        ])->postJson('/api/work-logs/' . $workLog->id . '/approve', $approvalData);

        $response->assertStatus(200)
                ->assertJson([
                    'success' => true,
                    'message' => 'Work log approved successfully'
                ]);

        // Verify work log was approved in database
        $this->assertDatabaseHas('work_log', [
            'id' => $workLog->id,
            'is_approved' => true,
            'is_rejected' => false,
            'approved_by' => $this->user->id
        ]);
    }

    /**
     * Test rejecting a work log
     */
    public function test_manager_can_reject_work_log()
    {
        $workLog = WorkLog::factory()->create([
            'user_id' => $this->user->id,
            'is_approved' => false,
            'is_rejected' => false
        ]);

        $rejectionData = [
            'notes' => 'Work log rejected - insufficient detail'
        ];

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token
        ])->postJson('/api/work-logs/' . $workLog->id . '/reject', $rejectionData);

        $response->assertStatus(200)
                ->assertJson([
                    'success' => true,
                    'message' => 'Work log rejected successfully'
                ]);

        // Verify work log was rejected in database
        $this->assertDatabaseHas('work_log', [
            'id' => $workLog->id,
            'is_approved' => false,
            'is_rejected' => true,
            'approved_by' => $this->user->id
        ]);
    }

    /**
     * Test work log filtering by user
     */
    public function test_work_logs_can_be_filtered_by_user()
    {
        $otherUser = User::factory()->create();
        
        WorkLog::factory()->create([
            'user_id' => $this->user->id
        ]);

        WorkLog::factory()->create([
            'user_id' => $otherUser->id
        ]);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token
        ])->getJson('/api/work-logs?user_id=' . $this->user->id);

        $response->assertStatus(200);
        
        $data = $response->json('data.data');
        $this->assertCount(1, $data);
        $this->assertEquals($this->user->id, $data[0]['user']['id']);
    }

    /**
     * Test work log filtering by ticket
     */
    public function test_work_logs_can_be_filtered_by_ticket()
    {
        $otherTicket = Ticket::factory()->create();
        
        WorkLog::factory()->create([
            'ticket_id' => $this->ticket->id,
            'user_id' => $this->user->id
        ]);

        WorkLog::factory()->create([
            'ticket_id' => $otherTicket->id,
            'user_id' => $this->user->id
        ]);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token
        ])->getJson('/api/work-logs?ticket_id=' . $this->ticket->id);

        $response->assertStatus(200);
        
        $data = $response->json('data.data');
        $this->assertCount(1, $data);
        $this->assertEquals($this->ticket->id, $data[0]['ticket_id']);
    }

    /**
     * Test work log filtering by status
     */
    public function test_work_logs_can_be_filtered_by_status()
    {
        WorkLog::factory()->create([
            'user_id' => $this->user->id,
            'is_approved' => true,
            'is_rejected' => false
        ]);

        WorkLog::factory()->create([
            'user_id' => $this->user->id,
            'is_approved' => false,
            'is_rejected' => false
        ]);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token
        ])->getJson('/api/work-logs?status=approved');

        $response->assertStatus(200);
        
        $data = $response->json('data.data');
        $this->assertCount(1, $data);
        $this->assertTrue($data[0]['is_approved']);
    }

    /**
     * Test work log statistics
     */
    public function test_work_log_statistics()
    {
        // Create work logs with different statuses
        WorkLog::factory()->count(3)->create([
            'user_id' => $this->user->id,
            'is_approved' => true,
            'is_rejected' => false
        ]);

        WorkLog::factory()->count(2)->create([
            'user_id' => $this->user->id,
            'is_approved' => false,
            'is_rejected' => false
        ]);

        WorkLog::factory()->count(1)->create([
            'user_id' => $this->user->id,
            'is_approved' => false,
            'is_rejected' => true
        ]);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token
        ])->getJson('/api/work-logs/statistics');

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'success',
                    'data' => [
                        'total_work_logs',
                        'approved_work_logs',
                        'pending_work_logs',
                        'rejected_work_logs',
                        'total_hours',
                        'billable_hours',
                        'by_category',
                        'by_user'
                    ]
                ]);

        $data = $response->json('data');
        $this->assertEquals(6, $data['total_work_logs']);
        $this->assertEquals(3, $data['approved_work_logs']);
        $this->assertEquals(2, $data['pending_work_logs']);
        $this->assertEquals(1, $data['rejected_work_logs']);
    }

    /**
     * Test unauthenticated user cannot access work logs
     */
    public function test_unauthenticated_user_cannot_access_work_logs()
    {
        $response = $this->getJson('/api/work-logs');
        $response->assertStatus(401);
    }

    /**
     * Test work log hours validation
     */
    public function test_work_log_hours_validation()
    {
        $workLogData = [
            'ticket_id' => $this->ticket->id,
            'site_id' => $this->site->id,
            'work_date' => '2024-01-15',
            'hours_worked' => 25, // Invalid: more than 24 hours
            'description' => 'Invalid hours test',
            'category_id' => $this->category->id
        ];

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token
        ])->postJson('/api/work-logs', $workLogData);

        $response->assertStatus(422)
                ->assertJsonValidationErrors(['hours_worked']);
    }

    /**
     * Test work log date validation
     */
    public function test_work_log_date_validation()
    {
        $workLogData = [
            'ticket_id' => $this->ticket->id,
            'site_id' => $this->site->id,
            'work_date' => '2025-01-15', // Invalid: future date
            'hours_worked' => 8.0,
            'description' => 'Future date test',
            'category_id' => $this->category->id
        ];

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token
        ])->postJson('/api/work-logs', $workLogData);

        $response->assertStatus(422)
                ->assertJsonValidationErrors(['work_date']);
    }
}
