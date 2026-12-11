<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\VisitorLog;
use Database\Seeders\LmsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class VisitorTrackingTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(LmsSeeder::class);

        $this->admin = User::firstOrCreate(
            ['email' => 'admin@amarbanglaacademy.com'],
            [
                'name' => 'এডমিন',
                'role' => 'admin',
                'password' => Hash::make('AdminPass#2026'),
            ]
        );
    }

    public function test_public_website_visit_is_logged_with_time_device_and_ip(): void
    {
        $this->withHeaders([
            'User-Agent' => 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_0 like Mac OS X) AppleWebKit/605.1.15 Mobile/15E148 Safari/604.1',
            'Referer' => 'https://facebook.com/',
        ])->get('/')->assertStatus(200);

        $this->assertDatabaseHas('visitor_logs', [
            'path' => '/',
            'device_type' => 'Mobile',
            'browser' => 'Safari',
            'referer' => 'https://facebook.com/',
        ]);

        $log = VisitorLog::latest('id')->first();
        $this->assertNotNull($log->visited_at);
        $this->assertNotEmpty($log->ip_address);
    }

    public function test_admin_and_api_requests_are_not_logged_as_website_visitors(): void
    {
        $this->actingAs($this->admin)->get(route('admin.visitors.index'))->assertStatus(200);
        $this->getJson('/api/next-batch/students')->assertStatus(200);

        $this->assertEquals(0, VisitorLog::count());
    }

    public function test_admin_can_view_and_filter_visitor_list_with_time(): void
    {
        $this->withHeaders([
            'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 Chrome/122.0.0.0 Safari/537.36',
        ])->get('/')->assertStatus(200);

        $this->withHeaders([
            'User-Agent' => 'Mozilla/5.0 (Linux; Android 14) Mobile Safari/537.36',
        ])->get('/live-classes')->assertStatus(200);

        $response = $this->actingAs($this->admin)->get(route('admin.visitors.index'));
        $response->assertStatus(200);
        $response->assertSee('ওয়েবসাইট ভিজিটর তালিকা ও ভিজিটের সময়');
        $response->assertSee('/live-classes');
        $response->assertSee('Desktop');
        $response->assertSee('Mobile');

        // Filter by device=Mobile
        $mobileOnly = $this->actingAs($this->admin)->get(route('admin.visitors.index', ['device' => 'Mobile']));
        $mobileOnly->assertStatus(200);
        $mobileOnly->assertSee('/live-classes');
    }

    public function test_admin_can_clear_visitor_logs(): void
    {
        $this->get('/')->assertStatus(200);
        $this->assertEquals(1, VisitorLog::count());

        $this->actingAs($this->admin)
            ->delete(route('admin.visitors.clear'))
            ->assertRedirect(route('admin.visitors.index'));

        $this->assertEquals(0, VisitorLog::count());
    }

    public function test_guest_is_redirected_from_admin_visitors(): void
    {
        $this->get(route('admin.visitors.index'))->assertRedirect(route('admin.login'));
    }

    public function test_registered_visitor_is_shown_with_name_and_filterable_from_new_visitors(): void
    {
        $student = User::create([
            'name' => 'তানভীর আহমেদ',
            'email' => 'tanvir@example.com',
            'phone' => '01788990011',
            'role' => 'student',
            'password' => Hash::make('Pass#1234'),
        ]);

        // 1. Registered student visits landing page (authenticated)
        $this->actingAs($student)->get('/')->assertStatus(200)
            ->assertCookie('aba_uid', (string) $student->id);

        // 2. Guest (new visitor) visits /exams
        auth()->logout();
        $this->get('/exams')->assertStatus(200);

        // 3. Returning registered student visits /live-classes via aba_uid cookie while logged out
        $this->withCookie('aba_uid', (string) $student->id)->get('/live-classes')->assertStatus(200);

        // Admin sees both registered visitor with name and new visitor
        $allRes = $this->actingAs($this->admin)->get(route('admin.visitors.index'));
        $allRes->assertStatus(200);
        $allRes->assertSee('তানভীর আহমেদ');
        $allRes->assertSee('নিবন্ধিত');
        $allRes->assertSee('নতুন ভিজিটর');

        // Filter: new visitors only
        $newRes = $this->actingAs($this->admin)->get(route('admin.visitors.index', ['type' => 'new']));
        $newRes->assertStatus(200);
        $newRes->assertSee('/exams');
        $newRes->assertDontSee('তানভীর আহমেদ');

        // Filter: registered visitors only + search by name
        $regRes = $this->actingAs($this->admin)->get(route('admin.visitors.index', ['type' => 'registered', 'search' => 'তানভীর']));
        $regRes->assertStatus(200);
        $regRes->assertSee('তানভীর আহমেদ');
        $regRes->assertDontSee('/exams');
    }

    public function test_duplicate_visits_from_same_ip_and_path_today_are_deduplicated(): void
    {
        $this->withHeaders(['User-Agent' => 'Mozilla/5.0 Edg/122.0'])->get('/')->assertStatus(200);
        $this->withHeaders(['User-Agent' => 'Mozilla/5.0 Edg/122.0'])->get('/')->assertStatus(200);
        $this->withHeaders(['User-Agent' => 'Mozilla/5.0 Edg/122.0'])->get('/')->assertStatus(200);

        $this->assertEquals(1, VisitorLog::where('path', '/')->count());
    }
}
