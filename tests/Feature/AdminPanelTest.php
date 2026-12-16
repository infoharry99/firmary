<?php

namespace Tests\Feature;

use App\Models\Enquiry;
use App\Models\Insight;
use App\Models\User;
use Database\Seeders\InsightSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_admin_login(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/enquiries')->assertRedirect('/admin/login');
        $this->get('/admin/insights')->assertRedirect('/admin/login');
    }

    public function test_admin_can_sign_in_and_sign_out(): void
    {
        $user = User::factory()->create([
            'email' => 'azeem@firmery.co.uk',
            'password' => 'FirmeryAdmin2026!',
        ]);

        $this->post('/admin/login', [
            'email' => 'azeem@firmery.co.uk',
            'password' => 'FirmeryAdmin2026!',
        ])->assertRedirect('/admin');

        $this->assertAuthenticatedAs($user);

        $this->get('/admin')->assertStatus(200)->assertSee('Dashboard');

        $this->post('/admin/logout')->assertRedirect('/admin/login');
        $this->assertGuest();
    }

    public function test_admin_can_manage_contact_enquiries(): void
    {
        $admin = User::factory()->create();
        $enquiry = Enquiry::create([
            'full_name' => 'David Patel',
            'business_email' => 'david@patelco.co.uk',
            'company_name' => 'Patel & Co Chartered Accountants',
            'phone_number' => '020 7946 0111',
            'team_size' => '3-10',
            'enquiry_type' => 'audit',
            'message' => 'Interested in a Pro Practice Automation Audit next month.',
        ]);

        $this->actingAs($admin)
            ->get('/admin/enquiries')
            ->assertStatus(200)
            ->assertSee('David Patel')
            ->assertSee('Patel & Co Chartered Accountants');

        $this->actingAs($admin)
            ->patch("/admin/enquiries/{$enquiry->id}", [
                'status' => 'scheduled',
                'admin_notes' => 'Invoice sent; interview booked for Tuesday 10am.',
            ])
            ->assertRedirect("/admin/enquiries/{$enquiry->id}");

        $this->assertDatabaseHas('enquiries', [
            'id' => $enquiry->id,
            'status' => 'scheduled',
            'admin_notes' => 'Invoice sent; interview booked for Tuesday 10am.',
        ]);

        $this->actingAs($admin)
            ->delete("/admin/enquiries/{$enquiry->id}")
            ->assertRedirect('/admin/enquiries');

        $this->assertDatabaseMissing('enquiries', ['id' => $enquiry->id]);
    }

    public function test_admin_can_create_edit_and_delete_insights(): void
    {
        $this->seed(InsightSeeder::class);
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->post('/admin/insights', [
                'title' => 'Preparing Your Practice for an Automation Audit',
                'slug' => '',
                'category' => 'Practice Management',
                'excerpt' => 'What managing partners should gather before the 90-minute workflow interview.',
                'published_at' => '2026-11-01',
                'is_published' => '1',
                'sections' => [
                    [
                        'heading' => 'Who Should Attend',
                        'body' => 'Bring your managing partner and operations lead so both strategic and daily workflow perspectives are captured.',
                    ],
                ],
            ])
            ->assertRedirect('/admin/insights');

        $insight = Insight::where('slug', 'preparing-your-practice-for-an-automation-audit')->firstOrFail();

        $this->get('/insights/preparing-your-practice-for-an-automation-audit')
            ->assertStatus(200)
            ->assertSee('Preparing Your Practice for an Automation Audit');

        // Unpublish as draft and verify public route returns 404
        $this->actingAs($admin)
            ->put("/admin/insights/{$insight->id}", [
                'title' => 'Preparing Your Practice for an Automation Audit',
                'slug' => 'preparing-your-practice-for-an-automation-audit',
                'category' => 'Practice Management',
                'excerpt' => 'Updated excerpt.',
                'published_at' => '2026-11-01',
                'sections' => [
                    [
                        'heading' => 'Who Should Attend',
                        'body' => 'Updated body copy.',
                    ],
                ],
            ])
            ->assertRedirect('/admin/insights');

        $this->get('/insights/preparing-your-practice-for-an-automation-audit')
            ->assertStatus(404);

        $this->actingAs($admin)
            ->delete("/admin/insights/{$insight->id}")
            ->assertRedirect('/admin/insights');

        $this->assertDatabaseMissing('insights', ['id' => $insight->id]);
    }
}
