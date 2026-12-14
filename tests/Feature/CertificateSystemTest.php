<?php

namespace Tests\Feature;

use App\Models\Batch;
use App\Models\Certificate;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CertificateSystemTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $student;
    protected Course $course;
    protected Batch $batch;
    protected Enrollment $enrollment;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'name' => 'এডমিন ব্যবহারকারী',
            'email' => 'admin@amarbanglaacademy.com',
            'role' => 'admin',
            'password' => Hash::make('AdminPass#2026'),
        ]);

        $this->student = User::create([
            'name' => 'মো: জাহিদুল ইসলাম',
            'email' => 'zahid@example.com',
            'phone' => '01711223344',
            'role' => 'student',
            'password' => Hash::make('StudentPass#2026'),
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
            'has_certificate' => true,
        ]);

        $this->batch = Batch::create([
            'course_id' => $this->course->id,
            'name' => '১ম ব্যাচ',
            'batch_number' => 1,
            'enrollment_open' => true,
            'status' => 'running',
            'is_active' => true,
        ]);

        $this->enrollment = Enrollment::create([
            'user_id' => $this->student->id,
            'course_id' => $this->course->id,
            'batch_id' => $this->batch->id,
            'student_name' => 'মো: জাহিদুল ইসলাম',
            'student_email' => 'zahid@example.com',
            'student_phone' => '01711223344',
            'status' => 'active',
            'amount_paid' => 999,
            'payment_status' => 'paid',
            'enrolled_at' => now(),
        ]);
    }

    public function test_admin_can_view_certificate_management_page(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.certificates.index'));

        $response->assertStatus(200);
        $response->assertSee('সার্টিফিকেট ও সনদপত্র প্রদান');
        $response->assertSee('মো: জাহিদুল ইসলাম');
        $response->assertSee('১ম ব্যাচ');
    }

    public function test_guest_is_redirected_to_admin_login(): void
    {
        $guestResponse = $this->get(route('admin.certificates.index'));
        $guestResponse->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_issue_certificate_for_student(): void
    {
        $response = $this->actingAs($this->admin)->post(route('admin.certificates.issue'), [
            'enrollment_id' => $this->enrollment->id,
            'student_name' => 'মো: জাহিদুল ইসলাম (সাংবাদিক)',
            'grade_text' => 'কৃতিত্বের সাথে উত্তীর্ণ',
            'attendance_percentage' => 95,
            'issue_date' => '2026-11-29',
            'notes' => 'বিশেষ কৃতিত্বের জন্য অনুমোদিত।',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('certificates', [
            'enrollment_id' => $this->enrollment->id,
            'user_id' => $this->student->id,
            'course_id' => $this->course->id,
            'batch_id' => $this->batch->id,
            'student_name' => 'মো: জাহিদুল ইসলাম (সাংবাদিক)',
            'grade_text' => 'কৃতিত্বের সাথে উত্তীর্ণ',
            'attendance_percentage' => 95,
            'status' => 'issued',
        ]);

        $certificate = Certificate::where('enrollment_id', $this->enrollment->id)->first();
        $this->assertNotNull($certificate);
        $this->assertStringStartsWith('ABA-2026-', $certificate->certificate_number);
    }

    public function test_admin_can_issue_certificate_via_ajax(): void
    {
        $response = $this->actingAs($this->admin)->postJson(route('admin.certificates.issue'), [
            'enrollment_id' => $this->enrollment->id,
            'student_name' => 'মো: জাহিদুল ইসলাম',
            'grade_text' => 'প্রথম বিভাগ (A+)',
            'attendance_percentage' => 100,
            'issue_date' => '2026-11-29',
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
        ]);
        $response->assertJsonStructure([
            'success',
            'message',
            'certificate' => ['id', 'certificate_number', 'student_name'],
            'certificate_url',
            'verify_url',
        ]);
    }

    public function test_admin_can_revoke_and_reissue_certificate(): void
    {
        $cert = Certificate::create([
            'certificate_number' => Certificate::generateCertificateNumber($this->batch->id),
            'enrollment_id' => $this->enrollment->id,
            'user_id' => $this->student->id,
            'course_id' => $this->course->id,
            'batch_id' => $this->batch->id,
            'student_name' => $this->student->name,
            'course_title' => $this->course->bangla_title,
            'batch_name' => $this->batch->name,
            'issue_date' => Carbon::today(),
            'status' => 'issued',
            'attendance_percentage' => 90,
            'grade_text' => 'কৃতিত্বের সাথে উত্তীর্ণ',
        ]);

        // Revoke
        $revokeResponse = $this->actingAs($this->admin)->post(route('admin.certificates.revoke', $cert->id));
        $revokeResponse->assertRedirect();
        $this->assertEquals('revoked', $cert->fresh()->status);

        // Reissue
        $reissueResponse = $this->actingAs($this->admin)->post(route('admin.certificates.reissue', $cert->id));
        $reissueResponse->assertRedirect();
        $this->assertEquals('issued', $cert->fresh()->status);
    }

    public function test_public_verification_page_verifies_valid_certificate(): void
    {
        $cert = Certificate::create([
            'certificate_number' => 'ABA-2026-B1-TEST01',
            'enrollment_id' => $this->enrollment->id,
            'user_id' => $this->student->id,
            'course_id' => $this->course->id,
            'batch_id' => $this->batch->id,
            'student_name' => 'মো: জাহিদুল ইসলাম',
            'course_title' => 'সাংবাদিকতা, আইন ও উপস্থাপনা',
            'batch_name' => '১ম ব্যাচ',
            'issue_date' => Carbon::parse('2026-11-29'),
            'status' => 'issued',
            'attendance_percentage' => 92,
            'grade_text' => 'কৃতিত্বের সাথে উত্তীর্ণ',
        ]);

        $response = $this->get(route('certificates.verify', 'ABA-2026-B1-TEST01'));

        $response->assertStatus(200);
        $response->assertSee('VERIFIED');
        $response->assertSee('VALID');
        $response->assertSee('মো: জাহিদুল ইসলাম');
        $response->assertSee('সাংবাদিকতা, আইন ও উপস্থাপনা');
        $response->assertSee('ABA-2026-B1-TEST01');
        $response->assertSee('Journalists Care and Capacity Foundation');
        $response->assertSee('NC26-7RQ30ZJCBB');
        $response->assertDontSee('ন্যাশনাল জার্নালিস্ট ক্লাব');
        $response->assertSee('Journalists Care and Capacity Foundation (NC26-7RQ30ZJCBB)-এর অনুমোদন সম্পূর্ণরূপে সম্পন্ন হয়ে সনদপত্রে যুক্ত হওয়ার পর সার্টিফিকেটটি ডাউনলোড করার জন্য আমরা পরামর্শ দিচ্ছি।');
    }

    public function test_public_verification_page_returns_404_for_invalid_certificate_number(): void
    {
        $response = $this->get(route('certificates.verify', 'ABA-2026-INVALID-000'));

        $response->assertStatus(404);
        $response->assertSee('সনদপত্রটি খুঁজে পাওয়া যায়নি');
        $response->assertSee('ABA-2026-INVALID-000');
    }

    public function test_public_show_renders_printable_landscape_certificate(): void
    {
        $cert = Certificate::create([
            'certificate_number' => 'ABA-2026-B1-PRINT01',
            'enrollment_id' => $this->enrollment->id,
            'user_id' => $this->student->id,
            'course_id' => $this->course->id,
            'batch_id' => $this->batch->id,
            'student_name' => 'মো: জাহিদুল ইসলাম',
            'course_title' => 'সাংবাদিকতা, আইন ও উপস্থাপনা',
            'batch_name' => '১ম ব্যাচ',
            'issue_date' => Carbon::parse('2026-11-29'),
            'status' => 'issued',
            'attendance_percentage' => 95,
            'grade_text' => 'কৃতিত্বের সাথে উত্তীর্ণ',
        ]);

        $response = $this->get(route('certificates.show', 'ABA-2026-B1-PRINT01'));

        $response->assertStatus(200);
        $response->assertSee('Certificate of Completion');
        $response->assertSee('আমার বাংলা একাডেমি');
        $response->assertSee('Journalists Care and Capacity Foundation');
        $response->assertSee('NC26-7RQ30ZJCBB');
        $response->assertSee('certGuilloche');
        $response->assertSee('১ মাস মেয়াদী');
        $response->assertSee('297mm');
        $response->assertSee('210mm');
        $response->assertDontSee('ন্যাশনাল জার্নালিস্ট ক্লাব');
        $response->assertDontSee('NJC APPROVED');
        $response->assertSee('Journalists Care and Capacity Foundation (NC26-7RQ30ZJCBB)-এর অনুমোদন সম্পূর্ণরূপে সম্পন্ন হয়ে সনদপত্রে যুক্ত হওয়ার পর সার্টিফিকেটটি ডাউনলোড করার জন্য আমরা পরামর্শ দিচ্ছি।');
        $response->assertSee('সাংবাদিক নাজীর আহম্মেদ খান');
        $response->assertSee('ব্যারিস্টার মেহেদী হাসান');
        $response->assertSee('আরিফুল হক সরকার');
        $response->assertSee('Ariful Haq Sorkar');
        $response->assertSee('মো: জাহিদুল ইসলাম');
        $response->assertSee('ফটোকার্ড তৈরি করুন');
        $response->assertSee('certPhotocardModal');
        $response->assertSee('ফটোকার্ড ডাউনলোড করুন (PNG)');
        $response->assertSee('ABA-2026-B1-PRINT01');
        $response->assertDontSee('হাজিরা:');
    }

    public function test_student_dashboard_displays_certificate_when_issued(): void
    {
        Certificate::create([
            'certificate_number' => 'ABA-2026-B1-DASH01',
            'enrollment_id' => $this->enrollment->id,
            'user_id' => $this->student->id,
            'course_id' => $this->course->id,
            'batch_id' => $this->batch->id,
            'student_name' => 'মো: জাহিদুল ইসলাম',
            'course_title' => 'সাংবাদিকতা, আইন ও উপস্থাপনা',
            'batch_name' => '১ম ব্যাচ',
            'issue_date' => Carbon::parse('2026-11-29'),
            'status' => 'issued',
            'attendance_percentage' => 90,
            'grade_text' => 'কৃতিত্বের সাথে উত্তীর্ণ',
        ]);

        $response = $this->actingAs($this->student)->get(route('student.dashboard'));

        $response->assertStatus(200);
        $response->assertSee('অভিনন্দন! আপনার সনদপত্র ইস্যু করা হয়েছে');
        $response->assertSee('ABA-2026-B1-DASH01');
        $response->assertSee(route('certificates.show', 'ABA-2026-B1-DASH01'));
        $response->assertSee('ফটোকার্ড ডাউনলোড');
        $response->assertSee('studentPhotocardModal');
    }

    public function test_student_dashboard_displays_progress_when_certificate_not_yet_issued(): void
    {
        $response = $this->actingAs($this->student)->get(route('student.dashboard'));

        $response->assertStatus(200);
        $response->assertSee('অফিসিয়াল কোর্স সার্টিফিকেট প্রাপ্তির শর্তাবলি');
        $response->assertSee('উপস্থিতি (৮০% আবশ্যক)');
        $response->assertDontSee('ন্যাশনাল জার্নালিস্ট ক্লাব অনুমোদিত');
    }

    public function test_student_certificate_redirects_appropriately(): void
    {
        // When not yet issued
        $notIssuedResponse = $this->actingAs($this->student)->get(route('student.certificate'));
        $notIssuedResponse->assertRedirect();
        $notIssuedResponse->assertSessionHas('info');

        // When issued
        $cert = Certificate::create([
            'certificate_number' => 'ABA-2026-B1-REDIRECT01',
            'enrollment_id' => $this->enrollment->id,
            'user_id' => $this->student->id,
            'course_id' => $this->course->id,
            'batch_id' => $this->batch->id,
            'student_name' => 'মো: জাহিদুল ইসলাম',
            'course_title' => 'সাংবাদিকতা, আইন ও উপস্থাপনা',
            'batch_name' => '১ম ব্যাচ',
            'issue_date' => Carbon::parse('2026-11-29'),
            'status' => 'issued',
            'attendance_percentage' => 90,
            'grade_text' => 'কৃতিত্বের সাথে উত্তীর্ণ',
        ]);

        $issuedResponse = $this->actingAs($this->student)->get(route('student.certificate'));
        $issuedResponse->assertRedirect(route('certificates.show', 'ABA-2026-B1-REDIRECT01'));
    }
}
