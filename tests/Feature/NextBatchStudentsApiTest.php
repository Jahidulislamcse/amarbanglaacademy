<?php

namespace Tests\Feature;

use App\Models\Batch;
use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NextBatchStudentsApiTest extends TestCase
{
    use RefreshDatabase;

    protected Course $course;

    protected function setUp(): void
    {
        parent::setUp();

        $this->course = Course::create([
            'title' => 'Journalism, Media Law and News Presentation',
            'bangla_title' => 'সাংবাদিকতা, আইন ও উপস্থাপনা',
            'slug' => 'journalism-law-presentation',
            'subtitle' => 'লাইভ কোর্স',
            'description' => 'কোর্স বিবরণী...',
            'regular_price' => 3000,
            'discount_price' => 999,
        ]);
    }

    public function test_returns_enrolled_students_name_and_phone_for_upcoming_next_batch(): void
    {
        $runningBatch = Batch::create([
            'course_id' => $this->course->id,
            'name' => '১ম ব্যাচ',
            'batch_number' => 1,
            'status' => 'running',
            'enrollment_open' => false,
            'is_active' => true,
        ]);

        $nextBatch = Batch::create([
            'course_id' => $this->course->id,
            'name' => '২য় ব্যাচ',
            'batch_number' => 2,
            'status' => 'upcoming',
            'enrollment_open' => true,
            'is_active' => true,
            'start_date' => '2026-12-15',
        ]);

        // Student in running batch (should NOT appear)
        Enrollment::create([
            'course_id' => $this->course->id,
            'batch_id' => $runningBatch->id,
            'student_name' => 'পুরাতন ব্যাচ ছাত্র',
            'student_email' => 'old@example.com',
            'student_phone' => '01700000001',
            'status' => 'active',
            'enrolled_at' => now()->subDays(5),
        ]);

        // Active student in next batch (should appear)
        Enrollment::create([
            'course_id' => $this->course->id,
            'batch_id' => $nextBatch->id,
            'student_name' => 'রহিম উদ্দিন',
            'student_email' => 'rahim@example.com',
            'student_phone' => '01711111111',
            'status' => 'active',
            'enrolled_at' => now()->subHour(),
        ]);

        // Completed student in next batch (should appear)
        Enrollment::create([
            'course_id' => $this->course->id,
            'batch_id' => $nextBatch->id,
            'student_name' => 'করিম আহমেদ',
            'student_email' => 'karim@example.com',
            'student_phone' => '01822222222',
            'status' => 'completed',
            'enrolled_at' => now(),
        ]);

        // Pending student in next batch (should NOT appear)
        Enrollment::create([
            'course_id' => $this->course->id,
            'batch_id' => $nextBatch->id,
            'student_name' => 'পেন্ডিং ছাত্র',
            'student_email' => 'pending@example.com',
            'student_phone' => '01933333333',
            'status' => 'pending',
            'enrolled_at' => now(),
        ]);

        $response = $this->getJson('/api/next-batch/students');

        $response->assertStatus(200)
            ->assertHeader('Access-Control-Allow-Origin', '*')
            ->assertJson([
                'success' => true,
                'batch' => [
                    'id' => $nextBatch->id,
                    'name' => '২য় ব্যাচ',
                    'batch_number' => 2,
                    'status' => 'upcoming',
                    'enrollment_open' => true,
                    'total_enrolled' => 2,
                ],
            ])
            ->assertJsonCount(2, 'students')
            ->assertJsonFragment(['name' => 'রহিম উদ্দিন', 'phone' => '01711111111'])
            ->assertJsonFragment(['name' => 'করিম আহমেদ', 'phone' => '01822222222'])
            ->assertJsonMissing(['name' => 'পুরাতন ব্যাচ ছাত্র'])
            ->assertJsonMissing(['name' => 'পেন্ডিং ছাত্র'])
            ->assertJsonMissing(['student_email' => 'rahim@example.com']);
    }

    public function test_falls_back_to_open_enrollment_batch_when_no_upcoming_batch_exists(): void
    {
        $closedBatch = Batch::create([
            'course_id' => $this->course->id,
            'name' => '১ম ব্যাচ',
            'batch_number' => 1,
            'status' => 'completed',
            'enrollment_open' => false,
            'is_active' => true,
        ]);

        $openBatch = Batch::create([
            'course_id' => $this->course->id,
            'name' => '২য় ব্যাচ',
            'batch_number' => 2,
            'status' => 'running',
            'enrollment_open' => true,
            'is_active' => true,
        ]);

        Enrollment::create([
            'course_id' => $this->course->id,
            'batch_id' => $openBatch->id,
            'student_name' => 'সাদিয়া ইসলাম',
            'student_email' => 'sadia@example.com',
            'student_phone' => '01644444444',
            'status' => 'active',
            'enrolled_at' => now(),
        ]);

        $response = $this->getJson('/api/next-batch/students');

        $response->assertStatus(200)
            ->assertJsonPath('batch.id', $openBatch->id)
            ->assertJsonPath('batch.total_enrolled', 1)
            ->assertJsonFragment(['name' => 'সাদিয়া ইসলাম', 'phone' => '01644444444']);
    }

    public function test_can_filter_by_batch_number_query_parameter(): void
    {
        $batch1 = Batch::create([
            'course_id' => $this->course->id,
            'name' => '১ম ব্যাচ',
            'batch_number' => 1,
            'status' => 'running',
            'enrollment_open' => false,
            'is_active' => true,
        ]);

        Batch::create([
            'course_id' => $this->course->id,
            'name' => '২য় ব্যাচ',
            'batch_number' => 2,
            'status' => 'upcoming',
            'enrollment_open' => true,
            'is_active' => true,
        ]);

        Enrollment::create([
            'course_id' => $this->course->id,
            'batch_id' => $batch1->id,
            'student_name' => 'ব্যাচ ১ ছাত্র',
            'student_email' => 'batch1@example.com',
            'student_phone' => '01555555555',
            'status' => 'active',
            'enrolled_at' => now(),
        ]);

        $response = $this->getJson('/api/next-batch/students?batch_number=1');

        $response->assertStatus(200)
            ->assertJsonPath('batch.id', $batch1->id)
            ->assertJsonFragment(['name' => 'ব্যাচ ১ ছাত্র', 'phone' => '01555555555']);
    }

    public function test_returns_empty_payload_when_no_active_batch_exists(): void
    {
        $response = $this->getJson('/api/next-batch/students');

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'batch' => null,
                'students' => [],
            ]);
    }

    public function test_respects_optional_portal_api_key_when_configured(): void
    {
        config(['services.portal.api_key' => 'secret-portal-key-123']);

        Batch::create([
            'course_id' => $this->course->id,
            'name' => '২য় ব্যাচ',
            'batch_number' => 2,
            'status' => 'upcoming',
            'enrollment_open' => true,
            'is_active' => true,
        ]);

        // Missing key
        $this->getJson('/api/next-batch/students')->assertStatus(401);

        // Wrong key
        $this->getJson('/api/next-batch/students', ['X-API-Key' => 'wrong'])->assertStatus(401);

        // Valid header key
        $this->getJson('/api/next-batch/students', ['X-API-Key' => 'secret-portal-key-123'])
            ->assertStatus(200)
            ->assertJsonPath('success', true);

        // Valid query param key
        $this->getJson('/api/next-batch/students?api_key=secret-portal-key-123')
            ->assertStatus(200)
            ->assertJsonPath('success', true);
    }

    public function test_cors_preflight_options_request_succeeds(): void
    {
        $response = $this->options('/api/next-batch/students');

        $response->assertStatus(204)
            ->assertHeader('Access-Control-Allow-Origin', '*');
    }
}
