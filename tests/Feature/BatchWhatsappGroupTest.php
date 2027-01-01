<?php

namespace Tests\Feature;

use App\Models\Batch;
use App\Models\Course;
use App\Models\Payment;
use App\Models\User;
use Database\Seeders\LmsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class BatchWhatsappGroupTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_fetch_batch_whatsapp_group_data_save_link_and_export_contacts_csv(): void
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
        $otherBatch = Batch::create([
            'course_id' => $course->id,
            'name' => '২য় ব্যাচ',
            'batch_number' => 2,
            'batch_code' => 'ABA-B2',
            'enrollment_open' => false,
            'is_active' => false,
        ]);

        Payment::create([
            'course_id' => $course->id,
            'batch_id' => $batch->id,
            'student_name' => 'Rafiq Islam',
            'student_phone' => '01712345678',
            'student_email' => 'rafiq@example.com',
            'amount' => 1499,
            'payment_method' => 'bkash',
            'transaction_id' => 'TRX-WA-001',
            'status' => 'completed',
        ]);

        // Duplicate phone in same batch should be deduplicated
        Payment::create([
            'course_id' => $course->id,
            'batch_id' => $batch->id,
            'student_name' => 'Rafiq Islam Duplicate',
            'student_phone' => '+8801712345678',
            'student_email' => 'rafiq2@example.com',
            'amount' => 1499,
            'payment_method' => 'nagad',
            'transaction_id' => 'TRX-WA-002',
            'status' => 'completed',
        ]);

        // Student in another batch should not appear in $batch
        Payment::create([
            'course_id' => $course->id,
            'batch_id' => $otherBatch->id,
            'student_name' => 'Karim Uddin',
            'student_phone' => '01899887766',
            'student_email' => 'karim@example.com',
            'amount' => 1499,
            'payment_method' => 'bkash',
            'transaction_id' => 'TRX-WA-003',
            'status' => 'completed',
        ]);

        $this->actingAs($admin);

        // 1. /admin/students shows WhatsApp group modal & trigger
        $this->get('/admin/students')
            ->assertOk()
            ->assertSee('whatsappGroupModal')
            ->assertSee('WhatsApp গ্রুপ');

        // 2. Fetch batch-wise WhatsApp group data
        $dataRes = $this->getJson('/admin/students/whatsapp-group-data?batch_id=' . $batch->id);
        $dataRes->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('batch.id', $batch->id)
            ->assertJsonCount(1, 'students')
            ->assertJsonPath('students.0.wa_phone', '8801712345678')
            ->assertJsonPath('students.0.intl_phone', '+8801712345678');

        // 3. Save WhatsApp group invite link for the batch
        $link = 'https://chat.whatsapp.com/TestInviteLink123';
        $this->postJson('/admin/batches/' . $batch->id . '/whatsapp-link', [
            'whatsapp_group_link' => $link,
        ])->assertOk()
          ->assertJsonPath('success', true)
          ->assertJsonPath('whatsapp_group_link', $link);

        $batch->refresh();
        $this->assertSame($link, $batch->whatsapp_group_link);

        // 4. Download Google Contacts CSV for the batch
        $csvRes = $this->get('/admin/students/whatsapp-contacts-csv?batch_id=' . $batch->id);
        $csvRes->assertOk();
        $csvContent = $csvRes->streamedContent();
        $this->assertStringContainsString('Rafiq Islam', $csvContent);
        $this->assertStringContainsString('+8801712345678', $csvContent);
        $this->assertStringNotContainsString('Karim Uddin', $csvContent);
    }
}
