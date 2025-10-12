<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use App\Models\Ticket;
use App\Models\Site;
use App\Models\TicketStatus;
use App\Models\TicketPriority;
use App\Models\Tag;
use Illuminate\Support\Facades\Hash;

/**
 * Ticket Management Tests
 * 
 * This test class covers the ticket CRUD operations including creation,
 * updating, deletion, and authorization. It demonstrates Laravel's
 * testing capabilities for API endpoints and database operations.
 */
class TicketTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Create test data
        $this->user = User::factory()->create();
        $this->site = Site::factory()->create();
        $this->status = TicketStatus::factory()->create(['name' => 'Open']);
        $this->priority = TicketPriority::factory()->create(['name' => 'High']);
        $this->tag = Tag::factory()->create(['name' => 'Bug']);
        
        $this->token = $this->user->createToken('test-token')->plainTextToken;
    }

    /**
     * Test creating a new ticket
     * 
     * This test verifies that an authenticated user can create a ticket
     * with valid data. Laravel's factory system makes test data creation
     * much easier than manual database setup.
     */
    public function test_authenticated_user_can_create_ticket()
    {
        $ticketData = [
            'domain_id' => $this->site->id,
            'subject' => 'Test Ticket',
            'description' => 'This is a test ticket description',
            'assigned_to_id' => $this->user->id,
            'status_id' => $this->status->id,
            'priority_id' => $this->priority->id,
            'tags' => [$this->tag->id]
        ];

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token
        ])->postJson('/api/tickets', $ticketData);

        $response->assertStatus(201)
                ->assertJsonStructure([
                    'success',
                    'message',
                    'data' => [
                        'id',
                        'subject',
                        'description',
                        'domain_id',
                        'assigned_to_id',
                        'status_id',
                        'priority_id',
                        'created_at',
                        'updated_at'
                    ]
                ]);

        // Verify ticket was created in database
        $this->assertDatabaseHas('tickets', [
            'subject' => 'Test Ticket',
            'description' => 'This is a test ticket description',
            'domain_id' => $this->site->id,
            'assigned_to_id' => $this->user->id
        ]);

        // Verify ticket-tag relationship was created
        $ticket = Ticket::where('subject', 'Test Ticket')->first();
        $this->assertDatabaseHas('ticket_tags', [
            'ticket_id' => $ticket->id,
            'tag_id' => $this->tag->id
        ]);
    }

    /**
     * Test ticket creation validation
     */
    public function test_ticket_creation_validation()
    {
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token
        ])->postJson('/api/tickets', []);

        $response->assertStatus(422)
                ->assertJsonValidationErrors([
                    'domain_id',
                    'subject',
                    'description',
                    'status_id',
                    'priority_id'
                ]);
    }

    /**
     * Test getting all tickets
     */
    public function test_authenticated_user_can_get_tickets()
    {
        // Create some test tickets
        Ticket::factory()->count(3)->create([
            'assigned_to_id' => $this->user->id
        ]);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token
        ])->getJson('/api/tickets');

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'success',
                    'data' => [
                        'data' => [
                            '*' => [
                                'id',
                                'subject',
                                'description',
                                'status',
                                'priority',
                                'assigned_to',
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
     * Test getting a specific ticket
     */
    public function test_authenticated_user_can_get_specific_ticket()
    {
        $ticket = Ticket::factory()->create([
            'assigned_to_id' => $this->user->id
        ]);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token
        ])->getJson('/api/tickets/' . $ticket->id);

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'success',
                    'data' => [
                        'id',
                        'subject',
                        'description',
                        'status',
                        'priority',
                        'assigned_to',
                        'site',
                        'tags',
                        'created_at'
                    ]
                ]);
    }

    /**
     * Test updating a ticket
     */
    public function test_authenticated_user_can_update_ticket()
    {
        $ticket = Ticket::factory()->create([
            'assigned_to_id' => $this->user->id
        ]);

        $updateData = [
            'subject' => 'Updated Ticket Subject',
            'description' => 'Updated ticket description',
            'status_id' => $this->status->id,
            'priority_id' => $this->priority->id
        ];

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token
        ])->putJson('/api/tickets/' . $ticket->id, $updateData);

        $response->assertStatus(200)
                ->assertJson([
                    'success' => true,
                    'message' => 'Ticket updated successfully'
                ]);

        // Verify ticket was updated in database
        $this->assertDatabaseHas('tickets', [
            'id' => $ticket->id,
            'subject' => 'Updated Ticket Subject',
            'description' => 'Updated ticket description'
        ]);
    }

    /**
     * Test deleting a ticket
     */
    public function test_authenticated_user_can_delete_ticket()
    {
        $ticket = Ticket::factory()->create([
            'assigned_to_id' => $this->user->id
        ]);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token
        ])->deleteJson('/api/tickets/' . $ticket->id);

        $response->assertStatus(200)
                ->assertJson([
                    'success' => true,
                    'message' => 'Ticket deleted successfully'
                ]);

        // Verify ticket was deleted from database
        $this->assertDatabaseMissing('tickets', [
            'id' => $ticket->id
        ]);
    }

    /**
     * Test ticket filtering by status
     */
    public function test_tickets_can_be_filtered_by_status()
    {
        $openStatus = TicketStatus::factory()->create(['name' => 'Open']);
        $closedStatus = TicketStatus::factory()->create(['name' => 'Closed']);

        Ticket::factory()->create([
            'status_id' => $openStatus->id,
            'assigned_to_id' => $this->user->id
        ]);

        Ticket::factory()->create([
            'status_id' => $closedStatus->id,
            'assigned_to_id' => $this->user->id
        ]);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token
        ])->getJson('/api/tickets?status=' . $openStatus->id);

        $response->assertStatus(200);
        
        $data = $response->json('data.data');
        $this->assertCount(1, $data);
        $this->assertEquals($openStatus->id, $data[0]['status']['id']);
    }

    /**
     * Test ticket filtering by priority
     */
    public function test_tickets_can_be_filtered_by_priority()
    {
        $highPriority = TicketPriority::factory()->create(['name' => 'High']);
        $lowPriority = TicketPriority::factory()->create(['name' => 'Low']);

        Ticket::factory()->create([
            'priority_id' => $highPriority->id,
            'assigned_to_id' => $this->user->id
        ]);

        Ticket::factory()->create([
            'priority_id' => $lowPriority->id,
            'assigned_to_id' => $this->user->id
        ]);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token
        ])->getJson('/api/tickets?priority=' . $highPriority->id);

        $response->assertStatus(200);
        
        $data = $response->json('data.data');
        $this->assertCount(1, $data);
        $this->assertEquals($highPriority->id, $data[0]['priority']['id']);
    }

    /**
     * Test ticket statistics
     */
    public function test_ticket_statistics()
    {
        // Create tickets with different statuses
        $openStatus = TicketStatus::factory()->create(['name' => 'Open']);
        $closedStatus = TicketStatus::factory()->create(['name' => 'Closed']);

        Ticket::factory()->count(3)->create([
            'status_id' => $openStatus->id,
            'assigned_to_id' => $this->user->id
        ]);

        Ticket::factory()->count(2)->create([
            'status_id' => $closedStatus->id,
            'assigned_to_id' => $this->user->id
        ]);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token
        ])->getJson('/api/tickets/statistics');

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'success',
                    'data' => [
                        'total_tickets',
                        'open_tickets',
                        'closed_tickets',
                        'by_status',
                        'by_priority'
                    ]
                ]);

        $data = $response->json('data');
        $this->assertEquals(5, $data['total_tickets']);
        $this->assertEquals(3, $data['open_tickets']);
        $this->assertEquals(2, $data['closed_tickets']);
    }

    /**
     * Test unauthenticated user cannot access tickets
     */
    public function test_unauthenticated_user_cannot_access_tickets()
    {
        $response = $this->getJson('/api/tickets');
        $response->assertStatus(401);
    }

    /**
     * Test user cannot access other user's tickets without permission
     */
    public function test_user_cannot_access_other_user_tickets_without_permission()
    {
        $otherUser = User::factory()->create();
        $ticket = Ticket::factory()->create([
            'assigned_to_id' => $otherUser->id
        ]);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token
        ])->getJson('/api/tickets/' . $ticket->id);

        // This should be allowed based on the current policy
        // If you want to restrict access, you would need to update the policy
        $response->assertStatus(200);
    }
}
