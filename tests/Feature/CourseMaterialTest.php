<?php

namespace Tests\Feature;

use App\Models\Batch;
use App\Models\Course;
use App\Models\CourseMaterial;
use App\Models\Enrollment;
use App\Models\LiveMeeting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CourseMaterialTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $student;
    protected User $otherStudent;
    protected Course $course;
    protected Batch $batch1;
    protected Batch $batch2;
    protected Enrollment $enrollment;
    protected LiveMeeting $meeting;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');

        $this->admin = User::create([
            'name' => 'এডমিন ব্যবহারকারী',
            'email' => 'admin@amarbanglaacademy.com',
            'role' => 'admin',
            'password' => Hash::make('AdminPass#2026'),
        ]);

        $this->course = Course::create([
            'title' => 'Journalism, Media Law and News Presentation',
            'bangla_title' => 'সাংবাদিকতা, আইন ও উপস্থাপনা',
            'slug' => 'journalism-law-presentation',
            'subtitle' => '১ম ব্যাচে সরাসরি লাইভ ক্লাস',
            'description' => 'কোর্স বিবরণী...',
            'regular_price' => 3000,
            'discount_price' => 999,
            'is_live_now' => false,
        ]);

        $this->batch1 = Batch::create([
            'course_id' => $this->course->id,
            'name' => '১ম ব্যাচ',
            'batch_number' => 1,
            'enrollment_open' => false,
            'status' => 'running',
            'is_active' => true,
        ]);

        $this->batch2 = Batch::create([
            'course_id' => $this->course->id,
            'name' => '২য় ব্যাচ',
            'batch_number' => 2,
            'enrollment_open' => true,
            'status' => 'upcoming',
            'is_active' => true,
        ]);

        $this->student = User::create([
            'name' => 'সাকিব আহমেদ',
            'email' => 'sakib@example.com',
            'phone' => '01711223344',
            'username' => '01711223344',
            'role' => 'student',
            'password' => Hash::make('StudentPass#2026'),
        ]);

        $this->enrollment = Enrollment::create([
            'user_id' => $this->student->id,
            'course_id' => $this->course->id,
            'batch_id' => $this->batch1->id,
            'student_name' => 'সাকিব আহমেদ',
            'student_email' => 'sakib@example.com',
            'student_phone' => '01711223344',
            'status' => 'active',
        ]);

        $this->otherStudent = User::create([
            'name' => 'তানভীর হাসান',
            'email' => 'tanvir@example.com',
            'phone' => '01911223344',
            'username' => '01911223344',
            'role' => 'student',
            'password' => Hash::make('StudentPass#2026'),
        ]);

        $this->meeting = LiveMeeting::create([
            'course_id' => $this->course->id,
            'batch_id' => $this->batch1->id,
            'title' => 'ক্লাস ১: সাংবাদিকতার পরিচিতি ও মৌলিক নীতিমালা',
            'meeting_url' => 'https://zoom.us/j/1234567890',
            'platform' => 'zoom',
            'starts_at' => now()->subDay(),
            'status' => 'completed',
            'has_recording' => true,
            'recording_url' => 'https://youtu.be/dQw4w9WgXcQ',
        ]);
    }

    public function test_admin_can_upload_pdf_doc_and_pptx_materials_under_class(): void
    {
        // 1. Upload PDF
        $pdfFile = UploadedFile::fake()->create('lecture-01.pdf', 1024, 'application/pdf');
        $resPdf = $this->actingAs($this->admin)->post(route('admin.meetings.materials.store', $this->meeting->id), [
            'file' => $pdfFile,
            'title' => 'লেকচার শিট - ক্লাস ১',
            'description' => 'সাংবাদিকতার মৌলিক ধারণা ও নীতিমালার লেকচার শিট।',
        ]);

        $resPdf->assertStatus(200);
        $resPdf->assertJson(['success' => true]);

        $this->assertDatabaseHas('course_materials', [
            'live_meeting_id' => $this->meeting->id,
            'title' => 'লেকচার শিট - ক্লাস ১',
            'file_name' => 'lecture-01.pdf',
            'file_type' => 'pdf',
        ]);

        // 2. Upload DOCX
        $docFile = UploadedFile::fake()->create('assignment-guide.docx', 512, 'application/vnd.openxmlformats-officedocument.wordprocessingml.document');
        $resDoc = $this->actingAs($this->admin)->post(route('admin.meetings.materials.store', $this->meeting->id), [
            'file' => $docFile,
            'title' => 'ব্যবহারিক অ্যাসাইনমেন্ট গাইডলাইন',
        ]);
        $resDoc->assertStatus(200);
        $resDoc->assertJson(['success' => true]);

        $this->assertDatabaseHas('course_materials', [
            'live_meeting_id' => $this->meeting->id,
            'title' => 'ব্যবহারিক অ্যাসাইনমেন্ট গাইডলাইন',
            'file_type' => 'docx',
        ]);

        // 3. Upload PPTX
        $pptFile = UploadedFile::fake()->create('presentation-slides.pptx', 2048, 'application/vnd.openxmlformats-officedocument.presentationml.presentation');
        $resPpt = $this->actingAs($this->admin)->post(route('admin.meetings.materials.store', $this->meeting->id), [
            'file' => $pptFile,
            'title' => 'ক্লাস স্লাইড ডেক',
        ]);
        $resPpt->assertStatus(200);
        $resPpt->assertJson(['success' => true]);

        $this->assertDatabaseHas('course_materials', [
            'live_meeting_id' => $this->meeting->id,
            'title' => 'ক্লাস স্লাইড ডেক',
            'file_type' => 'pptx',
        ]);

        $this->assertEquals(3, $this->meeting->materials()->count());
    }

    public function test_upload_material_validation_rejects_invalid_file_types(): void
    {
        $exeFile = UploadedFile::fake()->create('malicious.exe', 100);

        $res = $this->actingAs($this->admin)->post(route('admin.meetings.materials.store', $this->meeting->id), [
            'file' => $exeFile,
        ], ['Accept' => 'application/json']);

        $res->assertStatus(422);
        $res->assertJsonValidationErrors(['file']);
    }

    public function test_admin_can_fetch_and_delete_materials_via_ajax(): void
    {
        $pdfFile = UploadedFile::fake()->create('handout.pdf', 500, 'application/pdf');
        $this->actingAs($this->admin)->post(route('admin.meetings.materials.store', $this->meeting->id), [
            'file' => $pdfFile,
            'title' => 'হ্যান্ডআউট',
        ]);

        $material = CourseMaterial::first();
        $this->assertNotNull($material);

        // Fetch index via AJAX
        $indexRes = $this->actingAs($this->admin)->get(route('admin.meetings.materials.index', $this->meeting->id), [
            'Accept' => 'application/json',
        ]);
        $indexRes->assertStatus(200);
        $indexRes->assertJsonFragment(['title' => 'হ্যান্ডআউট']);

        // Delete material
        $delRes = $this->actingAs($this->admin)->delete(route('admin.materials.destroy', $material->id), [], [
            'Accept' => 'application/json',
        ]);
        $delRes->assertStatus(200);
        $delRes->assertJson(['success' => true]);

        $this->assertDatabaseMissing('course_materials', ['id' => $material->id]);
        Storage::disk('public')->assertMissing($material->file_path);
    }

    public function test_enrolled_student_can_view_and_download_class_materials(): void
    {
        $pdfFile = UploadedFile::fake()->create('notes.pdf', 300, 'application/pdf');
        $this->actingAs($this->admin)->post(route('admin.meetings.materials.store', $this->meeting->id), [
            'file' => $pdfFile,
            'title' => 'ক্লাস ১ পূর্ণাঙ্গ নোটস',
        ]);

        $material = CourseMaterial::first();

        // 1. Student can view PDF inline
        $viewRes = $this->actingAs($this->student)->get(route('student.materials.view', $material->id));
        $viewRes->assertStatus(200);
        $this->assertStringContainsString('application/pdf', $viewRes->headers->get('Content-Type'));

        // 2. Student can download material
        $downRes = $this->actingAs($this->student)->get(route('student.materials.download', $material->id));
        $downRes->assertStatus(200);
        $this->assertStringContainsString('attachment', $downRes->headers->get('Content-Disposition'));
        $this->assertEquals(1, $material->fresh()->download_count);

        // 3. Materials are visible on student dashboard
        $dashRes = $this->actingAs($this->student)->get(route('student.dashboard'));
        $dashRes->assertStatus(200);
        $dashRes->assertSee('ক্লাস ১ পূর্ণাঙ্গ নোটস');

        // 4. Materials are visible on student recording player
        $watchRes = $this->actingAs($this->student)->get(route('student.recordings.watch', $this->meeting->id));
        $watchRes->assertStatus(200);
        $watchRes->assertSee('ক্লাস ১ পূর্ণাঙ্গ নোটস');
        $watchRes->assertSee('সরাসরি দেখুন');
        $watchRes->assertSee('ডাউনলোড');
    }

    public function test_unenrolled_student_cannot_view_or_download_materials(): void
    {
        $pdfFile = UploadedFile::fake()->create('confidential.pdf', 300, 'application/pdf');
        $this->actingAs($this->admin)->post(route('admin.meetings.materials.store', $this->meeting->id), [
            'file' => $pdfFile,
            'title' => 'কনফিডেনশিয়াল নোটস',
        ]);

        $material = CourseMaterial::first();

        // Unenrolled student gets 403
        $viewRes = $this->actingAs($this->otherStudent)->get(route('student.materials.view', $material->id));
        $viewRes->assertStatus(403);

        $downRes = $this->actingAs($this->otherStudent)->get(route('student.materials.download', $material->id));
        $downRes->assertStatus(403);

        // Guest is redirected to login
        auth()->logout();
        $guestRes = $this->get(route('student.materials.download', $material->id));
        $guestRes->assertRedirect(route('login'));
    }

    public function test_student_in_different_batch_cannot_access_other_batch_materials(): void
    {
        // Enrolled otherStudent in Batch 2
        Enrollment::create([
            'user_id' => $this->otherStudent->id,
            'course_id' => $this->course->id,
            'batch_id' => $this->batch2->id,
            'student_name' => 'তানভীর হাসান',
            'student_email' => 'tanvir@example.com',
            'student_phone' => '01911223344',
            'status' => 'active',
        ]);

        $pdfFile = UploadedFile::fake()->create('batch1-exclusive.pdf', 300, 'application/pdf');
        $this->actingAs($this->admin)->post(route('admin.meetings.materials.store', $this->meeting->id), [
            'file' => $pdfFile,
            'title' => '১ম ব্যাচ এক্সক্লুসিভ নোটস',
        ]);

        $material = CourseMaterial::first();

        // Batch 2 student cannot access Batch 1 meeting's material
        $res = $this->actingAs($this->otherStudent)->get(route('student.materials.download', $material->id));
        $res->assertStatus(403);
    }
}
