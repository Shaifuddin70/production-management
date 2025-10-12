<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Company;
use App\Models\Site;
use App\Models\Ticket;
use App\Models\TicketComment;
use App\Models\WorkLog;
use App\Models\Tag;
use App\Models\TicketStatus;
use App\Models\TicketPriority;
use App\Models\WorkCategory;
use Illuminate\Support\Facades\Hash;

/**
 * SampleDataSeeder
 * 
 * This seeder creates sample data for the production management system.
 * It's similar to a plain PHP script that would insert data into the database,
 * but Laravel provides built-in features like database seeding,
 * model factories, and relationship management.
 * 
 * Key Laravel features used:
 * - Database seeding for initial data
 * - Model creation with relationships
 * - Data validation and consistency
 * - Role assignment with Spatie Permission
 */
class SampleDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * 
     * In vanilla PHP, you'd manually insert data into the database.
     * Laravel's seeding system handles this automatically with
     * built-in methods and relationship management.
     * 
     * @return void
     */
    public function run(): void
    {
        // Create sample users
        $users = [
            [
                'username' => 'admin2',
                'email' => 'admin2@example.com',
                'password' => Hash::make('password'),
                'full_name' => 'System Administrator 2',
                'company' => 'Production Management',
                'job_title' => 'System Administrator',
                'phone' => '123-456-7890',
                'date_of_birth' => '1980-01-01',
            ],
            [
                'username' => 'manager1',
                'email' => 'manager1@example.com',
                'password' => Hash::make('password'),
                'full_name' => 'Alice Smith',
                'company' => 'Galaxy SEO',
                'job_title' => 'Account Manager',
                'phone' => '123-456-7891',
                'date_of_birth' => '1985-02-28',
            ],
            [
                'username' => 'developer1',
                'email' => 'developer1@example.com',
                'password' => Hash::make('password'),
                'full_name' => 'John Doe',
                'company' => 'Galaxy SEO',
                'job_title' => 'Senior Developer',
                'phone' => '123-456-7892',
                'date_of_birth' => '1990-05-14',
            ],
            [
                'username' => 'support1',
                'email' => 'support1@example.com',
                'password' => Hash::make('password'),
                'full_name' => 'Jane Wilson',
                'company' => 'Galaxy SEO',
                'job_title' => 'Support Specialist',
                'phone' => '123-456-7893',
                'date_of_birth' => '1988-08-15',
            ],
            [
                'username' => 'client1',
                'email' => 'client1@example.com',
                'password' => Hash::make('password'),
                'full_name' => 'Bob Johnson',
                'company' => 'Wayne Enterprises',
                'job_title' => 'Project Manager',
                'phone' => '123-456-7894',
                'date_of_birth' => '1982-03-01',
            ],
        ];

        $createdUsers = [];
        foreach ($users as $userData) {
            $user = User::create($userData);
            $createdUsers[] = $user;
        }

        // Assign roles to users
        $createdUsers[0]->assignRole('Admin');
        $createdUsers[1]->assignRole('Account Manager');
        $createdUsers[2]->assignRole('Developer');
        $createdUsers[3]->assignRole('Support');
        $createdUsers[4]->assignRole('Client');

        // Create sample companies
        $companies = [
            [
                'company_name' => 'Galaxy SEO',
                'street_address' => '123 SEO Street',
                'city' => 'Dhaka',
                'state' => 'Dhaka',
                'zip' => '1207',
                'contact_person_id' => $createdUsers[1]->id,
                'phone' => '09876543210',
                'email' => 'contact@galaxyseo.com',
            ],
            [
                'company_name' => 'Wayne Enterprises',
                'street_address' => '1007 Mountain Drive',
                'city' => 'Gotham',
                'state' => 'NY',
                'zip' => '10001',
                'contact_person_id' => $createdUsers[4]->id,
                'phone' => '01112223333',
                'email' => 'info@wayneenterprises.com',
            ],
        ];

        $createdCompanies = [];
        foreach ($companies as $companyData) {
            $company = Company::create($companyData);
            $createdCompanies[] = $company;
        }

        // Create sample sites
        $sites = [
            [
                'name' => 'Galaxy SEO Main Site',
                'domain' => 'galaxyseo.com',
                'is_live' => true,
                'live_since' => '2023-01-10',
                'test_site' => 'test.galaxyseo.com',
                'account_category' => 'Managed',
                'company_id' => $createdCompanies[0]->id,
                'account_manager_id' => $createdUsers[1]->id,
                'notes' => 'Main production site',
            ],
            [
                'name' => 'CSM Bangladesh Site',
                'domain' => 'csmbangladesh.com',
                'is_live' => true,
                'live_since' => '2022-10-01',
                'test_site' => 'test.csmbangladehs.com',
                'account_category' => 'Premium',
                'company_id' => $createdCompanies[1]->id,
                'account_manager_id' => $createdUsers[1]->id,
                'notes' => 'Highly secretive.',
            ],
        ];

        $createdSites = [];
        foreach ($sites as $siteData) {
            $site = Site::create($siteData);
            $createdSites[] = $site;
        }

        // Create sample tickets
        $tickets = [
            [
                'domain_id' => $createdSites[0]->id,
                'subject' => 'Site not loading after update',
                'assigned_to_id' => $createdUsers[2]->id,
                'status_id' => 2, // Assigned
                'priority_id' => 2, // High
            ],
            [
                'domain_id' => $createdSites[1]->id,
                'subject' => 'Request for security patch',
                'assigned_to_id' => $createdUsers[2]->id,
                'status_id' => 1, // New
                'priority_id' => 4, // Time-sensitive
            ],
            [
                'domain_id' => $createdSites[0]->id,
                'subject' => 'Broken contact form',
                'assigned_to_id' => $createdUsers[3]->id,
                'status_id' => 3, // In-progress
                'priority_id' => 1, // Normal
            ],
            [
                'domain_id' => $createdSites[0]->id,
                'subject' => 'Blog not indexing in Google',
                'assigned_to_id' => $createdUsers[1]->id,
                'status_id' => 4, // Pending Review
                'priority_id' => 2, // High
            ],
            [
                'domain_id' => $createdSites[1]->id,
                'subject' => 'Need to update Terms & Conditions',
                'assigned_to_id' => $createdUsers[0]->id,
                'status_id' => 5, // Client's Feedback Needed
                'priority_id' => 1, // Normal
            ],
        ];

        $createdTickets = [];
        foreach ($tickets as $ticketData) {
            $ticket = Ticket::create($ticketData);
            $createdTickets[] = $ticket;
        }

        // Create sample ticket comments
        $comments = [
            [
                'ticket_id' => $createdTickets[0]->id,
                'user_id' => $createdUsers[2]->id,
                'comment' => 'Investigating server logs for potential downtime.',
            ],
            [
                'ticket_id' => $createdTickets[1]->id,
                'user_id' => $createdUsers[0]->id,
                'comment' => 'Please treat this as top priority. The CEO is watching.',
            ],
            [
                'ticket_id' => $createdTickets[2]->id,
                'user_id' => $createdUsers[3]->id,
                'comment' => 'Looks like a missing route for POST /contact. Investigating.',
            ],
            [
                'ticket_id' => $createdTickets[3]->id,
                'user_id' => $createdUsers[1]->id,
                'comment' => 'Check robots.txt and sitemap again.',
            ],
            [
                'ticket_id' => $createdTickets[4]->id,
                'user_id' => $createdUsers[0]->id,
                'comment' => 'Legal team provided updated content. Need to confirm placement.',
            ],
        ];

        foreach ($comments as $commentData) {
            TicketComment::create($commentData);
        }

        // Create sample work logs
        $workLogs = [
            [
                'ticket_id' => $createdTickets[0]->id,
                'site_id' => $createdSites[0]->id,
                'user_id' => $createdUsers[2]->id,
                'ticket_desc' => 'Fixed login authentication issue',
                'work_time_minutes' => 120,
                'work_date' => '2024-01-15',
                'ticket_cat' => 'Bug Fix',
                'category_id' => 1,
                'comment' => 'Resolved user login problems with OAuth integration',
                'status' => 'approved',
                'approved_by' => $createdUsers[1]->id,
                'approved_at' => now(),
            ],
            [
                'ticket_id' => $createdTickets[1]->id,
                'site_id' => $createdSites[1]->id,
                'user_id' => $createdUsers[2]->id,
                'ticket_desc' => 'Implemented new dashboard feature',
                'work_time_minutes' => 180,
                'work_date' => '2024-01-16',
                'ticket_cat' => 'Feature',
                'category_id' => 2,
                'comment' => 'Added real-time analytics dashboard for admin users',
                'status' => 'approved',
                'approved_by' => $createdUsers[1]->id,
                'approved_at' => now(),
            ],
            [
                'ticket_id' => $createdTickets[2]->id,
                'site_id' => $createdSites[0]->id,
                'user_id' => $createdUsers[3]->id,
                'ticket_desc' => 'Database optimization for user queries',
                'work_time_minutes' => 90,
                'work_date' => '2024-01-17',
                'ticket_cat' => 'Performance',
                'category_id' => 3,
                'comment' => 'Optimized slow queries in user management module',
                'status' => 'draft',
            ],
        ];

        foreach ($workLogs as $workLogData) {
            WorkLog::create($workLogData);
        }

        // Assign tags to tickets
        $tags = Tag::all();
        $ticketTags = [
            [$createdTickets[0]->id, $tags->where('name', 'Bug')->first()->id],
            [$createdTickets[0]->id, $tags->where('name', 'High Priority')->first()->id],
            [$createdTickets[1]->id, $tags->where('name', 'Security')->first()->id],
            [$createdTickets[1]->id, $tags->where('name', 'Client Request')->first()->id],
            [$createdTickets[2]->id, $tags->where('name', 'Bug')->first()->id],
            [$createdTickets[3]->id, $tags->where('name', 'High Priority')->first()->id],
            [$createdTickets[4]->id, $tags->where('name', 'Client Request')->first()->id],
        ];

        foreach ($ticketTags as [$ticketId, $tagId]) {
            $ticket = Ticket::find($ticketId);
            $ticket->tags()->attach($tagId);
        }

        $this->command->info('Sample data created successfully!');
        $this->command->info('Created:');
        $this->command->info('- ' . count($createdUsers) . ' users');
        $this->command->info('- ' . count($createdCompanies) . ' companies');
        $this->command->info('- ' . count($createdSites) . ' sites');
        $this->command->info('- ' . count($createdTickets) . ' tickets');
        $this->command->info('- ' . count($comments) . ' ticket comments');
        $this->command->info('- ' . count($workLogs) . ' work logs');
        $this->command->info('- ' . count($ticketTags) . ' ticket-tag relationships');
    }
}