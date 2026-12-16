<?php

namespace Tests\Feature;

use App\Models\Enquiry;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FirmeryPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_public_pages_render_successfully(): void
    {
        $this->seed(\Database\Seeders\InsightSeeder::class);

        $routes = [
            '/' => 'Find the Time Your Practice Is Losing.',
            '/about' => 'Better Systems Start With Understanding Your Workflows.',
            '/services' => 'Practical Automation Recommendations for Accountancy Practices.',
            '/practice-automation-audit' => 'Your Practice Automation Audit.',
            '/how-it-works' => 'A Clear Process. Practical Recommendations. No Pressure.',
            '/pricing' => 'Practice Automation Audit Pricing',
            '/hours-audit-calculator' => 'The Hours Audit Calculator.',
            '/book-a-discovery-call' => 'Book a Free 20-Minute Discovery Call.',
            '/insights' => 'Insights for UK Accountancy Practices',
            '/insights/five-administrative-workflows-accountancy-practices-should-review' => 'Five Administrative Workflows Accountancy Practices Should Review',
            '/contact' => 'Speak With Firmery',
            '/privacy-policy' => 'Privacy Policy',
            '/terms-conditions' => 'Terms &amp; Conditions',
            '/cookie-policy' => 'Cookie Policy',
        ];

        foreach ($routes as $uri => $expectedText) {
            $response = $this->get($uri);
            $response->assertStatus(200);
            $response->assertSee($expectedText, false);
        }
    }

    public function test_unknown_insight_slug_returns_404(): void
    {
        $this->get('/insights/non-existent-article')->assertStatus(404);
    }

    public function test_contact_form_validates_required_fields(): void
    {
        $response = $this->post('/contact', []);

        $response->assertSessionHasErrors([
            'full_name',
            'business_email',
            'company_name',
            'phone_number',
            'team_size',
            'enquiry_type',
            'message',
        ]);
    }

    public function test_contact_form_persists_enquiry_and_redirects(): void
    {
        $payload = [
            'full_name' => 'Sarah Jenkins',
            'business_email' => 'sarah@jenkinsllp.co.uk',
            'company_name' => 'Jenkins Accountancy LLP',
            'phone_number' => '020 7946 0000',
            'team_size' => '3-10',
            'enquiry_type' => 'audit',
            'message' => 'We would like to book a Pro Practice Automation Audit for our 6-person team.',
        ];

        $response = $this->post('/contact', $payload);

        $response->assertRedirect('/contact');
        $response->assertSessionHas('status');

        $this->assertDatabaseHas('enquiries', [
            'business_email' => 'sarah@jenkinsllp.co.uk',
            'company_name' => 'Jenkins Accountancy LLP',
            'team_size' => '3-10',
            'enquiry_type' => 'audit',
        ]);
        $this->assertSame(1, Enquiry::count());
    }

    public function test_migrate_route_runs_migrations(): void
    {
        $response = $this->get('/migrate');

        $response->assertStatus(200)
            ->assertJson(['status' => 'ok']);
    }

    public function test_seed_route_seeds_admin_and_insights(): void
    {
        $response = $this->get('/seed');

        $response->assertStatus(200)
            ->assertJson(['status' => 'ok']);

        $this->assertDatabaseHas('users', ['email' => 'azeem@firmery.co.uk']);
        $this->assertDatabaseHas('insights', ['slug' => 'five-administrative-workflows-accountancy-practices-should-review']);
    }
}
