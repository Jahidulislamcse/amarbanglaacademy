<?php

namespace Tests\Feature;

use App\Models\PasswordOtp;
use App\Models\SupportTicket;
use App\Models\User;
use Database\Seeders\LmsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ForgotPasswordAndSupportTest extends TestCase
{
    use RefreshDatabase;

    public function test_forgot_password_sends_sms_otp_via_adibarta_and_resets_password(): void
    {
        $this->seed(LmsSeeder::class);

        $student = User::create([
            'name' => 'Test Student',
            'email' => 'student_otp@example.com',
            'username' => '01711223344',
            'phone' => '01711223344',
            'password' => Hash::make('oldpass123'),
            'plain_password' => 'oldpass123',
            'role' => 'student',
        ]);

        $capturedMessage = '';

        Http::fake([
            'voice.adibarta.com/*' => function ($request) use (&$capturedMessage) {
                $data = $request->data();
                $this->assertSame('amarbangla', $data['username'] ?? null);
                $this->assertSame('6u5wuJacrLp9st$', $data['password'] ?? null);
                $this->assertSame('8809643214620', $data['senderid'] ?? null);
                $this->assertSame('8809643214620', $data['sender_id'] ?? null);
                $this->assertSame('8801711223344', $data['number'] ?? null);
                $capturedMessage = (string) ($data['message'] ?? '');

                return Http::response('1101|SMS Sent Successfully', 200);
            },
        ]);

        $this->get('/forgot-password')->assertOk();

        $res = $this->post('/forgot-password', [
            'phone' => '01711223344',
        ]);

        $res->assertRedirect();
        Http::assertSentCount(1);

        preg_match('/\b(\d{6})\b/', $capturedMessage, $matches);
        $this->assertCount(2, $matches, 'OTP 6-digit code should be present in SMS body.');
        $otp = $matches[1];

        $this->assertDatabaseHas('password_otps', [
            'user_id' => $student->id,
            'phone' => '8801711223344',
        ]);

        $resetRes = $this->post('/reset-password', [
            'phone' => '01711223344',
            'otp' => $otp,
            'password' => 'newpass456',
            'password_confirmation' => 'newpass456',
        ]);

        $resetRes->assertRedirect(route('student.login'));

        $student->refresh();
        $this->assertTrue(Hash::check('newpass456', $student->password));
        $this->assertSame('newpass456', $student->plain_password);

        // Verify login works with the new password
        $this->post('/login', [
            'login_id' => '01711223344',
            'password' => 'newpass456',
        ])->assertRedirect(route('student.dashboard'));
    }

    public function test_forgot_password_rejects_invalid_and_expired_otp(): void
    {
        $student = User::create([
            'name' => 'Test Student Two',
            'email' => 'student_otp2@example.com',
            'username' => '01811223344',
            'phone' => '01811223344',
            'password' => Hash::make('oldpass123'),
            'plain_password' => 'oldpass123',
            'role' => 'student',
        ]);

        PasswordOtp::create([
            'user_id' => $student->id,
            'phone' => '8801811223344',
            'otp_hash' => Hash::make('123456'),
            'expires_at' => now()->addMinutes(10),
        ]);

        // Wrong OTP
        $this->post('/reset-password', [
            'phone' => '01811223344',
            'otp' => '999999',
            'password' => 'newpass456',
            'password_confirmation' => 'newpass456',
        ])->assertSessionHasErrors('otp');

        // Expired OTP
        PasswordOtp::where('user_id', $student->id)->update([
            'expires_at' => now()->subMinute(),
        ]);

        $this->post('/reset-password', [
            'phone' => '01811223344',
            'otp' => '123456',
            'password' => 'newpass456',
            'password_confirmation' => 'newpass456',
        ])->assertSessionHasErrors('otp');

        $student->refresh();
        $this->assertTrue(Hash::check('oldpass123', $student->password));
    }

    public function test_public_support_ticket_creation_and_tracking(): void
    {
        $this->get('/support')->assertOk();

        $res = $this->post('/support', [
            'name' => 'Guest User',
            'phone' => '01911223344',
            'email' => 'guest@example.com',
            'category' => 'payment',
            'subject' => 'পেমেন্ট কনফার্ম হয়নি',
            'message' => 'আমি বিকাশে পেমেন্ট করেছি কিন্তু এখনও কনফার্ম হয়নি।',
        ]);

        $ticket = SupportTicket::first();
        $this->assertNotNull($ticket);
        $this->assertSame('open', $ticket->status);
        $this->assertSame('01911223344', $ticket->phone);

        $res->assertRedirect(route('support.index', [
            'ticket_number' => $ticket->ticket_number,
            'phone' => '01911223344',
        ]));

        $this->get('/support?ticket_number=' . $ticket->ticket_number . '&phone=01911223344')
            ->assertOk()
            ->assertSee($ticket->ticket_number)
            ->assertSee('পেমেন্ট কনফার্ম হয়নি');
    }

    public function test_student_support_tickets_and_isolation(): void
    {
        $this->seed(LmsSeeder::class);

        $studentA = User::create([
            'name' => 'Student A',
            'email' => 'student_a@example.com',
            'username' => '01722334455',
            'phone' => '01722334455',
            'password' => Hash::make('secret123'),
            'role' => 'student',
        ]);

        $studentB = User::create([
            'name' => 'Student B',
            'email' => 'student_b@example.com',
            'username' => '01799887766',
            'phone' => '01799887766',
            'password' => Hash::make('secret123'),
            'role' => 'student',
        ]);

        $this->actingAs($studentA);

        $this->get('/student/support')->assertOk();

        $createRes = $this->post('/student/support', [
            'category' => 'class',
            'subject' => 'জুম লিংক পাচ্ছি না',
            'message' => 'আজকের ক্লাসের জুম লিংক কোথায় পাবো?',
        ]);

        $ticket = SupportTicket::where('user_id', $studentA->id)->first();
        $this->assertNotNull($ticket);
        $createRes->assertRedirect(route('student.support.show', $ticket->id));

        $this->get('/student/support/' . $ticket->id)
            ->assertOk()
            ->assertSee('জুম লিংক পাচ্ছি না');

        $this->post('/student/support/' . $ticket->id . '/reply', [
            'message' => 'দয়া করে দ্রুত লিংক দিন।',
        ])->assertRedirect(route('student.support.show', $ticket->id));

        $this->assertDatabaseHas('support_replies', [
            'support_ticket_id' => $ticket->id,
            'is_admin' => false,
            'message' => 'দয়া করে দ্রুত লিংক দিন।',
        ]);

        // Another student must not access Student A's ticket
        $this->actingAs($studentB)
            ->get('/student/support/' . $ticket->id)
            ->assertForbidden();
    }

    public function test_admin_can_view_reply_and_update_support_ticket_status(): void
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

        $ticket = SupportTicket::create([
            'ticket_number' => 'ABA-SUP-TEST01',
            'name' => 'Help Seeker',
            'phone' => '01611223344',
            'category' => 'certificate',
            'subject' => 'সার্টিফিকেট ডাউনলোড সমস্যা',
            'status' => 'open',
            'last_reply_at' => now(),
        ]);

        $this->actingAs($admin);

        $this->get('/admin/support')
            ->assertOk()
            ->assertSee('ABA-SUP-TEST01')
            ->assertSee('সার্টিফিকেট ডাউনলোড সমস্যা');

        $this->get('/admin/support/' . $ticket->id)->assertOk();

        $this->post('/admin/support/' . $ticket->id . '/reply', [
            'message' => 'আপনার সার্টিফিকেট সক্রিয় করা হয়েছে।',
            'status' => 'resolved',
        ])->assertRedirect(route('admin.support.show', $ticket->id));

        $ticket->refresh();
        $this->assertSame('resolved', $ticket->status);

        $this->assertDatabaseHas('support_replies', [
            'support_ticket_id' => $ticket->id,
            'is_admin' => true,
            'message' => 'আপনার সার্টিফিকেট সক্রিয় করা হয়েছে।',
        ]);

        $this->patch('/admin/support/' . $ticket->id . '/status', [
            'status' => 'closed',
        ])->assertRedirect(route('admin.support.show', $ticket->id));

        $ticket->refresh();
        $this->assertSame('closed', $ticket->status);
    }

    public function test_welcome_and_guest_pages_show_floating_support_and_support_desk(): void
    {
        $this->seed(LmsSeeder::class);

        $this->get('/')
            ->assertOk()
            ->assertSee('aba-floating-support')
            ->assertSee('support-desk')
            ->assertSee(route('support.index'));

        $this->get('/login')
            ->assertOk()
            ->assertSee('aba-floating-support')
            ->assertSee(route('support.index'));
    }
}
