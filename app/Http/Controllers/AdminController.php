<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\AttendanceSession;
use App\Models\Batch;
use App\Models\Certificate;
use App\Models\Course;
use App\Models\CourseMaterial;
use App\Models\Enrollment;
use App\Models\LiveMeeting;
use App\Models\Payment;
use App\Models\SupportReply;
use App\Models\SupportTicket;
use App\Models\User;
use App\Models\VisitorLog;
use App\Services\EpsGateway;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminController extends Controller
{
    /**
     * Show Admin Login Form
     */
    public function showLoginForm()
    {
        if (Auth::check()) {
            return redirect()->route('admin.students');
        }

        return view('admin.login');
    }

    /**
     * Handle Admin Login
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'ইমেইল বা ইউজারনেম প্রদান করুন।',
            'password.required' => 'পাসওয়ার্ড প্রদান করুন।',
        ]);

        $remember = $request->boolean('remember');

        if (Auth::attempt(['email' => $credentials['email'], 'password' => $credentials['password']], $remember)) {
            $request->session()->regenerate();
            return redirect()->intended(route('admin.students'))
                ->with('success', 'স্বাগতম! আপনি সফলভাবে এডমিন প্যানেলে প্রবেশ করেছেন।');
        }

        return back()
            ->withInput($request->only('email', 'remember'))
            ->withErrors([
                'email' => 'প্রদত্ত ইমেইল বা পাসওয়ার্ড সঠিক নয়। অনুগ্রহ করে পুনরায় চেষ্টা করুন।',
            ]);
    }

    /**
     * Handle Admin Logout
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')
            ->with('success', 'আপনি সফলভাবে লগআউট হয়েছেন।');
    }

    /**
     * Batch Management Index Page
     */
    public function batchesIndex(Request $request)
    {
        $courses = Course::all(['id', 'title', 'bangla_title', 'regular_price', 'discount_price', 'live_schedule_text']);
        $primaryCourse = Course::find($request->input('course_id')) ?? Course::first();

        if ($primaryCourse) {
            self::reconcileEnrolledStudents($primaryCourse);
        }

        $batches = Batch::with('course')
            ->when($primaryCourse, fn ($q) => $q->where('course_id', $primaryCourse->id))
            ->withCount([
                'enrollments as active_enrollments_count' => fn ($q) => $q->whereIn('status', ['active', 'completed']),
                'payments as completed_payments_count' => fn ($q) => $q->where('status', 'completed'),
                'liveMeetings as meetings_count',
                'attendanceSessions as sessions_count',
            ])
            ->orderBy('batch_number', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        $openBatch = $primaryCourse?->openEnrollmentBatch();

        return view('admin.batches.index', compact(
            'primaryCourse',
            'courses',
            'batches',
            'openBatch'
        ));
    }

    /**
     * Create a New Batch (Course content/modules remain shared)
     */
    public function storeBatch(Request $request)
    {
        $primaryCourse = Course::find($request->input('course_id')) ?? Course::firstOrFail();

        $validated = $request->validate([
            'name' => ['nullable', 'string', 'max:120'],
            'batch_number' => ['nullable', 'integer', 'min:1', 'max:9999'],
            'batch_code' => ['nullable', 'string', 'max:40', 'unique:batches,batch_code'],
            'start_date' => ['nullable', 'date'],
            'start_date_text' => ['nullable', 'string', 'max:120'],
            'schedule_text' => ['nullable', 'string', 'max:255'],
            'seat_limit' => ['nullable', 'integer', 'min:1', 'max:10000'],
            'seats_remaining_override' => ['nullable', 'integer', 'min:0', 'max:10000'],
            'regular_price' => ['nullable', 'numeric', 'min:0'],
            'discount_price' => ['nullable', 'numeric', 'min:0'],
            'discount_badge_text' => ['nullable', 'string', 'max:255'],
            'offer_label' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', 'string', 'in:upcoming,running,completed'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ], [
            'batch_code.unique' => 'এই ব্যাচ কোডটি ইতিমধ্যে ব্যবহৃত হয়েছে। অনুগ্রহ করে ভিন্ন কোড দিন।',
        ]);

        $batchNumber = (int) ($validated['batch_number'] ?? ((Batch::where('course_id', $primaryCourse->id)->max('batch_number') ?? 0) + 1));
        $batchName = trim((string) ($validated['name'] ?? ''));
        if ($batchName === '') {
            $batchName = Batch::formatBatchName($batchNumber);
        }

        $batchCode = strtoupper(trim((string) ($validated['batch_code'] ?? '')));
        if ($batchCode === '') {
            $batchCode = Batch::generateBatchCode($batchNumber);
        }

        $startDate = !empty($validated['start_date']) ? Carbon::parse($validated['start_date']) : null;
        $startDateText = trim((string) ($validated['start_date_text'] ?? ''));
        if (empty($startDateText) && $startDate) {
            $startDateText = Batch::formatBanglaDate($startDate);
        }

        $enrollmentOpen = $request->boolean('enrollment_open');
        $isActive = $request->has('is_active') ? $request->boolean('is_active') : true;

        if ($enrollmentOpen && $request->boolean('close_other_batches')) {
            Batch::where('course_id', $primaryCourse->id)->update(['enrollment_open' => false]);
        }

        $batch = Batch::create([
            'course_id' => $primaryCourse->id,
            'name' => $batchName,
            'batch_number' => $batchNumber,
            'batch_code' => $batchCode,
            'start_date' => $startDate,
            'start_date_text' => $startDateText ?: null,
            'schedule_text' => trim((string) ($validated['schedule_text'] ?? '')) ?: ($primaryCourse->live_schedule_text ?: 'প্রতি বৃহস্পতি, শুক্র ও শনিবার রাত ৯:০০ টা'),
            'seat_limit' => $validated['seat_limit'] ?? 50,
            'seats_remaining_override' => $validated['seats_remaining_override'] ?? null,
            'regular_price' => $validated['regular_price'] ?? $primaryCourse->regular_price,
            'discount_price' => $validated['discount_price'] ?? $primaryCourse->discount_price,
            'discount_badge_text' => trim((string) ($validated['discount_badge_text'] ?? '')) ?: null,
            'offer_label' => trim((string) ($validated['offer_label'] ?? '')) ?: null,
            'enrollment_open' => $enrollmentOpen,
            'status' => $validated['status'] ?? ($enrollmentOpen ? 'upcoming' : 'running'),
            'is_active' => $isActive,
            'notes' => $validated['notes'] ?? null,
        ]);

        $this->syncCourseBatchSummary($primaryCourse);

        return back()->with('success', "নতুন ব্যাচ '{$batch->name}' সফলভাবে তৈরি করা হয়েছে!" . ($batch->enrollment_open ? ' (অনলাইন ভর্তি চালু রয়েছে)' : ''));
    }

    /**
     * Update Existing Batch Details
     */
    public function updateBatch(Request $request, Batch $batch)
    {
        $validated = $request->validate([
            'name' => ['nullable', 'string', 'max:120'],
            'batch_number' => ['nullable', 'integer', 'min:1', 'max:9999'],
            'batch_code' => ['nullable', 'string', 'max:40', Rule::unique('batches', 'batch_code')->ignore($batch->id)],
            'start_date' => ['nullable', 'date'],
            'start_date_text' => ['nullable', 'string', 'max:120'],
            'schedule_text' => ['nullable', 'string', 'max:255'],
            'seat_limit' => ['nullable', 'integer', 'min:1', 'max:10000'],
            'seats_remaining_override' => ['nullable', 'integer', 'min:0', 'max:10000'],
            'regular_price' => ['nullable', 'numeric', 'min:0'],
            'discount_price' => ['nullable', 'numeric', 'min:0'],
            'discount_badge_text' => ['nullable', 'string', 'max:255'],
            'offer_label' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', 'string', 'in:upcoming,running,completed'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ], [
            'batch_code.unique' => 'এই ব্যাচ কোডটি ইতিমধ্যে ব্যবহৃত হয়েছে।',
        ]);

        $batchNumber = (int) ($validated['batch_number'] ?? $batch->batch_number);
        $batchName = trim((string) ($validated['name'] ?? ''));
        if ($batchName === '') {
            $batchName = Batch::formatBatchName($batchNumber);
        }

        $batchCode = strtoupper(trim((string) ($validated['batch_code'] ?? '')));
        if ($batchCode === '') {
            $batchCode = $batch->batch_code ?: Batch::generateBatchCode($batchNumber, $batch->id);
        }

        $startDate = !empty($validated['start_date']) ? Carbon::parse($validated['start_date']) : null;
        $startDateText = trim((string) ($validated['start_date_text'] ?? ''));
        if (empty($startDateText) && $startDate) {
            $startDateText = Batch::formatBanglaDate($startDate);
        }

        $enrollmentOpen = $request->boolean('enrollment_open');
        $isActive = $request->has('is_active') ? $request->boolean('is_active') : $batch->is_active;

        $batch->update([
            'name' => $batchName,
            'batch_number' => $batchNumber,
            'batch_code' => $batchCode,
            'start_date' => $startDate,
            'start_date_text' => $startDateText ?: null,
            'schedule_text' => trim((string) ($validated['schedule_text'] ?? '')) ?: $batch->schedule_text,
            'seat_limit' => $validated['seat_limit'] ?? $batch->seat_limit,
            'seats_remaining_override' => $request->filled('seats_remaining_override') ? (int) $validated['seats_remaining_override'] : null,
            'regular_price' => $validated['regular_price'] ?? $batch->regular_price,
            'discount_price' => $validated['discount_price'] ?? $batch->discount_price,
            'discount_badge_text' => trim((string) ($validated['discount_badge_text'] ?? '')) ?: null,
            'offer_label' => trim((string) ($validated['offer_label'] ?? '')) ?: null,
            'enrollment_open' => $enrollmentOpen,
            'status' => $validated['status'] ?? $batch->status,
            'is_active' => $isActive,
            'notes' => $validated['notes'] ?? null,
        ]);

        if ($batch->course) {
            $this->syncCourseBatchSummary($batch->course);
        }

        return back()->with('success', "ব্যাচ '{$batch->name}' সফলভাবে হালনাগাদ করা হয়েছে!");
    }

    /**
     * Toggle Enrollment Open/Closed State for a Batch
     */
    public function toggleBatchEnrollment(Batch $batch)
    {
        $newState = !$batch->enrollment_open;

        $batch->update([
            'enrollment_open' => $newState,
            'is_active' => $newState ? true : $batch->is_active,
        ]);

        if ($batch->course) {
            $this->syncCourseBatchSummary($batch->course);
        }

        $msg = $newState
            ? "{$batch->name}-এর অনলাইন ভর্তি চালু (OPEN) করা হয়েছে! ওয়েবসাইটে এখন শিক্ষার্থীরা এই ব্যাচে ভর্তি হতে পারবে।"
            : "{$batch->name}-এর অনলাইন ভর্তি বন্ধ (CLOSED) করা হয়েছে!";

        return back()->with('success', $msg);
    }

    /**
     * Delete a Batch (Only allowed when no student enrollments or payments are linked)
     */
    public function destroyBatch(Batch $batch)
    {
        if ($batch->enrollments()->exists() || $batch->payments()->exists()) {
            return back()->with('error', "'{$batch->name}' ব্যাচে ভর্তিকৃত শিক্ষার্থী/পেমেন্ট রেকর্ড রয়েছে, তাই এটি মুছে ফেলা যাবে না। চাইলে ভর্তি বন্ধ (Close) করে রাখতে পারেন।");
        }

        $course = $batch->course;
        $name = $batch->name;
        $batch->delete();

        if ($course) {
            $this->syncCourseBatchSummary($course);
        }

        return back()->with('success', "ব্যাচ '{$name}' সফলভাবে মুছে ফেলা হয়েছে।");
    }

    /**
     * Sync parent Course's summary batch_no and start_date from the active/latest batch
     */
    protected function syncCourseBatchSummary(Course $course): void
    {
        $refBatch = $course->currentOrLatestBatch();
        if ($refBatch) {
            $batchNoText = $refBatch->name;
            $startText = $refBatch->formatted_start_date;
            if (!empty($startText) && $startText !== 'শীঘ্রই ঘোষণা হবে') {
                $batchNoText .= " (শুরু: {$startText})";
            }

            $course->update([
                'batch_no' => $batchNoText,
                'start_date' => $refBatch->start_date ?? $course->start_date,
            ]);
        }
    }

    /**
     * Purchased Students List & Dashboard (Excludes pending payments)
     */
    public function students(Request $request)
    {
        $primaryCourse = Course::first();
        $rawBatchInput = $request->input('batch_id');

        if ($rawBatchInput === 'all') {
            $batchId = null;
            $selectedBatchFilter = 'all';
        } elseif ($request->filled('batch_id')) {
            $batchId = (int) $rawBatchInput;
            $selectedBatchFilter = (string) $batchId;
        } else {
            // Default to active (open enrollment) or latest batch
            $defaultBatch = $primaryCourse?->currentOrLatestBatch()
                ?? Batch::where('is_active', true)->orderByDesc('batch_number')->orderByDesc('id')->first()
                ?? Batch::orderByDesc('batch_number')->orderByDesc('id')->first();

            $batchId = $defaultBatch?->id;
            $selectedBatchFilter = $batchId ? (string) $batchId : 'all';
        }

        // 1. KPI Stats (Strictly for completed course purchases, optionally scoped by batch)
        $completedPayments = Payment::where('status', 'completed')
            ->when($batchId, fn ($q) => $q->where('batch_id', $batchId));

        $stats = [
            'total_students' => (clone $completedPayments)->count(),
            'total_revenue' => (clone $completedPayments)->sum('amount'),
            'eps_count' => (clone $completedPayments)->where('payment_method', 'eps')->count(),
            'mobile_count' => (clone $completedPayments)->whereIn('payment_method', ['bkash', 'nagad', 'rocket', 'card'])->count(),
            'pending_count' => Payment::where('status', 'pending')->when($batchId, fn ($q) => $q->where('batch_id', $batchId))->count(),
        ];

        // 2a. Pending payments needing admin review / manual approval
        $pendingPayments = Payment::with(['enrollment.user', 'course', 'batch'])
            ->where('status', 'pending')
            ->when($batchId, fn ($q) => $q->where('batch_id', $batchId))
            ->latest()
            ->get();

        // 2b. Query builder: strictly show completed payment registrations
        $query = Payment::with(['enrollment.user', 'course', 'batch'])
            ->where('status', 'completed')
            ->latest();

        // Search filter (name, phone, email, trxId, sender phone)
        if ($search = trim((string) $request->input('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('student_name', 'like', "%{$search}%")
                  ->orWhere('student_phone', 'like', "%{$search}%")
                  ->orWhere('student_email', 'like', "%{$search}%")
                  ->orWhere('transaction_id', 'like', "%{$search}%")
                  ->orWhere('sender_phone', 'like', "%{$search}%");
            });
        }

        // Payment method filter
        if ($method = $request->input('method')) {
            $query->where('payment_method', $method);
        }

        // Batch filter
        if ($batchId) {
            $query->where('batch_id', $batchId);
        }

        // Course filter
        if ($courseId = $request->input('course_id')) {
            $query->where('course_id', $courseId);
        }

        $payments = $query->paginate(15)->withQueryString();
        $courses = Course::all(['id', 'title', 'bangla_title']);
        $batches = Batch::orderBy('batch_number', 'asc')->orderBy('id', 'asc')->get();

        return view('admin.students', compact(
            'payments',
            'pendingPayments',
            'stats',
            'courses',
            'batches',
            'primaryCourse',
            'selectedBatchFilter',
            'batchId'
        ));
    }

    /**
     * Update Payment & Enrollment Status (e.g. approve pending payment)
     */
    public function updateStatus(Request $request, Payment $payment)
    {
        $validated = $request->validate([
            'status' => ['required', 'string', 'in:completed,pending,failed,cancelled'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $payment->status = $validated['status'];
        if ($request->filled('notes')) {
            $payment->notes = $validated['notes'];
        }
        $payment->save();

        // Sync linked enrollment status
        if ($payment->enrollment) {
            if ($validated['status'] === 'completed') {
                $payment->enrollment->update(['status' => 'active']);
                if (!$payment->enrollment->user_id || !$payment->enrollment->user) {
                    self::ensureUserForEnrollment($payment->enrollment);
                }
            } elseif ($validated['status'] === 'cancelled' || $validated['status'] === 'failed') {
                $payment->enrollment->update(['status' => 'cancelled']);
            } elseif ($validated['status'] === 'pending') {
                $payment->enrollment->update(['status' => 'pending']);
            }
        } elseif ($validated['status'] === 'completed') {
            $batchId = $payment->batch_id ?? $payment->course?->currentOrLatestBatch()?->id;

            // Find existing enrollment or create new active enrollment
            $enrollment = Enrollment::where('course_id', $payment->course_id)
                ->when($batchId, fn ($q) => $q->where(fn ($sub) => $sub->where('batch_id', $batchId)->orWhereNull('batch_id')))
                ->where(function ($q) use ($payment) {
                    $q->where('student_email', $payment->student_email)
                      ->orWhere('student_phone', $payment->student_phone);
                })
                ->first();

            if (!$enrollment) {
                $enrollment = Enrollment::create([
                    'course_id' => $payment->course_id,
                    'batch_id' => $batchId,
                    'student_name' => $payment->student_name,
                    'student_email' => $payment->student_email,
                    'student_phone' => $payment->student_phone,
                    'status' => 'active',
                    'enrolled_at' => now(),
                    'expires_at' => now()->addMonths(12),
                ]);
            } else {
                $enrollment->update([
                    'status' => 'active',
                    'batch_id' => $enrollment->batch_id ?? $batchId,
                ]);
            }

            $payment->update([
                'enrollment_id' => $enrollment->id,
                'batch_id' => $payment->batch_id ?? $enrollment->batch_id,
            ]);
            self::ensureUserForEnrollment($enrollment);
        }

        // Auto-clean duplicates if payment was approved to completed
        if ($validated['status'] === 'completed') {
            $scopeBatchId = $payment->batch_id ?? $payment->enrollment?->batch_id;

            Enrollment::where('course_id', $payment->course_id)
                ->when($scopeBatchId, fn ($q) => $q->where('batch_id', $scopeBatchId))
                ->where('id', '!=', $payment->enrollment_id)
                ->where('status', 'pending')
                ->where(function ($q) use ($payment) {
                    $q->where('student_email', $payment->student_email)
                      ->orWhere('student_phone', $payment->student_phone);
                })
                ->delete();

            Payment::where('course_id', $payment->course_id)
                ->when($scopeBatchId, fn ($q) => $q->where('batch_id', $scopeBatchId))
                ->where('id', '!=', $payment->id)
                ->where('status', 'pending')
                ->where(function ($q) use ($payment) {
                    $q->where('student_email', $payment->student_email)
                      ->orWhere('student_phone', $payment->student_phone);
                })
                ->update([
                    'status' => 'cancelled',
                    'notes' => 'Auto-cancelled on admin approval of payment #' . $payment->id,
                ]);
        }

        return back()->with('success', 'পেমেন্ট ও ভর্তির স্ট্যাটাস সফলভাবে আপডেট করা হয়েছে।');
    }

    /**
     * Live EPS Verification Check from EPS Server
     */
    public function verifyEps(Payment $payment, EpsGateway $eps)
    {
        if (strtolower($payment->payment_method) !== 'eps') {
            return back()->with('error', 'শুধুমাত্র EPS অনলাইন পেমেন্টের ক্ষেত্রে সরাসরি ভেরিফিকেশন প্রযোজ্য।');
        }

        try {
            $verify = $eps->verify($payment->transaction_id);
            $status = strtolower($verify['Status'] ?? '');

            if ($status === 'success') {
                $payment->update([
                    'status' => 'completed',
                    'notes' => 'EPS Live Verified: SUCCESS. Customer Trx ID: ' . ($verify['EPSCustomerTransactionId'] ?? 'N/A'),
                ]);

                if ($payment->enrollment) {
                    $payment->enrollment->update(['status' => 'active']);
                }

                return back()->with('success', 'EPS গেটওয়ে রিপোর্ট: পেমেন্ট সফল! শিক্ষার্থী নিশ্চিতভাবে ফি পরিশোধ করেছেন (Customer TrxID: ' . ($verify['EPSCustomerTransactionId'] ?? 'N/A') . ')।');
            } else {
                $rawStatus = $verify['Status'] ?? 'Initialize / Unpaid';

                // Automatically update status to cancelled since EPS server confirmed payment is NOT successful
                $payment->update([
                    'status' => 'cancelled',
                    'notes' => 'EPS Live Checked: Unpaid/Failed (Status: ' . $rawStatus . '). Automatically moved to cancelled.',
                ]);

                if ($payment->enrollment) {
                    $payment->enrollment->update(['status' => 'cancelled']);
                }

                return back()->with('error', "EPS গেটওয়ে রিপোর্ট: টাকা এখনো জমা হয়নি! EPS স্ট্যাটাস: {$rawStatus} (Paid: NO)। এই পেমেন্টটি সফল তালিকা থেকে বাতিল (Cancelled) করা হয়েছে।");
            }
        } catch (\Throwable $e) {
            return back()->with('error', 'EPS গেটওয়েতে সংযোগ করতে সমস্যা হয়েছে: ' . $e->getMessage());
        }
    }

    /**
     * Delete Payment and Student Enrollment Record
     */
    public function destroyPayment(Payment $payment)
    {
        $studentName = $payment->student_name;
        $enrollment = $payment->enrollment;
        $user = $enrollment?->user;

        DB::beginTransaction();
        try {
            // Delete payment
            $payment->delete();

            // If enrollment has no other payments, delete enrollment
            if ($enrollment) {
                $otherPayments = Payment::where('enrollment_id', $enrollment->id)->count();
                if ($otherPayments === 0) {
                    $enrollment->delete();
                }
            }

            // If linked user has no other enrollments and is student role, delete user
            if ($user && $user->role === 'student') {
                $otherEnrollments = Enrollment::where('user_id', $user->id)->count();
                if ($otherEnrollments === 0) {
                    $user->delete();
                }
            }

            DB::commit();
            return back()->with('success', "শিক্ষার্থী '{$studentName}'-এর ভর্তি ও পেমেন্ট রেকর্ড সফলভাবে মুছে ফেলা হয়েছে।");
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->with('error', 'রেকর্ড মুছে ফেলতে সমস্যা হয়েছে: ' . $e->getMessage());
        }
    }

    /**
     * Clean duplicate pending enrollments and orphaned pending payments
     */
    public function cleanDuplicates()
    {
        $cleanedEnrollments = 0;
        $cleanedPayments = 0;

        // 1. Delete pending enrollments for students who already have an active enrollment in the same course batch
        $activeStudents = Enrollment::where('status', 'active')->get(['id', 'course_id', 'batch_id', 'student_email', 'student_phone']);

        foreach ($activeStudents as $active) {
            $duplicateEnrollments = Enrollment::where('course_id', $active->course_id)
                ->when($active->batch_id, fn ($q) => $q->where('batch_id', $active->batch_id))
                ->where('id', '!=', $active->id)
                ->where('status', 'pending')
                ->where(function ($q) use ($active) {
                    $q->where('student_email', $active->student_email)
                      ->orWhere('student_phone', $active->student_phone);
                })
                ->get();

            foreach ($duplicateEnrollments as $dup) {
                Payment::where('enrollment_id', $dup->id)->update([
                    'enrollment_id' => $active->id,
                ]);

                $dup->delete();
                $cleanedEnrollments++;
            }

            // Cancel any orphaned pending payments for this active student
            $dupPayments = Payment::where('course_id', $active->course_id)
                ->when($active->batch_id, fn ($q) => $q->where('batch_id', $active->batch_id))
                ->where('status', 'pending')
                ->where(function ($q) use ($active) {
                    $q->where('student_email', $active->student_email)
                      ->orWhere('student_phone', $active->student_phone);
                })
                ->update([
                    'status' => 'cancelled',
                    'notes' => 'Auto-cancelled: Student already has active enrollment #' . $active->id,
                ]);

            $cleanedPayments += $dupPayments;
        }

        // 2. For students with multiple pending enrollments (e.g. repeated click attempts),
        // keep only the latest pending enrollment and delete older duplicate pending rows
        $pendingGroups = Enrollment::where('status', 'pending')
            ->select('course_id', 'batch_id', 'student_phone', DB::raw('COUNT(*) as total'), DB::raw('MAX(id) as keep_id'))
            ->groupBy('course_id', 'batch_id', 'student_phone')
            ->having('total', '>', 1)
            ->get();

        foreach ($pendingGroups as $group) {
            $toDelete = Enrollment::where('course_id', $group->course_id)
                ->when($group->batch_id, fn ($q) => $q->where('batch_id', $group->batch_id), fn ($q) => $q->whereNull('batch_id'))
                ->where('student_phone', $group->student_phone)
                ->where('status', 'pending')
                ->where('id', '!=', $group->keep_id)
                ->get();

            foreach ($toDelete as $dup) {
                Payment::where('enrollment_id', $dup->id)->update(['enrollment_id' => $group->keep_id]);
                $dup->delete();
                $cleanedEnrollments++;
            }
        }

        return back()->with('success', "ডুপ্লিকেট পরিষ্কার সম্পন্ন! {$cleanedEnrollments}টি অতিরিক্ত পেন্ডিং রেজিস্ট্রেশন মুছে ফেলা হয়েছে এবং {$cleanedPayments}টি পেন্ডিং পেমেন্ট গোছানো হয়েছে।");
    }

    /**
     * Export Enrolled Students to CSV (Excludes pending payments)
     */
    public function exportCsv(Request $request): StreamedResponse
    {
        $query = Payment::with(['enrollment', 'course', 'batch'])
            ->where('status', 'completed')
            ->latest();

        if ($search = trim((string) $request->input('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('student_name', 'like', "%{$search}%")
                  ->orWhere('student_phone', 'like', "%{$search}%")
                  ->orWhere('student_email', 'like', "%{$search}%")
                  ->orWhere('transaction_id', 'like', "%{$search}%")
                  ->orWhere('sender_phone', 'like', "%{$search}%");
            });
        }

        if ($method = $request->input('method')) {
            $query->where('payment_method', $method);
        }

        if ($batchId = $request->input('batch_id')) {
            $query->where('batch_id', $batchId);
        }

        if ($courseId = $request->input('course_id')) {
            $query->where('course_id', $courseId);
        }

        $payments = $query->get();
        $filename = 'students_amar_bangla_academy_' . date('Y-m-d_His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        return response()->stream(function () use ($payments) {
            $handle = fopen('php://output', 'w');

            // UTF-8 BOM so Excel opens Bangla text without mojibake
            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));

            // CSV Header Row
            fputcsv($handle, [
                'ID',
                'শিক্ষার্থীর নাম (Student Name)',
                'মোবাইল নম্বর (Phone)',
                'ইমেইল (Email)',
                'কোর্স (Course)',
                'ব্যাচ (Batch)',
                'ফি (Amount BDT)',
                'পেমেন্ট মাধ্যম (Payment Method)',
                'ট্রানজেকশন আইডি (Transaction ID)',
                'প্রেরক নম্বর (Sender Phone)',
                'পেমেন্ট স্ট্যাটাস (Payment Status)',
                'ভর্তি স্ট্যাটাস (Enrollment Status)',
                'ভর্তির তারিখ ও সময় (Enrolled At)',
                'নোট (Notes)',
            ]);

            $index = 1;
            foreach ($payments as $payment) {
                $statusBn = match ($payment->status) {
                    'completed' => 'সফল (Completed)',
                    'pending' => 'অপেক্ষমাণ (Pending)',
                    'failed' => 'ব্যর্থ (Failed)',
                    'cancelled' => 'বাতিল (Cancelled)',
                    default => $payment->status,
                };

                $enrollmentStatusBn = match ($payment->enrollment?->status) {
                    'active' => 'সক্রিয় (Active)',
                    'pending' => 'অপেক্ষমাণ (Pending)',
                    'completed' => 'সম্পন্ন (Completed)',
                    'cancelled' => 'বাতিল (Cancelled)',
                    default => $payment->enrollment?->status ?? 'N/A',
                };

                $methodName = match (strtolower($payment->payment_method)) {
                    'eps' => 'EPS Gateway (Online)',
                    'bkash' => 'বিকাশ (bKash)',
                    'nagad' => 'নগদ (Nagad)',
                    'rocket' => 'রকেট (Rocket)',
                    'card' => 'কার্ড (Card)',
                    default => strtoupper($payment->payment_method),
                };

                fputcsv($handle, [
                    $index++,
                    $payment->student_name,
                    $payment->student_phone,
                    $payment->student_email,
                    $payment->course?->bangla_title ?? $payment->course?->title ?? 'N/A',
                    $payment->batch?->name ?? $payment->course?->batch_no ?? 'N/A',
                    $payment->amount,
                    $methodName,
                    $payment->transaction_id,
                    $payment->sender_phone ?? $payment->student_phone,
                    $statusBn,
                    $enrollmentStatusBn,
                    $payment->created_at ? $payment->created_at->format('Y-m-d h:i A') : 'N/A',
                    $payment->notes ?? '',
                ]);
            }

            fclose($handle);
        }, 200, $headers);
    }

    /**
     * Dedicated Live Meetings Management Dashboard
     */
    public function liveMeetings(Request $request)
    {
        $primaryCourse = Course::first();
        $batches = $primaryCourse
            ? Batch::where('course_id', $primaryCourse->id)
                ->orderBy('batch_number', 'asc')
                ->orderBy('id', 'asc')
                ->get()
            : collect();
        $selectedBatchId = $request->filled('batch_id') ? (int) $request->input('batch_id') : null;

        $totalStudents = Enrollment::where('status', 'active')
            ->when($selectedBatchId, fn ($q) => $q->where('batch_id', $selectedBatchId))
            ->count();

        $meetings = collect();
        $activeMeeting = null;

        if ($primaryCourse) {
            $meetings = LiveMeeting::with(['batch', 'materials'])
                ->withCount('materials')
                ->where('course_id', $primaryCourse->id)
                ->when($selectedBatchId, fn ($q) => $q->where('batch_id', $selectedBatchId))
                ->orderBy('starts_at', 'desc')
                ->get();

            $activeMeeting = $primaryCourse->currentOrNextMeeting($selectedBatchId);
        }

        return view('admin.live-meetings', compact(
            'primaryCourse',
            'totalStudents',
            'meetings',
            'activeMeeting',
            'batches',
            'selectedBatchId'
        ));
    }

    /**
     * Store Scheduled Live Meeting (Date and Time based)
     */
    public function storeMeeting(Request $request)
    {
        $primaryCourse = Course::firstOrFail();

        $rawUrl = trim((string) $request->input('meeting_url'));
        if (!empty($rawUrl) && !str_starts_with($rawUrl, 'http://') && !str_starts_with($rawUrl, 'https://')) {
            $rawUrl = 'https://' . $rawUrl;
            $request->merge(['meeting_url' => $rawUrl]);
        }

        $validated = $request->validate([
            'batch_id' => ['nullable', 'exists:batches,id'],
            'title' => ['required', 'string', 'max:255'],
            'meeting_url' => ['required', 'url', 'max:1000'],
            'meeting_id' => ['nullable', 'string', 'max:100'],
            'meeting_passcode' => ['nullable', 'string', 'max:100'],
            'scheduled_date' => ['required', 'date'],
            'scheduled_time' => ['required', 'string'],
            'schedule_text' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:500'],
        ], [
            'title.required' => 'ক্লাসের বিষয় বা শিরোনাম প্রদান করুন।',
            'meeting_url.required' => 'মিটিং লিংক আবশ্যক।',
            'meeting_url.url' => 'সঠিক মিটিং লিংক প্রদান করুন (যেমন: https://zoom.us/j/... অথবা https://meet.google.com/...)।',
            'scheduled_date.required' => 'ক্লাসের তারিখ নির্ধারণ করুন।',
            'scheduled_time.required' => 'ক্লাস শুরুর সময় নির্ধারণ করুন।',
        ]);

        $batchId = !empty($validated['batch_id']) ? (int) $validated['batch_id'] : null;
        $startsAt = Carbon::parse($validated['scheduled_date'] . ' ' . $validated['scheduled_time']);
        $endsAt = $startsAt->copy()->addHours(2);

        $platform = 'other';
        if (str_contains(strtolower($validated['meeting_url']), 'zoom')) {
            $platform = 'zoom';
        } elseif (str_contains(strtolower($validated['meeting_url']), 'meet.google')) {
            $platform = 'google_meet';
        }

        $isLiveNow = $request->boolean('is_live_now');

        if ($isLiveNow) {
            // Unset other live meetings for this batch (or entire course if global)
            $resetQuery = LiveMeeting::where('course_id', $primaryCourse->id);
            if ($batchId) {
                $resetQuery->where('batch_id', $batchId);
            }
            $resetQuery->update(['is_live_now' => false]);
        }

        $recordingUrl = trim((string) $request->input('recording_url'));
        $hasRecording = !empty($recordingUrl);

        $meeting = LiveMeeting::create([
            'course_id' => $primaryCourse->id,
            'batch_id' => $batchId,
            'title' => $validated['title'],
            'meeting_url' => $validated['meeting_url'],
            'recording_url' => $hasRecording ? $recordingUrl : null,
            'recording_duration' => $request->input('recording_duration'),
            'recording_notes' => $request->input('recording_notes'),
            'has_recording' => $hasRecording,
            'meeting_id' => $validated['meeting_id'] ?? null,
            'meeting_passcode' => $validated['meeting_passcode'] ?? null,
            'platform' => $platform,
            'starts_at' => $startsAt,
            'ends_at' => $endsAt,
            'schedule_text' => $validated['schedule_text'] ?? null,
            'is_live_now' => $isLiveNow,
            'status' => $isLiveNow ? 'live' : 'scheduled',
            'notes' => $validated['notes'] ?? null,
            'created_by' => Auth::id(),
        ]);

        // Sync with course
        $hasAnyLiveMeeting = LiveMeeting::where('course_id', $primaryCourse->id)
            ->where('is_live_now', true)
            ->exists();

        if ($isLiveNow || !$hasAnyLiveMeeting) {
            $primaryCourse->update([
                'live_meeting_url' => $meeting->meeting_url,
                'live_meeting_id' => $meeting->meeting_id,
                'live_meeting_passcode' => $meeting->meeting_passcode,
                'live_class_topic' => $meeting->title,
                'live_schedule_text' => $meeting->formatted_schedule,
                'is_live_now' => $hasAnyLiveMeeting,
            ]);
        } else {
            $primaryCourse->update(['is_live_now' => $hasAnyLiveMeeting]);
        }

        if ($isLiveNow) {
            AttendanceSession::firstOrCreate(
                [
                    'course_id' => $primaryCourse->id,
                    'batch_id' => $meeting->batch_id,
                    'session_date' => $startsAt->toDateString(),
                ],
                [
                    'title' => $meeting->title,
                    'started_at' => now(),
                    'is_active' => true,
                    'status' => 'completed',
                ]
            );
        }

        $msg = "তারিখ ও সময়ভিত্তিক মিটিং সফলভাবে শিডিউল করা হয়েছে! ({$meeting->formatted_schedule})";
        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $msg,
                'meeting' => $meeting->fresh(['batch']),
            ]);
        }

        return back()->with('success', $msg);
    }

    /**
     * Update an Existing Scheduled Live Meeting
     */
    public function updateMeeting(Request $request, LiveMeeting $meeting)
    {
        $rawUrl = trim((string) $request->input('meeting_url'));
        if (!empty($rawUrl) && !str_starts_with($rawUrl, 'http://') && !str_starts_with($rawUrl, 'https://')) {
            $rawUrl = 'https://' . $rawUrl;
            $request->merge(['meeting_url' => $rawUrl]);
        }

        $validated = $request->validate([
            'batch_id' => ['nullable', 'exists:batches,id'],
            'title' => ['required', 'string', 'max:255'],
            'meeting_url' => ['required', 'url', 'max:1000'],
            'meeting_id' => ['nullable', 'string', 'max:100'],
            'meeting_passcode' => ['nullable', 'string', 'max:100'],
            'scheduled_date' => ['required', 'date'],
            'scheduled_time' => ['required', 'string'],
            'schedule_text' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:500'],
        ], [
            'title.required' => 'ক্লাসের বিষয় বা শিরোনাম প্রদান করুন।',
            'meeting_url.required' => 'মিটিং লিংক আবশ্যক।',
            'meeting_url.url' => 'সঠিক মিটিং লিংক প্রদান করুন (যেমন: https://zoom.us/j/... অথবা https://meet.google.com/...)।',
            'scheduled_date.required' => 'ক্লাসের তারিখ নির্ধারণ করুন।',
            'scheduled_time.required' => 'ক্লাস শুরুর সময় নির্ধারণ করুন।',
        ]);

        $batchId = !empty($validated['batch_id']) ? (int) $validated['batch_id'] : null;
        $startsAt = Carbon::parse($validated['scheduled_date'] . ' ' . $validated['scheduled_time']);
        $endsAt = $startsAt->copy()->addHours(2);

        $platform = 'other';
        if (str_contains(strtolower($validated['meeting_url']), 'zoom')) {
            $platform = 'zoom';
        } elseif (str_contains(strtolower($validated['meeting_url']), 'meet.google')) {
            $platform = 'google_meet';
        }

        $isLiveNow = $request->boolean('is_live_now');
        $course = $meeting->course;

        if ($isLiveNow) {
            $resetQuery = LiveMeeting::where('course_id', $course->id)
                ->where('id', '!=', $meeting->id);
            if ($batchId) {
                $resetQuery->where('batch_id', $batchId);
            }
            $resetQuery->update(['is_live_now' => false]);
        }

        $meetingUpdates = [
            'batch_id' => $batchId,
            'title' => $validated['title'],
            'meeting_url' => $validated['meeting_url'],
            'meeting_id' => $validated['meeting_id'] ?? null,
            'meeting_passcode' => $validated['meeting_passcode'] ?? null,
            'platform' => $platform,
            'starts_at' => $startsAt,
            'ends_at' => $endsAt,
            'schedule_text' => $validated['schedule_text'] ?? null,
            'is_live_now' => $isLiveNow,
            'status' => $isLiveNow ? 'live' : 'scheduled',
            'notes' => $validated['notes'] ?? null,
        ];

        if ($request->has('recording_url')) {
            $recUrl = trim((string) $request->input('recording_url'));
            $meetingUpdates['recording_url'] = !empty($recUrl) ? $recUrl : null;
            $meetingUpdates['recording_duration'] = $request->input('recording_duration');
            $meetingUpdates['recording_notes'] = $request->input('recording_notes');
            $meetingUpdates['has_recording'] = !empty($recUrl);
        }

        $meeting->update($meetingUpdates);

        $hasAnyLiveMeeting = LiveMeeting::where('course_id', $course->id)
            ->where('is_live_now', true)
            ->exists();

        if ($isLiveNow) {
            $course->update([
                'live_meeting_url' => $meeting->meeting_url,
                'live_meeting_id' => $meeting->meeting_id,
                'live_meeting_passcode' => $meeting->meeting_passcode,
                'live_class_topic' => $meeting->title,
                'live_schedule_text' => $meeting->formatted_schedule,
                'is_live_now' => true,
            ]);

            AttendanceSession::firstOrCreate(
                [
                    'course_id' => $course->id,
                    'batch_id' => $meeting->batch_id,
                    'session_date' => $startsAt->toDateString(),
                ],
                [
                    'title' => $meeting->title,
                    'started_at' => now(),
                    'is_active' => true,
                    'status' => 'completed',
                ]
            );
        } else {
            $course->update(['is_live_now' => $hasAnyLiveMeeting]);
        }

        $msg = "মিটিংটি সফলভাবে হালনাগাদ (সম্পাদনা) করা হয়েছে!";
        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $msg,
                'meeting' => $meeting->fresh(['batch']),
            ]);
        }

        return back()->with('success', $msg);
    }

    /**
     * Update/Publish Recording for a Class Meeting (YouTube or Storage Video)
     */
    public function updateRecording(Request $request, LiveMeeting $meeting)
    {
        $validated = $request->validate([
            'recording_url' => ['required', 'string', 'max:1000'],
            'recording_duration' => ['nullable', 'string', 'max:50'],
            'recording_notes' => ['nullable', 'string', 'max:1000'],
            'is_public_recording' => ['nullable', 'boolean'],
        ], [
            'recording_url.required' => 'ভিডিও রেকর্ডিং লিংক (YouTube লিংক বা ভিডিও URL) প্রদান করুন।',
        ]);

        $recordingUrl = trim($validated['recording_url']);

        $meeting->update([
            'recording_url' => $recordingUrl,
            'recording_duration' => $validated['recording_duration'] ?? null,
            'recording_notes' => $validated['recording_notes'] ?? null,
            'has_recording' => true,
            'is_public_recording' => $request->has('is_public_recording')
                ? $request->boolean('is_public_recording')
                : $meeting->is_public_recording,
            'status' => 'completed',
        ]);

        $msg = "ক্লাস রেকর্ডিং সফলভাবে সংরক্ষিত ও প্রকাশ করা হয়েছে! (\"{$meeting->title}\")";
        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $msg,
                'meeting' => $meeting->fresh(['batch']),
            ]);
        }

        return back()->with('success', $msg);
    }

    /**
     * Toggle Public Front-Page Visibility of a Class Recording
     */
    public function togglePublicRecording(Request $request, LiveMeeting $meeting)
    {
        if (!$meeting->hasRecording()) {
            $msg = 'প্রথমে এই ক্লাসের রেকর্ডিং লিংক যুক্ত করুন।';
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json(['success' => false, 'message' => $msg], 422);
            }
            return back()->with('error', $msg);
        }

        $meeting->update([
            'is_public_recording' => !$meeting->is_public_recording,
        ]);

        $msg = $meeting->is_public_recording
            ? "\"{$meeting->title}\" এখন ফ্রন্ট পেজে পাবলিক ডেমো ক্লাস হিসেবে প্রদর্শিত হবে!"
            : "\"{$meeting->title}\" ফ্রন্ট পেজ থেকে সরিয়ে শুধু শিক্ষার্থীদের জন্য প্রাইভেট করা হয়েছে।";

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $msg,
                'meeting' => $meeting->fresh(['batch']),
            ]);
        }

        return back()->with('success', $msg);
    }

    /**
     * Remove Recording from a Class Meeting
     */
    public function removeRecording(Request $request, LiveMeeting $meeting)
    {
        $meeting->update([
            'recording_url' => null,
            'recording_duration' => null,
            'has_recording' => false,
            'is_public_recording' => false,
        ]);

        $msg = "ক্লাস রেকর্ডিং সফলভাবে সরিয়ে নেওয়া হয়েছে।";
        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $msg,
                'meeting' => $meeting->fresh(['batch']),
            ]);
        }

        return back()->with('success', $msg);
    }

    /**
     * Toggle Live Status for a Scheduled Meeting
     */
    public function toggleMeetingLive(Request $request, LiveMeeting $meeting)
    {
        $course = $meeting->course;

        if ($meeting->is_live_now) {
            $meeting->update([
                'is_live_now' => false,
                'status' => 'completed',
            ]);
            $hasAnyLiveMeeting = LiveMeeting::where('course_id', $course->id)
                ->where('is_live_now', true)
                ->exists();
            $course->update(['is_live_now' => $hasAnyLiveMeeting]);
            $msg = 'লাইভ মিটিং সফলভাবে বন্ধ করা হয়েছে। শিক্ষার্থীরা এখন পরবর্তী সময়সূচি দেখবে।';
        } else {
            // Turn off other live meetings for this batch (or entire course if global)
            $resetQuery = LiveMeeting::where('course_id', $course->id);
            if ($meeting->batch_id) {
                $resetQuery->where('batch_id', $meeting->batch_id);
            }
            $resetQuery->update(['is_live_now' => false]);

            $meeting->update([
                'is_live_now' => true,
                'status' => 'live',
            ]);

            $course->update([
                'live_meeting_url' => $meeting->meeting_url,
                'live_class_topic' => $meeting->title,
                'live_meeting_id' => $meeting->meeting_id,
                'live_meeting_passcode' => $meeting->meeting_passcode,
                'live_schedule_text' => $meeting->formatted_schedule,
                'is_live_now' => true,
            ]);

            // Ensure attendance session exists (scoped by batch)
            AttendanceSession::firstOrCreate(
                [
                    'course_id' => $course->id,
                    'batch_id' => $meeting->batch_id,
                    'session_date' => now()->toDateString(),
                ],
                [
                    'title' => $meeting->title,
                    'started_at' => now(),
                    'is_active' => true,
                    'status' => 'completed',
                ]
            );

            $msg = "🔴 '{$meeting->title}' লাইভ মিটিং শুরু করা হয়েছে! শিক্ষার্থীদের ড্যাশবোর্ডে সরাসরি জয়েন বাটন সক্রিয় হয়ে গেছে।";
        }

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $msg,
                'is_live_now' => (bool) $meeting->is_live_now,
                'meeting' => $meeting->fresh(['batch']),
            ]);
        }

        return back()->with('success', $msg);
    }

    /**
     * Delete a Scheduled Meeting
     */
    public function destroyMeeting(Request $request, LiveMeeting $meeting)
    {
        $course = $meeting->course;
        $wasLive = $meeting->is_live_now;
        $meeting->delete();

        if ($wasLive && $course) {
            $hasAnyLiveMeeting = LiveMeeting::where('course_id', $course->id)
                ->where('is_live_now', true)
                ->exists();
            $course->update(['is_live_now' => $hasAnyLiveMeeting]);
        }

        $msg = 'মিটিংটি সফলভাবে মুছে ফেলা হয়েছে।';
        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $msg,
                'id' => $meeting->id,
            ]);
        }

        return back()->with('success', $msg);
    }

    /**
     * Get Course Materials for a Live Meeting (AJAX JSON)
     */
    public function getMeetingMaterials(LiveMeeting $meeting)
    {
        $materials = $meeting->materials()->orderBy('id', 'desc')->get()->map(function ($mat) {
            return [
                'id' => $mat->id,
                'title' => $mat->title,
                'file_name' => $mat->file_name,
                'file_type' => strtolower($mat->file_type),
                'file_size' => $mat->file_size,
                'formatted_size' => $mat->formatted_file_size,
                'file_icon' => $mat->file_icon,
                'badge_class' => $mat->badge_class,
                'description' => $mat->description,
                'download_count' => $mat->download_count,
                'created_at' => $mat->created_at ? $mat->created_at->format('d M, Y • h:i A') : '',
                'view_url' => route('admin.materials.view', $mat->id),
                'download_url' => route('admin.materials.download', $mat->id),
                'delete_url' => route('admin.materials.destroy', $mat->id),
                'is_pdf' => $mat->is_pdf,
            ];
        });

        return response()->json([
            'success' => true,
            'meeting_id' => $meeting->id,
            'meeting_title' => $meeting->title,
            'batch_name' => $meeting->batch?->name ?? 'সকল ব্যাচ',
            'materials_count' => $materials->count(),
            'materials' => $materials,
        ]);
    }

    /**
     * Upload Course Material under a Live Meeting
     */
    public function uploadMeetingMaterial(Request $request, LiveMeeting $meeting)
    {
        $request->validate([
            'file' => [
                'required',
                'file',
                'max:51200', // 50MB max
                'mimes:pdf,doc,docx,ppt,pptx',
            ],
            'title' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
        ], [
            'file.required' => 'ম্যাটেরিয়াল ফাইল নির্বাচন করুন।',
            'file.mimes' => 'শুধুমাত্র PDF, DOC, DOCX, PPT, PPTX ফরম্যাটের ফাইল আপলোড করা যাবে।',
            'file.max' => 'ফাইলের সাইজ সর্বোচ্চ ৫০ মেগাবাইট (50MB) হতে পারবে।',
        ]);

        $file = $request->file('file');
        $origName = $file->getClientOriginalName();
        $extension = strtolower($file->getClientOriginalExtension());
        $fileSize = $file->getSize();

        $title = trim((string) $request->input('title'));
        if (empty($title)) {
            $title = pathinfo($origName, PATHINFO_FILENAME);
        }

        // Generate clean storage file name
        $safeBase = Str::slug(pathinfo($origName, PATHINFO_FILENAME)) ?: 'material';
        $safeFilename = $safeBase . '-' . time() . '.' . $extension;
        $filePath = $file->storeAs('course-materials', $safeFilename, 'public');

        $material = CourseMaterial::create([
            'live_meeting_id' => $meeting->id,
            'course_id' => $meeting->course_id,
            'batch_id' => $meeting->batch_id,
            'title' => $title,
            'file_path' => $filePath,
            'file_name' => $origName,
            'file_type' => $extension,
            'file_size' => $fileSize,
            'description' => $request->input('description'),
            'created_by' => Auth::id(),
        ]);

        $newCount = $meeting->materials()->count();

        return response()->json([
            'success' => true,
            'message' => 'কোর্স ম্যাটেরিয়াল সফলভাবে আপলোড হয়েছে।',
            'material' => [
                'id' => $material->id,
                'title' => $material->title,
                'file_name' => $material->file_name,
                'file_type' => strtolower($material->file_type),
                'file_size' => $material->file_size,
                'formatted_size' => $material->formatted_file_size,
                'file_icon' => $material->file_icon,
                'badge_class' => $material->badge_class,
                'description' => $material->description,
                'download_count' => 0,
                'created_at' => $material->created_at->format('d M, Y • h:i A'),
                'view_url' => route('admin.materials.view', $material->id),
                'download_url' => route('admin.materials.download', $material->id),
                'delete_url' => route('admin.materials.destroy', $material->id),
                'is_pdf' => $material->is_pdf,
            ],
            'meeting_id' => $meeting->id,
            'materials_count' => $newCount,
        ]);
    }

    /**
     * Delete a Course Material
     */
    public function destroyMaterial(CourseMaterial $material)
    {
        $meeting = $material->liveMeeting;

        if (Storage::disk('public')->exists($material->file_path)) {
            Storage::disk('public')->delete($material->file_path);
        }

        $meetingId = $material->live_meeting_id;
        $material->delete();

        $newCount = $meeting ? $meeting->materials()->count() : 0;

        return response()->json([
            'success' => true,
            'message' => 'কোর্স ম্যাটেরিয়াল সফলভাবে মুছে ফেলা হয়েছে।',
            'meeting_id' => $meetingId,
            'materials_count' => $newCount,
        ]);
    }

    /**
     * Download Material for Admin
     */
    public function downloadMaterial(CourseMaterial $material)
    {
        $disk = Storage::disk('public');
        if (!$disk->exists($material->file_path)) {
            abort(404, 'ফাইলটি সার্ভারে পাওয়া যায়নি।');
        }

        return $disk->download($material->file_path, $material->file_name);
    }

    /**
     * Direct View Material for Admin
     */
    public function viewMaterial(CourseMaterial $material)
    {
        $disk = Storage::disk('public');
        if (!$disk->exists($material->file_path)) {
            abort(404, 'ফাইলটি সার্ভারে পাওয়া যায়নি।');
        }

        $fullPath = $disk->path($material->file_path);

        if (strtolower($material->file_type) === 'pdf') {
            return response()->file($fullPath, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="' . addslashes($material->file_name) . '"',
            ]);
        }

        $user = Auth::user();
        return view('student.material-viewer', compact('material', 'user'));
    }

    /**
     * Update Live Class Meeting Link & Details
     */
    public function updateMeetingLink(Request $request, Course $course)
    {
        $rawUrl = trim((string) $request->input('live_meeting_url'));
        if (!empty($rawUrl) && !str_starts_with($rawUrl, 'http://') && !str_starts_with($rawUrl, 'https://')) {
            $rawUrl = 'https://' . $rawUrl;
            $request->merge(['live_meeting_url' => $rawUrl]);
        }

        $validated = $request->validate([
            'live_meeting_url' => ['nullable', 'url', 'max:1000'],
            'live_meeting_id' => ['nullable', 'string', 'max:100'],
            'live_meeting_passcode' => ['nullable', 'string', 'max:100'],
            'live_class_topic' => ['nullable', 'string', 'max:255'],
            'live_schedule_text' => ['nullable', 'string', 'max:255'],
        ], [
            'live_meeting_url.url' => 'সঠিক মিটিং লিংক প্রদান করুন (যেমন: https://zoom.us/j/... অথবা https://meet.google.com/...)।',
        ]);

        $isLiveNow = $request->boolean('is_live_now');

        $course->update([
            'live_meeting_url' => $validated['live_meeting_url'] ?? null,
            'live_meeting_id' => $validated['live_meeting_id'] ?? null,
            'live_meeting_passcode' => $validated['live_meeting_passcode'] ?? null,
            'live_class_topic' => $validated['live_class_topic'] ?? null,
            'live_schedule_text' => $validated['live_schedule_text'] ?? $course->live_schedule_text,
            'is_live_now' => $isLiveNow,
        ]);

        // When live is turned on, automatically ensure an attendance session exists for today
        if ($isLiveNow) {
            AttendanceSession::firstOrCreate(
                [
                    'course_id' => $course->id,
                    'session_date' => now()->toDateString(),
                ],
                [
                    'title' => $validated['live_class_topic'] ?: ('লাইভ ক্লাস (' . now()->format('d M Y') . ')'),
                    'started_at' => now(),
                    'is_active' => true,
                    'status' => 'completed',
                ]
            );
        }

        return back()->with('success', 'লাইভ ক্লাসের মিটিং লিংক ও বিবরণী সফলভাবে সংরক্ষিত হয়েছে! শিক্ষার্থীরা এখন তাদের ড্যাশবোর্ড থেকে এক ক্লিকে সরাসরি যুক্ত হতে পারবে।');
    }

    /**
     * Create or Update Student LMS Login Account & Password
     */
    public function manageStudentAccount(Request $request, Enrollment $enrollment)
    {
        $validated = $request->validate([
            'username' => ['nullable', 'string', 'max:100'],
            'password' => ['required', 'string', 'min:4', 'max:100'],
        ]);

        $password = trim($validated['password']);
        $rawUsername = trim($validated['username'] ?? '') ?: $enrollment->student_phone;

        $user = $enrollment->user;

        if (!$user) {
            $user = User::where('email', $enrollment->student_email)
                ->orWhere('phone', $enrollment->student_phone)
                ->first();
        }

        if (!$user) {
            $user = new User();
            $user->name = $enrollment->student_name;
            $user->email = $enrollment->student_email;
            $user->phone = $enrollment->student_phone;
            $user->role = 'student';
        }

        $user->username = $rawUsername;
        $user->password = Hash::make($password);
        $user->plain_password = $password;
        $user->save();

        $enrollment->update(['user_id' => $user->id]);

        $loginId = $user->username ?: $user->phone ?: $user->email;

        return back()->with('success', "{$enrollment->student_name}-এর LMS অ্যাকাউন্ট তৈরি/আপডেট সম্পন্ন! ইউজার আইডি: {$loginId}, পাসওয়ার্ড: {$password}");
    }

    /**
     * Manually Enroll and Create Student from Admin Panel
     */
    public function storeStudent(Request $request)
    {
        $validated = $request->validate([
            'student_name' => ['required', 'string', 'max:100'],
            'student_phone' => ['required', 'string', 'max:25'],
            'student_email' => ['nullable', 'email', 'max:100'],
            'course_id' => ['required', 'exists:courses,id'],
            'batch_id' => ['nullable', 'exists:batches,id'],
            'amount' => ['required', 'numeric', 'min:0'],
            'payment_method' => ['required', 'string', 'max:50'],
            'transaction_id' => ['nullable', 'string', 'max:100'],
            'sender_phone' => ['nullable', 'string', 'max:25'],
            'username' => ['nullable', 'string', 'max:100'],
            'password' => ['nullable', 'string', 'min:4', 'max:100'],
            'notes' => ['nullable', 'string', 'max:500'],
        ], [
            'student_name.required' => 'শিক্ষার্থীর নাম প্রদান করুন।',
            'student_phone.required' => 'শিক্ষার্থীর মোবাইল নম্বর প্রদান করুন।',
            'course_id.required' => 'কোর্স নির্বাচন করুন।',
            'amount.required' => 'পরিশোধিত টাকার পরিমাণ উল্লেখ করুন।',
        ]);

        $course = Course::findOrFail($validated['course_id']);
        $batchId = !empty($validated['batch_id']) ? (int) $validated['batch_id'] : $course->currentOrLatestBatch()?->id;
        $rawPhone = trim($validated['student_phone']);
        $cleanPhone = preg_replace('/[^0-9]/', '', $rawPhone);
        
        $email = trim($validated['student_email'] ?? '') ?: ($cleanPhone . '@student.amarbangla.edu');
        $rawPassword = trim($validated['password'] ?? '') ?: ('AB2026#' . random_int(100, 999));
        $username = trim($validated['username'] ?? '') ?: $rawPhone;
        $trxId = trim($validated['transaction_id'] ?? '') ?: ('MANUAL' . now()->format('YmdHis') . random_int(10, 99));

        try {
            DB::beginTransaction();

            // 1. Find or create User
            $user = User::where('phone', $rawPhone)
                ->orWhere('phone', $cleanPhone)
                ->orWhere('email', $email)
                ->first();

            if (!$user) {
                $user = new User();
                $user->name = $validated['student_name'];
                $user->email = $email;
                $user->phone = $rawPhone;
                $user->role = 'student';
            }

            $user->username = $username;
            $user->password = Hash::make($rawPassword);
            $user->plain_password = $rawPassword;
            $user->save();

            // 2. Find or create Enrollment (scoped by batch when batch exists)
            $enrollmentQuery = Enrollment::where('course_id', $course->id)
                ->where(function ($q) use ($rawPhone, $cleanPhone, $email) {
                    $q->where('student_phone', $rawPhone)
                      ->orWhere('student_phone', $cleanPhone)
                      ->orWhere('student_email', $email);
                });

            if ($batchId) {
                $enrollmentQuery->where(function ($q) use ($batchId) {
                    $q->where('batch_id', $batchId)->orWhereNull('batch_id');
                });
            }

            $enrollment = $enrollmentQuery->first();

            if (!$enrollment) {
                $enrollment = Enrollment::create([
                    'user_id' => $user->id,
                    'course_id' => $course->id,
                    'batch_id' => $batchId,
                    'student_name' => $validated['student_name'],
                    'student_email' => $email,
                    'student_phone' => $rawPhone,
                    'status' => 'active',
                    'enrolled_at' => now(),
                    'expires_at' => now()->addMonths(12),
                ]);
            } else {
                $enrollment->update([
                    'user_id' => $user->id,
                    'batch_id' => $enrollment->batch_id ?? $batchId,
                    'student_name' => $validated['student_name'],
                    'student_email' => $email,
                    'student_phone' => $rawPhone,
                    'status' => 'active',
                    'enrolled_at' => now(),
                ]);
            }

            // 3. Create completed Payment record
            Payment::create([
                'enrollment_id' => $enrollment->id,
                'course_id' => $course->id,
                'batch_id' => $batchId ?? $enrollment->batch_id,
                'student_name' => $validated['student_name'],
                'student_email' => $email,
                'student_phone' => $rawPhone,
                'amount' => (float) $validated['amount'],
                'payment_method' => $validated['payment_method'],
                'transaction_id' => $trxId,
                'sender_phone' => ($validated['sender_phone'] ?? null) ?: $rawPhone,
                'status' => 'completed',
                'notes' => ($validated['notes'] ?? null) ?: 'এডমিন প্যানেল থেকে ম্যানুয়ালি ভর্তি নিশ্চিতকৃত।',
            ]);

            // Auto-clean any other duplicate pending enrollments for this student in same batch
            Enrollment::where('course_id', $course->id)
                ->when($batchId, fn ($q) => $q->where(fn ($sub) => $sub->where('batch_id', $batchId)->orWhereNull('batch_id')))
                ->where('id', '!=', $enrollment->id)
                ->where('status', 'pending')
                ->where(function ($q) use ($rawPhone, $cleanPhone, $email) {
                    $q->where('student_phone', $rawPhone)
                      ->orWhere('student_phone', $cleanPhone)
                      ->orWhere('student_email', $email);
                })
                ->delete();

            DB::commit();

            return back()->with('success', "শিক্ষার্থী {$validated['student_name']} সফলভাবে ম্যানুয়ালি ভর্তি করা হয়েছে! ইউজার আইডি: {$username}, পাসওয়ার্ড: {$rawPassword} (TrxID: {$trxId})");

        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'শিক্ষার্থী ভর্তি করতে সমস্যা হয়েছে: ' . $e->getMessage());
        }
    }

    /**
     * Ensure all confirmed students with completed payments or enrollments
     * have an active Enrollment record and a linked User account.
     */
    public static function reconcileEnrolledStudents(?Course $course = null): void
    {
        $courseId = $course?->id ?? Course::first()?->id;
        if (!$courseId) {
            return;
        }

        $defaultBatchId = Batch::where('course_id', $courseId)
            ->orderBy('batch_number', 'asc')
            ->orderBy('id', 'asc')
            ->value('id');

        // 1. Ensure every completed payment for this course has an active Enrollment
        $completedPayments = Payment::where(function ($q) use ($courseId) {
                $q->where('course_id', $courseId)
                  ->orWhereNull('course_id');
            })
            ->where('status', 'completed')
            ->get();

        foreach ($completedPayments as $payment) {
            $rawPhone = trim((string) $payment->student_phone);
            $cleanPhone = preg_replace('/[^0-9]/', '', $rawPhone);
            $email = trim((string) $payment->student_email);

            $enrollment = null;
            if ($payment->enrollment_id) {
                $enrollment = Enrollment::find($payment->enrollment_id);
            }

            if (!$enrollment) {
                $enrollmentQuery = Enrollment::where(function ($q) use ($rawPhone, $cleanPhone, $email) {
                    if (!empty($rawPhone)) {
                        $q->where('student_phone', $rawPhone);
                        if (!empty($cleanPhone)) {
                            $q->orWhere('student_phone', $cleanPhone);
                        }
                    }
                    if (!empty($email)) {
                        $q->orWhere('student_email', $email);
                    }
                })->where(function ($q) use ($courseId) {
                    $q->where('course_id', $courseId)->orWhereNull('course_id');
                });

                if ($payment->batch_id) {
                    $enrollmentQuery->where(function ($q) use ($payment) {
                        $q->where('batch_id', $payment->batch_id)->orWhereNull('batch_id');
                    });
                }

                $enrollment = $enrollmentQuery->first();
            }

            $targetBatchId = $payment->batch_id ?? $enrollment?->batch_id ?? $defaultBatchId;

            if (!$enrollment) {
                $enrollment = Enrollment::create([
                    'course_id' => $courseId,
                    'batch_id' => $targetBatchId,
                    'student_name' => $payment->student_name,
                    'student_email' => $email,
                    'student_phone' => $rawPhone,
                    'status' => 'active',
                    'enrolled_at' => $payment->created_at ?? now(),
                    'expires_at' => now()->addMonths(12),
                ]);
            } else {
                $updates = [];
                if ($enrollment->status !== 'active') {
                    $updates['status'] = 'active';
                }
                if (!$enrollment->course_id) {
                    $updates['course_id'] = $courseId;
                }
                if (!$enrollment->batch_id && $targetBatchId) {
                    $updates['batch_id'] = $targetBatchId;
                }
                if (!empty($payment->student_name) && $enrollment->student_name !== $payment->student_name) {
                    $updates['student_name'] = $payment->student_name;
                }
                if (!empty($email) && $enrollment->student_email !== $email) {
                    $updates['student_email'] = $email;
                }
                if (!empty($updates)) {
                    $enrollment->update($updates);
                }
            }

            $paymentUpdates = [];
            if ($payment->enrollment_id !== $enrollment->id) {
                $paymentUpdates['enrollment_id'] = $enrollment->id;
            }
            if ($payment->course_id !== $courseId) {
                $paymentUpdates['course_id'] = $courseId;
            }
            if (!$payment->batch_id && ($enrollment->batch_id ?? $targetBatchId)) {
                $paymentUpdates['batch_id'] = $enrollment->batch_id ?? $targetBatchId;
            }
            if (!empty($paymentUpdates)) {
                $payment->update($paymentUpdates);
            }

            self::ensureUserForEnrollment($enrollment);
        }

        // 2. Also ensure any existing active or completed enrollments have valid user_id, course_id & batch_id
        $enrollments = Enrollment::where(function ($q) use ($courseId) {
                $q->where('course_id', $courseId)->orWhereNull('course_id');
            })
            ->whereIn('status', ['active', 'completed'])
            ->get();

        foreach ($enrollments as $enr) {
            $updates = [];
            if ($enr->status !== 'active') {
                $updates['status'] = 'active';
            }
            if (!$enr->course_id) {
                $updates['course_id'] = $courseId;
            }
            if (!$enr->batch_id && $defaultBatchId) {
                $updates['batch_id'] = $defaultBatchId;
            }
            if (!empty($updates)) {
                $enr->update($updates);
            }

            if (!$enr->user_id || !$enr->user) {
                self::ensureUserForEnrollment($enr);
            }
        }
    }

    /**
     * Ensure an Enrollment is linked to a valid student User
     */
    public static function ensureUserForEnrollment(Enrollment $enrollment): User
    {
        $rawPhone = trim((string) $enrollment->student_phone);
        $cleanPhone = preg_replace('/[^0-9]/', '', $rawPhone);
        $email = trim((string) $enrollment->student_email);

        $user = User::where(function ($q) use ($rawPhone, $cleanPhone, $email) {
            if (!empty($rawPhone)) {
                $q->where('phone', $rawPhone);
                if (!empty($cleanPhone)) {
                    $q->orWhere('phone', $cleanPhone)
                      ->orWhere('username', $cleanPhone);
                }
            }
            if (!empty($email)) {
                $q->orWhere('email', $email);
            }
        })->first();

        if (!$user) {
            $username = strlen($cleanPhone) >= 11 ? substr($cleanPhone, -11) : ($rawPhone ?: 'stu_' . $enrollment->id);
            if (User::where('username', $username)->exists()) {
                $username = $username . '_' . $enrollment->id;
            }
            $userEmail = !empty($email) ? $email : ($username . '@student.amarbangla.edu');
            if (User::where('email', $userEmail)->exists()) {
                $userEmail = 'stu_' . $enrollment->id . '_' . $userEmail;
            }
            $defaultPwd = 'AB2026#' . rand(100, 999);

            $user = User::create([
                'name' => $enrollment->student_name,
                'email' => $userEmail,
                'phone' => $rawPhone,
                'username' => $username,
                'role' => 'student',
                'password' => Hash::make($defaultPwd),
                'plain_password' => $defaultPwd,
            ]);
        } else {
            $userUpdates = [];
            if (!empty($enrollment->student_name) && $user->name !== $enrollment->student_name) {
                $userUpdates['name'] = $enrollment->student_name;
            }
            if (empty($user->phone) && !empty($rawPhone)) {
                $userUpdates['phone'] = $rawPhone;
            }
            if (!empty($email) && $user->email !== $email && !User::where('email', $email)->where('id', '!=', $user->id)->exists()) {
                $userUpdates['email'] = $email;
            }
            if (!empty($userUpdates)) {
                $user->update($userUpdates);
            }
        }

        if ($enrollment->user_id !== $user->id) {
            $enrollment->update(['user_id' => $user->id]);
        }

        return $user;
    }

    /**
     * Admin Attendance Sessions Overview
     */
    public function attendanceIndex(Request $request)
    {
        $primaryCourse = Course::find($request->input('course_id')) ?? Course::first();
        self::reconcileEnrolledStudents($primaryCourse);

        $batches = $primaryCourse
            ? Batch::where('course_id', $primaryCourse->id)
                ->orderBy('batch_number', 'asc')
                ->orderBy('id', 'asc')
                ->get()
            : collect();
        $selectedBatchId = $request->filled('batch_id') ? (int) $request->input('batch_id') : null;

        $totalActiveStudents = Enrollment::where('course_id', $primaryCourse?->id)
            ->when($selectedBatchId, fn ($q) => $q->where('batch_id', $selectedBatchId))
            ->whereIn('status', ['active', 'completed'])
            ->count();

        $batchStudentCounts = Enrollment::where('course_id', $primaryCourse?->id)
            ->whereIn('status', ['active', 'completed'])
            ->whereNotNull('batch_id')
            ->selectRaw('batch_id, COUNT(*) as total')
            ->groupBy('batch_id')
            ->pluck('total', 'batch_id');

        $sessions = AttendanceSession::with('batch')
            ->where('course_id', $primaryCourse?->id)
            ->when($selectedBatchId, fn ($q) => $q->where('batch_id', $selectedBatchId))
            ->withCount(['attendances as present_count' => function ($q) {
                $q->whereIn('status', ['present', 'late']);
            }])
            ->orderBy('session_date', 'desc')
            ->orderBy('id', 'desc')
            ->paginate(15)
            ->withQueryString();

        $totalSessions = AttendanceSession::where('course_id', $primaryCourse?->id)
            ->when($selectedBatchId, fn ($q) => $q->where('batch_id', $selectedBatchId))
            ->where('status', '!=', 'cancelled')
            ->count();

        // Calculate average attendance across sessions
        $allSessions = AttendanceSession::where('course_id', $primaryCourse?->id)
            ->when($selectedBatchId, fn ($q) => $q->where('batch_id', $selectedBatchId))
            ->where('status', '!=', 'cancelled')
            ->withCount(['attendances as present_count' => fn($q) => $q->whereIn('status', ['present', 'late'])])
            ->get();

        $avgPercentage = 0;
        if ($allSessions->count() > 0 && $totalActiveStudents > 0) {
            $totalPossible = $allSessions->sum(function ($s) use ($batchStudentCounts, $totalActiveStudents) {
                return $s->batch_id && isset($batchStudentCounts[$s->batch_id])
                    ? (int) $batchStudentCounts[$s->batch_id]
                    : $totalActiveStudents;
            });
            $totalPresentSum = $allSessions->sum('present_count');
            $avgPercentage = $totalPossible > 0 ? (int) round(($totalPresentSum / $totalPossible) * 100) : 0;
        }

        // Today's attendance session if any
        $todaySession = AttendanceSession::where('course_id', $primaryCourse?->id)
            ->when($selectedBatchId, fn ($q) => $q->where('batch_id', $selectedBatchId))
            ->whereDate('session_date', now()->toDateString())
            ->withCount(['attendances as present_count' => fn($q) => $q->whereIn('status', ['present', 'late'])])
            ->first();

        $courses = Course::all();

        return view('admin.attendance.index', compact(
            'primaryCourse',
            'courses',
            'batches',
            'selectedBatchId',
            'sessions',
            'totalActiveStudents',
            'batchStudentCounts',
            'totalSessions',
            'avgPercentage',
            'todaySession'
        ));
    }

    /**
     * Create New Attendance Session
     */
    public function storeAttendanceSession(Request $request)
    {
        $primaryCourse = Course::find($request->input('course_id')) ?? Course::first();
        $validated = $request->validate([
            'batch_id' => ['nullable', 'exists:batches,id'],
            'title' => ['required', 'string', 'max:255'],
            'session_date' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $session = AttendanceSession::create([
            'course_id' => $primaryCourse->id,
            'batch_id' => !empty($validated['batch_id']) ? (int) $validated['batch_id'] : null,
            'title' => $validated['title'],
            'session_date' => $validated['session_date'],
            'started_at' => now(),
            'status' => 'completed',
            'is_active' => true,
            'notes' => $validated['notes'] ?? null,
            'created_by' => Auth::id(),
        ]);

        return redirect()->route('admin.attendance.session', $session->id)
            ->with('success', 'নতুন ক্লাস সেশন সফলভাবে তৈরি করা হয়েছে! এখন উপস্থিতি পরিচালনা করুন।');
    }

    /**
     * View Attendance Sheet for a Session
     */
    public function showAttendanceSession(AttendanceSession $session)
    {
        $session->load('batch');
        $course = $session->course ?? Course::first();
        self::reconcileEnrolledStudents($course);

        // Get all active enrolled students for this session's batch (or all batches if batch_id is null)
        $enrollments = Enrollment::where('course_id', $course->id)
            ->when($session->batch_id, fn ($q) => $q->where('batch_id', $session->batch_id))
            ->whereIn('status', ['active', 'completed'])
            ->with(['user', 'batch'])
            ->orderBy('student_name', 'asc')
            ->get();

        // Get map of user_id => Attendance record
        $attendances = Attendance::where('attendance_session_id', $session->id)
            ->get()
            ->keyBy('user_id');

        $presentCount = $attendances->filter(fn($a) => $a->isPresent())->count();
        $totalEnrolled = $enrollments->count();
        $percentage = $totalEnrolled > 0 ? (int) round(($presentCount / $totalEnrolled) * 100) : 0;

        return view('admin.attendance.sheet', compact(
            'session',
            'course',
            'enrollments',
            'attendances',
            'presentCount',
            'totalEnrolled',
            'percentage'
        ));
    }

    /**
     * Toggle Student Attendance in a Session
     */
    public function toggleAttendance(Request $request, AttendanceSession $session)
    {
        $userId = $request->input('user_id');
        $enrollmentId = $request->input('enrollment_id');

        $enrollment = null;
        if ($enrollmentId) {
            $enrollment = Enrollment::find($enrollmentId);
        }

        if (!$userId && $enrollment) {
            $user = $enrollment->user ?? self::ensureUserForEnrollment($enrollment);
            $userId = $user->id;
        }

        if (!$enrollment && $userId) {
            $enrollment = Enrollment::where('user_id', $userId)
                ->where('course_id', $session->course_id)
                ->when($session->batch_id, fn ($q) => $q->where('batch_id', $session->batch_id))
                ->first();
        }

        if (!$userId) {
            return back()->with('error', 'শিক্ষার্থীর লগইন তথ্য পাওয়া যায়নি।');
        }

        $user = User::find($userId);
        if (!$user && $enrollment) {
            $user = self::ensureUserForEnrollment($enrollment);
            $userId = $user->id;
        }

        $attendance = Attendance::where('attendance_session_id', $session->id)
            ->where('user_id', $userId)
            ->first();

        if ($attendance && $attendance->status === 'present') {
            $attendance->update([
                'status' => 'absent',
            ]);
            $newStatus = 'absent';
        } else {
            if ($attendance) {
                $attendance->update([
                    'status' => 'present',
                    'attended_at' => now(),
                    'join_method' => 'manual_admin',
                ]);
            } else {
                Attendance::create([
                    'attendance_session_id' => $session->id,
                    'user_id' => $userId,
                    'course_id' => $session->course_id,
                    'enrollment_id' => $enrollment?->id,
                    'status' => 'present',
                    'attended_at' => now(),
                    'join_method' => 'manual_admin',
                ]);
            }
            $newStatus = 'present';
        }

        if ($request->wantsJson() || $request->ajax()) {
            $totalEnrolled = Enrollment::where('course_id', $session->course_id)
                ->when($session->batch_id, fn ($q) => $q->where('batch_id', $session->batch_id))
                ->whereIn('status', ['active', 'completed'])
                ->count();

            $presentCount = Attendance::where('attendance_session_id', $session->id)
                ->whereIn('status', ['present', 'late'])
                ->count();

            $absentCount = max(0, $totalEnrolled - $presentCount);
            $percentage = $totalEnrolled > 0 ? (int) round(($presentCount / $totalEnrolled) * 100) : 0;

            return response()->json([
                'success' => true,
                'status' => $newStatus,
                'user_id' => $userId,
                'enrollment_id' => $enrollment?->id,
                'present_count' => $presentCount,
                'absent_count' => $absentCount,
                'total_enrolled' => $totalEnrolled,
                'percentage' => $percentage,
                'attended_at' => now()->format('h:i A'),
                'join_method' => 'manual_admin',
                'message' => 'শিক্ষার্থীর উপস্থিতি সফলভাবে আপডেট করা হয়েছে!',
            ]);
        }

        return back()->with('success', 'শিক্ষার্থীর উপস্থিতি সফলভাবে আপডেট করা হয়েছে!');
    }

    /**
     * Mark All Enrolled Students Present for a Session
     */
    public function markAllPresent(Request $request, AttendanceSession $session)
    {
        $course = $session->course ?? Course::first();
        self::reconcileEnrolledStudents($course);

        $enrollments = Enrollment::where('course_id', $session->course_id)
            ->when($session->batch_id, fn ($q) => $q->where('batch_id', $session->batch_id))
            ->whereIn('status', ['active', 'completed'])
            ->get();

        foreach ($enrollments as $enr) {
            $userId = $enr->user_id;
            if (!$userId || !$enr->user) {
                $user = self::ensureUserForEnrollment($enr);
                $userId = $user->id;
            }

            Attendance::updateOrCreate(
                [
                    'attendance_session_id' => $session->id,
                    'user_id' => $userId,
                ],
                [
                    'course_id' => $session->course_id,
                    'enrollment_id' => $enr->id,
                    'status' => 'present',
                    'attended_at' => now(),
                    'join_method' => 'manual_admin',
                ]
            );
        }

        $msg = 'সকল সক্রিয় শিক্ষার্থীকে উপস্থিত মার্ক করা হয়েছে!';
        if ($request->wantsJson() || $request->ajax()) {
            $totalEnrolled = $enrollments->count();
            return response()->json([
                'success' => true,
                'message' => $msg,
                'present_count' => $totalEnrolled,
                'absent_count' => 0,
                'total_enrolled' => $totalEnrolled,
                'percentage' => 100,
                'attended_at' => now()->format('h:i A'),
                'join_method' => 'manual_admin',
            ]);
        }

        return back()->with('success', $msg);
    }

    /**
     * Delete an Attendance Session
     */
    public function destroyAttendanceSession(AttendanceSession $session)
    {
        $session->delete();
        return redirect()->route('admin.attendance.index')
            ->with('success', 'ক্লাস সেশন ও উপস্থিতি রেকর্ড সফলভাবে মুছে ফেলা হয়েছে।');
    }

    /**
     * Student-wise Attendance Summary
     */
    public function attendanceStudents(Request $request)
    {
        $primaryCourse = Course::find($request->input('course_id')) ?? Course::first();
        self::reconcileEnrolledStudents($primaryCourse);
        $search = trim((string) $request->input('search', ''));

        $batches = $primaryCourse
            ? Batch::where('course_id', $primaryCourse->id)
                ->orderBy('batch_number', 'asc')
                ->orderBy('id', 'asc')
                ->get()
            : collect();
        $selectedBatchId = $request->filled('batch_id') ? (int) $request->input('batch_id') : null;

        $allCourseSessions = AttendanceSession::where('course_id', $primaryCourse?->id)
            ->where('status', '!=', 'cancelled')
            ->get(['id', 'batch_id']);

        $totalSessions = $selectedBatchId
            ? $allCourseSessions->filter(fn ($s) => $s->batch_id === $selectedBatchId || is_null($s->batch_id))->count()
            : $allCourseSessions->count();

        $studentsQuery = Enrollment::where('course_id', $primaryCourse?->id)
            ->when($selectedBatchId, fn ($q) => $q->where('batch_id', $selectedBatchId))
            ->whereIn('status', ['active', 'completed'])
            ->with(['batch', 'user.attendances' => function ($q) use ($primaryCourse) {
                $q->where('course_id', $primaryCourse?->id);
            }]);

        if (!empty($search)) {
            $studentsQuery->where(function ($q) use ($search) {
                $q->where('student_name', 'like', "%{$search}%")
                  ->orWhere('student_phone', 'like', "%{$search}%")
                  ->orWhere('student_email', 'like', "%{$search}%");
            });
        }

        $students = $studentsQuery->orderBy('student_name', 'asc')->paginate(30)->withQueryString();
        $courses = Course::all();

        return view('admin.attendance.students', compact(
            'primaryCourse',
            'courses',
            'batches',
            'selectedBatchId',
            'students',
            'totalSessions',
            'allCourseSessions',
            'search'
        ));
    }

    /**
     * Certificate Management Dashboard
     */
    public function certificates(Request $request)
    {
        $primaryCourse = Course::first();
        $batches = Batch::where('is_active', true)->orderBy('batch_number', 'asc')->get();
        $selectedBatchId = $request->query('batch_id') ? (int) $request->query('batch_id') : null;
        $search = trim($request->query('search', ''));
        $tab = $request->query('tab', 'all'); // all, issued, eligible, revoked

        // Base enrollment query for active & completed students
        $enrollmentsQuery = Enrollment::where('course_id', $primaryCourse?->id)
            ->whereIn('status', ['active', 'completed'])
            ->with(['batch', 'user', 'certificate'])
            ->when($selectedBatchId, fn ($q) => $q->where('batch_id', $selectedBatchId));

        if (!empty($search)) {
            $enrollmentsQuery->where(function ($q) use ($search) {
                $q->where('student_name', 'like', "%{$search}%")
                  ->orWhere('student_phone', 'like', "%{$search}%")
                  ->orWhere('student_email', 'like', "%{$search}%")
                  ->orWhereHas('certificate', function ($c) use ($search) {
                      $c->where('certificate_number', 'like', "%{$search}%");
                  });
            });
        }

        if ($tab === 'issued') {
            $enrollmentsQuery->whereHas('certificate', fn ($c) => $c->where('status', 'issued'));
        } elseif ($tab === 'revoked') {
            $enrollmentsQuery->whereHas('certificate', fn ($c) => $c->where('status', 'revoked'));
        }

        $allEnrollments = $enrollmentsQuery->orderBy('id', 'desc')->get();

        // Calculate attendance stats & eligibility for each enrollment
        $allEnrollments->each(function ($enrollment) use ($primaryCourse) {
            $user = $enrollment->user;
            if ($user) {
                $stats = $user->attendanceStatsForCourse($primaryCourse?->id, $enrollment->batch_id);
                $enrollment->attendance_percentage = $stats['percentage'] ?? 0;
                $enrollment->present_count = $stats['present_count'] ?? 0;
                $enrollment->total_sessions = $stats['total_sessions'] ?? 0;
            } else {
                $enrollment->attendance_percentage = 0;
                $enrollment->present_count = 0;
                $enrollment->total_sessions = 0;
            }
            $enrollment->is_eligible = $enrollment->attendance_percentage >= 80;
        });

        if ($tab === 'eligible') {
            $allEnrollments = $allEnrollments->filter(fn ($e) => $e->is_eligible && (!$e->certificate || $e->certificate->status !== 'issued'));
        }

        // Summary counts
        $totalStudents = Enrollment::where('course_id', $primaryCourse?->id)
            ->whereIn('status', ['active', 'completed'])
            ->when($selectedBatchId, fn ($q) => $q->where('batch_id', $selectedBatchId))
            ->count();

        $totalIssued = Certificate::where('course_id', $primaryCourse?->id)
            ->where('status', 'issued')
            ->when($selectedBatchId, fn ($q) => $q->where('batch_id', $selectedBatchId))
            ->count();

        $totalRevoked = Certificate::where('course_id', $primaryCourse?->id)
            ->where('status', 'revoked')
            ->when($selectedBatchId, fn ($q) => $q->where('batch_id', $selectedBatchId))
            ->count();

        return view('admin.certificates', compact(
            'primaryCourse',
            'batches',
            'selectedBatchId',
            'search',
            'tab',
            'allEnrollments',
            'totalStudents',
            'totalIssued',
            'totalRevoked'
        ));
    }

    /**
     * Issue or Reissue a Certificate to an Enrolled Student
     */
    public function issueCertificate(Request $request)
    {
        $validated = $request->validate([
            'enrollment_id' => 'required|exists:enrollments,id',
            'issue_date' => 'nullable|date',
            'student_name' => 'nullable|string|max:255',
            'grade_text' => 'nullable|string|max:100',
            'attendance_percentage' => 'nullable|integer|min:0|max:100',
            'notes' => 'nullable|string|max:1000',
        ], [
            'enrollment_id.required' => 'শিক্ষার্থীর ভর্তি রেকর্ড আবশ্যক।',
            'enrollment_id.exists' => 'প্রদত্ত ভর্তি রেকর্ডটি খুঁজে পাওয়া যায়নি।',
        ]);

        $enrollment = Enrollment::with(['user', 'course', 'batch'])->findOrFail($validated['enrollment_id']);
        $user = $enrollment->user;

        // Auto-heal/create user link if enrollment has none
        if (!$user) {
            $user = User::firstOrCreate(
                ['email' => $enrollment->student_email ?: ($enrollment->student_phone . '@amar-bangla.edu')],
                [
                    'name' => $enrollment->student_name,
                    'phone' => $enrollment->student_phone,
                    'role' => 'student',
                    'password' => Hash::make($enrollment->student_phone ?: '12345678'),
                ]
            );
            $enrollment->update(['user_id' => $user->id]);
        }

        $course = $enrollment->course ?? Course::first();
        $batch = $enrollment->batch;

        // Calculate attendance percentage if not explicitly provided
        $attPct = isset($validated['attendance_percentage']) && $validated['attendance_percentage'] !== null
            ? (int) $validated['attendance_percentage']
            : ($user->attendanceStatsForCourse($course?->id, $enrollment->batch_id)['percentage'] ?? 100);

        $studentName = !empty($validated['student_name']) ? trim($validated['student_name']) : $enrollment->student_name;
        $courseTitle = $course?->bangla_title ?? $course?->title ?? 'সাংবাদিকতা, আইন ও উপস্থাপনা';
        $batchName = $batch?->name ?? '১ম ব্যাচ';
        $issueDate = !empty($validated['issue_date']) ? Carbon::parse($validated['issue_date']) : Carbon::today();
        $gradeText = !empty($validated['grade_text']) ? trim($validated['grade_text']) : 'কৃতিত্বের সাথে উত্তীর্ণ';

        // Check if certificate already exists for this enrollment or user+course
        $certificate = Certificate::where('enrollment_id', $enrollment->id)->first()
            ?? Certificate::where('user_id', $user->id)->where('course_id', $course?->id)->first();

        if ($certificate) {
            $certificate->update([
                'enrollment_id' => $enrollment->id,
                'user_id' => $user->id,
                'course_id' => $course?->id,
                'batch_id' => $batch?->id,
                'student_name' => $studentName,
                'student_email' => $enrollment->student_email,
                'student_phone' => $enrollment->student_phone,
                'course_title' => $courseTitle,
                'batch_name' => $batchName,
                'issue_date' => $issueDate,
                'status' => 'issued',
                'attendance_percentage' => $attPct,
                'grade_text' => $gradeText,
                'notes' => $validated['notes'] ?? null,
                'created_by' => Auth::id(),
            ]);
        } else {
            $certificateNumber = Certificate::generateCertificateNumber($batch?->id);
            $certificate = Certificate::create([
                'certificate_number' => $certificateNumber,
                'enrollment_id' => $enrollment->id,
                'user_id' => $user->id,
                'course_id' => $course?->id,
                'batch_id' => $batch?->id,
                'student_name' => $studentName,
                'student_email' => $enrollment->student_email,
                'student_phone' => $enrollment->student_phone,
                'course_title' => $courseTitle,
                'batch_name' => $batchName,
                'issue_date' => $issueDate,
                'status' => 'issued',
                'attendance_percentage' => $attPct,
                'grade_text' => $gradeText,
                'notes' => $validated['notes'] ?? null,
                'created_by' => Auth::id(),
            ]);
        }

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => "{$studentName}-এর সার্টিফিকেট সফলভাবে ইস্যু করা হয়েছে।",
                'certificate' => $certificate,
                'certificate_url' => route('certificates.show', $certificate->certificate_number),
                'verify_url' => route('certificates.verify', $certificate->certificate_number),
            ]);
        }

        return redirect()->back()->with('success', "{$studentName}-এর সার্টিফিকেট সফলভাবে ইস্যু করা হয়েছে (আইডি: {$certificate->certificate_number})।");
    }

    /**
     * Revoke an issued Certificate
     */
    public function revokeCertificate(Request $request, Certificate $certificate)
    {
        $certificate->update(['status' => 'revoked']);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => "সার্টিফিকেট ({$certificate->certificate_number}) সফলভাবে বাতিল (Revoked) করা হয়েছে।",
            ]);
        }

        return redirect()->back()->with('success', "সার্টিফিকেট ({$certificate->certificate_number}) সফলভাবে বাতিল (Revoked) করা হয়েছে।");
    }

    /**
     * Reissue / Restore a revoked Certificate
     */
    public function reissueCertificate(Request $request, Certificate $certificate)
    {
        $certificate->update(['status' => 'issued']);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => "সার্টিফিকেট ({$certificate->certificate_number}) পুনরায় সক্রিয় করা হয়েছে।",
            ]);
        }

        return redirect()->back()->with('success', "সার্টিফিকেট ({$certificate->certificate_number}) পুনরায় সক্রিয় করা হয়েছে।");
    }

    /**
     * Delete a Certificate
     */
    public function destroyCertificate(Request $request, Certificate $certificate)
    {
        $number = $certificate->certificate_number;
        $certificate->delete();

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => "সার্টিফিকেট ({$number}) মুছে ফেলা হয়েছে।",
            ]);
        }

        return redirect()->back()->with('success', "সার্টিফিকেট ({$number}) মুছে ফেলা হয়েছে।");
    }

    /**
     * Website Visitors Log & Analytics List
     */
    public function visitors(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $device = trim((string) $request->query('device', ''));
        $date = trim((string) $request->query('date', ''));
        $type = trim((string) $request->query('type', 'all')); // all, new, registered

        $query = VisitorLog::with('user:id,name,email,phone')
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('ip_address', 'like', "%{$search}%")
                        ->orWhere('path', 'like', "%{$search}%")
                        ->orWhere('browser', 'like', "%{$search}%")
                        ->orWhere('referer', 'like', "%{$search}%")
                        ->orWhereHas('user', function ($u) use ($search) {
                            $u->where('name', 'like', "%{$search}%")
                              ->orWhere('phone', 'like', "%{$search}%")
                              ->orWhere('email', 'like', "%{$search}%");
                        });
                });
            })
            ->when($device !== '', fn ($q) => $q->where('device_type', $device))
            ->when($date !== '', fn ($q) => $q->whereDate('visited_at', $date))
            ->when($type === 'registered', fn ($q) => $q->whereNotNull('user_id'))
            ->when($type === 'new', fn ($q) => $q->whereNull('user_id'));

        $visitors = $query->orderByDesc('visited_at')
            ->orderByDesc('id')
            ->paginate(30)
            ->withQueryString();

        $totalVisits = VisitorLog::count();
        $todayVisits = VisitorLog::whereDate('visited_at', Carbon::today())->count();
        $registeredVisits = VisitorLog::whereNotNull('user_id')->count();
        $newVisits = VisitorLog::whereNull('user_id')->count();
        $uniqueIpsToday = VisitorLog::whereDate('visited_at', Carbon::today())
            ->whereNotNull('ip_address')
            ->distinct('ip_address')
            ->count('ip_address');
        $mobileVisits = VisitorLog::where('device_type', 'Mobile')->count();

        return view('admin.visitors', compact(
            'visitors',
            'totalVisits',
            'todayVisits',
            'registeredVisits',
            'newVisits',
            'uniqueIpsToday',
            'mobileVisits',
            'search',
            'device',
            'date',
            'type'
        ));
    }

    /**
     * Clear old visitor logs (keeps today's or clears all)
     */
    public function clearVisitors(Request $request)
    {
        VisitorLog::query()->delete();

        return redirect()->route('admin.visitors.index')
            ->with('success', 'সকল ভিজিটর লগ সফলভাবে পরিষ্কার করা হয়েছে।');
    }

    /**
     * Admin Support Tickets Inbox
     */
    public function supportIndex(Request $request)
    {
        $status = trim((string) $request->query('status', 'all'));
        $search = trim((string) $request->query('search', ''));

        $tickets = SupportTicket::withCount('replies')
            ->when($status !== 'all' && $status !== '', fn ($q) => $q->where('status', $status))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('ticket_number', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhere('subject', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('last_reply_at')
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        $totalTickets = SupportTicket::count();
        $openTickets = SupportTicket::where('status', 'open')->count();
        $inProgressTickets = SupportTicket::where('status', 'in_progress')->count();
        $resolvedTickets = SupportTicket::whereIn('status', ['resolved', 'closed'])->count();

        return view('admin.support.index', compact(
            'tickets',
            'status',
            'search',
            'totalTickets',
            'openTickets',
            'inProgressTickets',
            'resolvedTickets'
        ));
    }

    /**
     * Admin Support Ticket Conversation View
     */
    public function supportShow(SupportTicket $ticket)
    {
        $ticket->load(['user', 'replies.user']);

        return view('admin.support.show', compact('ticket'));
    }

    /**
     * Admin Reply to Support Ticket
     */
    public function supportReply(Request $request, SupportTicket $ticket)
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:3000'],
            'status' => ['nullable', 'string', 'in:open,in_progress,resolved,closed'],
        ], [
            'message.required' => 'উত্তর লিখুন।',
        ]);

        SupportReply::create([
            'support_ticket_id' => $ticket->id,
            'user_id' => Auth::id(),
            'is_admin' => true,
            'message' => trim($validated['message']),
        ]);

        $ticket->update([
            'status' => $validated['status'] ?? 'in_progress',
            'last_reply_at' => now(),
        ]);

        return back()->with('success', 'টিকেটটির উত্তর সফলভাবে পাঠানো হয়েছে।');
    }

    /**
     * Admin Update Support Ticket Status
     */
    public function supportUpdateStatus(Request $request, SupportTicket $ticket)
    {
        $validated = $request->validate([
            'status' => ['required', 'string', 'in:open,in_progress,resolved,closed'],
        ]);

        $ticket->update(['status' => $validated['status']]);

        return back()->with('success', 'টিকেটের স্ট্যাটাস আপডেট করা হয়েছে।');
    }

    /**
     * Fetch Batch-wise Students & Group Link for WhatsApp Group Builder Modal
     */
    public function whatsappGroupData(Request $request)
    {
        $batchId = $request->input('batch_id');
        $statusFilter = $request->input('status', 'completed');

        $batch = $batchId && $batchId !== 'all'
            ? Batch::find($batchId)
            : (Course::first()?->currentOrLatestBatch()
                ?? Batch::where('is_active', true)->orderByDesc('batch_number')->orderByDesc('id')->first()
                ?? Batch::orderByDesc('batch_number')->orderByDesc('id')->first());

        if (!$batch) {
            return response()->json([
                'success' => false,
                'message' => 'কোনো ব্যাচ পাওয়া যায়নি।',
            ], 404);
        }

        $students = $this->getBatchStudentsForWhatsapp($batch, $statusFilter);

        return response()->json([
            'success' => true,
            'batch' => [
                'id' => $batch->id,
                'name' => $batch->name,
                'batch_code' => $batch->batch_code,
                'whatsapp_group_link' => $batch->whatsapp_group_link,
            ],
            'students' => $students,
        ]);
    }

    /**
     * Save or Update Batch WhatsApp Group Invite Link
     */
    public function saveBatchWhatsappLink(Request $request, Batch $batch)
    {
        $validated = $request->validate([
            'whatsapp_group_link' => ['nullable', 'url', 'max:500'],
        ], [
            'whatsapp_group_link.url' => 'সঠিক WhatsApp গ্রুপ ইনভাইট লিংক দিন (https://chat.whatsapp.com/...)।',
        ]);

        $link = trim((string) ($validated['whatsapp_group_link'] ?? ''));
        $batch->update([
            'whatsapp_group_link' => $link !== '' ? $link : null,
        ]);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'whatsapp_group_link' => $batch->whatsapp_group_link,
                'message' => "{$batch->name}-এর WhatsApp গ্রুপ লিংক সংরক্ষণ করা হয়েছে!",
            ]);
        }

        return back()->with('success', "{$batch->name}-এর WhatsApp গ্রুপ লিংক সংরক্ষণ করা হয়েছে!");
    }

    /**
     * Export Batch Students as Google Contacts CSV for 1-Click WhatsApp Group Creation
     */
    public function exportWhatsappContactsCsv(Request $request): StreamedResponse
    {
        $batchId = $request->input('batch_id');
        $statusFilter = $request->input('status', 'completed');

        $batch = $batchId && $batchId !== 'all'
            ? Batch::findOrFail($batchId)
            : (Course::first()?->currentOrLatestBatch()
                ?? Batch::orderByDesc('batch_number')->orderByDesc('id')->firstOrFail());

        $students = $this->getBatchStudentsForWhatsapp($batch, $statusFilter);
        $prefix = $batch->batch_code ?: $batch->name;
        $safeBatchSlug = preg_replace('/[^A-Za-z0-9_-]+/', '-', $prefix) ?: ('batch-' . $batch->id);
        $filename = 'whatsapp-contacts-' . strtolower($safeBatchSlug) . '-' . now()->format('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($students, $prefix, $batch) {
            $handle = fopen('php://output', 'w');
            // UTF-8 BOM for Excel & Google Contacts Bangla support
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'Name',
                'Given Name',
                'Phone 1 - Type',
                'Phone 1 - Value',
                'Group Membership',
            ]);

            foreach ($students as $student) {
                $contactName = $prefix . ' - ' . $student['name'];
                fputcsv($handle, [
                    $contactName,
                    $contactName,
                    'Mobile',
                    $student['intl_phone'],
                    '* myContacts ::: ' . $batch->name,
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Build deduplicated batch student list with normalized WhatsApp numbers
     */
    private function getBatchStudentsForWhatsapp(Batch $batch, string $statusFilter = 'completed'): array
    {
        $statuses = $statusFilter === 'all' ? ['completed', 'pending'] : ['completed'];

        $payments = Payment::where('batch_id', $batch->id)
            ->whereIn('status', $statuses)
            ->orderBy('student_name')
            ->get(['id', 'student_name', 'student_phone', 'student_email', 'status']);

        $seen = [];
        $list = [];

        foreach ($payments as $p) {
            $phones = $this->formatWhatsappPhones((string) $p->student_phone);
            if ($phones['wa'] === '') {
                continue;
            }
            if (isset($seen[$phones['wa']])) {
                continue;
            }
            $seen[$phones['wa']] = true;

            $list[] = [
                'id' => $p->id,
                'name' => trim((string) $p->student_name) ?: 'শিক্ষার্থী',
                'raw_phone' => trim((string) $p->student_phone),
                'wa_phone' => $phones['wa'],
                'intl_phone' => $phones['intl'],
                'email' => $p->student_email,
                'status' => $p->status,
            ];
        }

        return $list;
    }

    /**
     * Normalize Bangladeshi / international phone numbers for WhatsApp & Google Contacts
     */
    private function formatWhatsappPhones(string $rawPhone): array
    {
        $digits = preg_replace('/[^0-9]/', '', $rawPhone) ?? '';
        if ($digits === '') {
            return ['wa' => '', 'intl' => ''];
        }

        if (str_starts_with($digits, '01') && strlen($digits) === 11) {
            $digits = '88' . $digits;
        } elseif (str_starts_with($digits, '1') && strlen($digits) === 10) {
            $digits = '880' . $digits;
        } elseif (str_starts_with($digits, '00')) {
            $digits = substr($digits, 2);
        }

        return [
            'wa' => $digits,
            'intl' => '+' . $digits,
        ];
    }
}
