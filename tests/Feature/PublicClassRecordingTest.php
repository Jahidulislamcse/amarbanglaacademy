<?php

namespace Tests\Feature;

use App\Models\Batch;
use App\Models\Course;
use App\Models\LiveMeeting;
use App\Models\User;
use Database\Seeders\LmsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PublicClassRecordingTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_toggle_public_class_recording_and_show_it_on_landing_page(): void
    {
        $this->seed(LmsSeeder::class);

        $admin = User::firstOrCreate(
            ['email' => 'admin@amarbanglaacademy.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ]
        );

        $course = Course::firstOrFail();
        $batch = Batch::firstOrFail();

        $meeting = LiveMeeting::create([
            'course_id' => $course->id,
            'batch_id' => $batch->id,
            'title' => 'ডেমো ক্লাস ১: সাংবাদিকতার মূলনীতি',
            'platform' => 'zoom',
            'meeting_url' => 'https://zoom.us/j/123456789',
            'starts_at' => now()->subDay(),
            'has_recording' => false,
            'is_public_recording' => false,
            'status' => 'scheduled',
        ]);

        // Initially not shown on landing page
        $this->get('/')
            ->assertOk()
            ->assertDontSee('public-class-recordings')
            ->assertDontSee('ডেমো ক্লাস ১: সাংবাদিকতার মূলনীতি');

        $this->actingAs($admin);

        // Admin saves recording and marks it public
        $this->postJson('/admin/meetings/' . $meeting->id . '/recording', [
            'recording_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'recording_duration' => '৪৫ মিনিট',
            'recording_notes' => 'সাংবাদিকতার নৈতিকতা ও সংবাদ লেখার কৌশল।',
            'is_public_recording' => true,
        ])->assertOk()
          ->assertJsonPath('success', true)
          ->assertJsonPath('meeting.is_public_recording', true);

        // Now landing page shows it publicly (using privacy-enhanced youtube-nocookie & no raw watch link)
        $this->get('/')
            ->assertOk()
            ->assertSee('public-class-recordings')
            ->assertSee('aba-demo-floating-chip')
            ->assertSee('ফ্রি ডেমো ক্লাস দেখুন')
            ->assertSee('ডেমো ক্লাস ১: সাংবাদিকতার মূলনীতি')
            ->assertSee('https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ?rel=0')
            ->assertSee('https://i.ytimg.com/vi/dQw4w9WgXcQ/maxresdefault.jpg')
            ->assertDontSee('https://www.youtube.com/watch?v=dQw4w9WgXcQ');

        // Admin toggles it back to private without page reload
        $this->postJson('/admin/meetings/' . $meeting->id . '/toggle-public-recording')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('meeting.is_public_recording', false);

        $this->get('/')
            ->assertOk()
            ->assertDontSee('public-class-recordings')
            ->assertDontSee('aba-demo-floating-chip');

        // Dedicated /demo-class landing page when empty
        $this->get('/demo-class')
            ->assertOk()
            ->assertDontSee('public-class-recordings');

        // Re-enable public recording and verify dedicated /demo-class page shows only the public video feature
        $this->postJson('/admin/meetings/' . $meeting->id . '/toggle-public-recording')
            ->assertOk()
            ->assertJsonPath('meeting.is_public_recording', true);

        $this->get('/demo-class')
            ->assertOk()
            ->assertSee('public-class-recordings')
            ->assertSee('ডেমো ক্লাস ১: সাংবাদিকতার মূলনীতি')
            ->assertSee('https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ?rel=0')
            ->assertDontSee('https://www.youtube.com/watch?v=dQw4w9WgXcQ')
            ->assertDontSee('aba-demo-floating-chip');
    }
}
