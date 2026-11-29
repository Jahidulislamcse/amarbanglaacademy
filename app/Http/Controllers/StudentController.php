<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\AttendanceSession;
use App\Models\Certificate;
use App\Models\Course;
use App\Models\CourseMaterial;
use App\Models\Enrollment;
use App\Models\LiveMeeting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class StudentController extends Controller
{
    /**
     * Student LMS Dashboard
     */
    public function dashboard()
    {
        $user = Auth::user();

        // Find active enrollment for the student
        $enrollment = Enrollment::with(['course.modules.lessons', 'batch'])
            ->where(function ($q) use ($user) {
                $q->where('user_id', $user->id)
                  ->orWhere('student_email', $user->email);
                if (!empty($user->phone)) {
                    $q->orWhere('student_phone', $user->phone);
                }
            })
            ->whereIn('status', ['active', 'completed'])
            ->latest()
            ->first();

        // Auto-heal enrollment user link if needed
        if ($enrollment && $enrollment->user_id !== $user->id) {
            $enrollment->update(['user_id' => $user->id, 'status' => 'active']);
        }

        // Get main course details with syllabus modules (shared across all batches)
        $course = $enrollment?->course ?? Course::with(['modules.lessons', 'instructors'])->first();
        $studentBatch = $enrollment?->batch;
        $studentBatchId = $enrollment?->batch_id;

        // Active or next scheduled live meeting scoped to student's batch (or global)
        $currentMeeting = $course?->currentOrNextMeeting($studentBatchId);

        if ($currentMeeting) {
            $isLiveNow = (bool) $currentMeeting->is_live_now;
        } elseif ($studentBatchId && $course && $course->liveMeetings()->exists()) {
            $isLiveNow = false;
        } else {
            $isLiveNow = (bool) $course?->is_live_now;
        }

        // All scheduled live meetings for student schedule timeline (batch + global)
        $scheduledMeetings = [];
        if ($course) {
            $scheduledMeetings = LiveMeeting::with('materials')
                ->where('course_id', $course->id)
                ->where('status', '!=', 'cancelled')
                ->when($studentBatchId, function ($q) use ($studentBatchId) {
                    $q->where(function ($sub) use ($studentBatchId) {
                        $sub->where('batch_id', $studentBatchId)->orWhereNull('batch_id');
                    });
                })
                ->orderBy('starts_at', 'asc')
                ->get();
        }

        // Calculate attendance stats for student in their batch
        $attendanceStats = $user->attendanceStatsForCourse($course?->id, $studentBatchId);

        // Fetch all class sessions with this student's attendance record
        $sessions = [];
        if ($course) {
            $sessions = AttendanceSession::where('course_id', $course->id)
                ->where('status', '!=', 'cancelled')
                ->when($studentBatchId, function ($q) use ($studentBatchId) {
                    $q->where(function ($sub) use ($studentBatchId) {
                        $sub->where('batch_id', $studentBatchId)->orWhereNull('batch_id');
                    });
                })
                ->with(['attendances' => function ($q) use ($user) {
                    $q->where('user_id', $user->id);
                }])
                ->orderBy('session_date', 'desc')
                ->orderBy('id', 'desc')
                ->get();
        }

        // Fetch all meetings that have published recordings for this batch (or global)
        $recordings = [];
        if ($course) {
            $recordings = LiveMeeting::with('materials')
                ->where('course_id', $course->id)
                ->withRecordings()
                ->when($studentBatchId, function ($q) use ($studentBatchId) {
                    $q->where(function ($sub) use ($studentBatchId) {
                        $sub->where('batch_id', $studentBatchId)->orWhereNull('batch_id');
                    });
                })
                ->orderBy('starts_at', 'asc')
                ->get();
        }

        // Fetch issued certificate for student if exists
        $certificate = null;
        if ($enrollment) {
            $certificate = Certificate::where('enrollment_id', $enrollment->id)
                ->where('status', 'issued')
                ->latest()
                ->first();
        }
        if (!$certificate) {
            $certificate = Certificate::where('user_id', $user->id)
                ->where('status', 'issued')
                ->latest()
                ->first();
        }

        return view('student.dashboard', compact(
            'user',
            'enrollment',
            'course',
            'studentBatch',
            'currentMeeting',
            'isLiveNow',
            'scheduledMeetings',
            'attendanceStats',
            'sessions',
            'recordings',
            'certificate'
        ));
    }

    /**
     * View Student Certificate or Redirect
     */
    public function certificate()
    {
        $user = Auth::user();
        $certificate = Certificate::where('user_id', $user->id)
            ->where('status', 'issued')
            ->latest()
            ->first();

        if (!$certificate) {
            return redirect()->to(route('student.dashboard') . '#certificate')
                ->with('info', 'আপনার কোর্স সমাপনী ও প্রয়োজনীয় উপস্থিতি মূল্যায়নের পর সার্টিফিকেট প্রদান করা হবে।');
        }

        return redirect()->route('certificates.show', $certificate->certificate_number);
    }

    /**
     * Watch Class Recording (Unbranded Secure Video Player)
     */
    public function watchRecording(LiveMeeting $meeting)
    {
        $user = Auth::user();

        if (!$meeting->hasRecording()) {
            return redirect()->route('student.dashboard')->with('error', 'এই ক্লাসের রেকর্ডিং এখনো প্রকাশ করা হয়নি।');
        }

        $enrollment = Enrollment::with('batch')
            ->where(function ($q) use ($user) {
                $q->where('user_id', $user->id)
                  ->orWhere('student_email', $user->email);
                if (!empty($user->phone)) {
                    $q->orWhere('student_phone', $user->phone);
                }
            })
            ->whereIn('status', ['active', 'completed'])
            ->latest()
            ->first();

        $studentBatchId = $enrollment?->batch_id;
        if ($user->isStudent() && $studentBatchId && $meeting->batch_id && $meeting->batch_id !== $studentBatchId) {
            return redirect()->route('student.dashboard')->with('error', 'এই রেকর্ডিংটি আপনার নির্ধারিত ব্যাচের জন্য নয়।');
        }

        $course = $meeting->course ?? Course::first();
        $scopeBatchId = $user->isStudent() ? $studentBatchId : $meeting->batch_id;

        // Other recordings in this course batch (or global) for playlist
        $otherRecordings = LiveMeeting::where('course_id', $course->id)
            ->withRecordings()
            ->when($scopeBatchId, function ($q) use ($scopeBatchId) {
                $q->where(function ($sub) use ($scopeBatchId) {
                    $sub->where('batch_id', $scopeBatchId)->orWhereNull('batch_id');
                });
            })
            ->orderBy('starts_at', 'asc')
            ->get();

        $meeting->load('materials');

        return view('student.recording-player', compact(
            'user',
            'course',
            'meeting',
            'otherRecordings'
        ));
    }

    /**
     * Direct Live Class Meeting Redirect (Regular Zoom or Google Meet)
     */
    public function joinLiveClass()
    {
        $user = Auth::user();

        $enrollment = Enrollment::with(['course', 'batch'])
            ->where(function ($q) use ($user) {
                $q->where('user_id', $user->id)
                  ->orWhere('student_email', $user->email);
                if (!empty($user->phone)) {
                    $q->orWhere('student_phone', $user->phone);
                }
            })
            ->where('status', 'active')
            ->latest()
            ->first();

        $course = $enrollment?->course ?? Course::first();
        $studentBatchId = $enrollment?->batch_id;

        // Check date/time based meeting first, then fallback to course attributes
        $currentMeeting = $course?->currentOrNextMeeting($studentBatchId);

        if ($currentMeeting) {
            $isLive = (bool) $currentMeeting->is_live_now;
        } elseif ($studentBatchId && $course && $course->liveMeetings()->exists()) {
            $isLive = false;
        } else {
            $isLive = (bool) $course?->is_live_now;
        }

        $meetingUrl = trim((string) ($currentMeeting?->meeting_url ?? $course?->live_meeting_url ?? ''));
        $scheduleText = $currentMeeting?->formatted_schedule
            ?? $enrollment?->batch?->formatted_schedule
            ?? $course?->live_schedule_text
            ?? 'রাত ৯:০০ টা';

        // If not live yet and user is a student, redirect to dashboard with schedule notice
        if ($user->role === 'student' && !$isLive) {
            return redirect()->route('student.dashboard')
                ->with('info', "ক্লাস এখনো শুরু হয়নি বা লাইভ লিংক সক্রিয় করা হয়নি। পরবর্তী ক্লাসের সময়সূচি: {$scheduleText}। নির্ধারিত সময়ে ক্লাস শুরু হলে বাটনটি সক্রিয় হবে।");
        }

        // Automatic attendance record when student joins live class
        if ($user->role === 'student' && $course) {
            $topic = $currentMeeting?->title ?: ($course->live_class_topic ?: ('লাইভ ক্লাস (' . now()->format('d M Y') . ')'));
            $sessionDate = $currentMeeting?->starts_at?->toDateString() ?: now()->toDateString();

            $session = AttendanceSession::where('course_id', $course->id)
                ->whereDate('session_date', $sessionDate)
                ->when($studentBatchId, fn ($q) => $q->where('batch_id', $studentBatchId))
                ->first();

            if (!$session) {
                $session = AttendanceSession::create([
                    'course_id' => $course->id,
                    'batch_id' => $studentBatchId,
                    'title' => $topic,
                    'session_date' => $sessionDate,
                    'started_at' => now(),
                    'is_active' => true,
                    'status' => 'completed',
                ]);
            }

            Attendance::firstOrCreate(
                [
                    'attendance_session_id' => $session->id,
                    'user_id' => $user->id,
                ],
                [
                    'course_id' => $course->id,
                    'enrollment_id' => $enrollment?->id,
                    'status' => 'present',
                    'attended_at' => now(),
                    'ip_address' => request()->ip(),
                    'join_method' => 'online_join',
                ]
            );
        }

        if (!empty($meetingUrl)) {
            // Direct redirect to Zoom / Google Meet meeting URL
            return redirect()->away($meetingUrl);
        }

        return redirect()->route('student.dashboard')
            ->with('info', 'বর্তমান ক্লাসের লাইভ মিটিং লিংক এখনো সক্রিয় হয়নি। ক্লাস শুরুর ১৫-২০ মিনিট পূর্বে এখানে লিংক সক্রিয় করা হবে অথবা WhatsApp গ্রুপে চোখ রাখুন।');
    }

    /**
     * Classroom route (redirects directly to live meeting URL)
     */
    public function classroom()
    {
        return $this->joinLiveClass();
    }

    /**
     * Direct View Course Material (PDF inline, or interactive viewer for DOC/PPT)
     */
    public function viewMaterial(CourseMaterial $material)
    {
        $user = Auth::user();
        $this->authorizeMaterialAccess($user, $material);

        $disk = Storage::disk('public');
        if (!$disk->exists($material->file_path)) {
            abort(404, 'ম্যাটেরিয়াল ফাইলটি সার্ভারে পাওয়া যায়নি।');
        }

        $fullPath = $disk->path($material->file_path);

        if (strtolower($material->file_type) === 'pdf') {
            return response()->file($fullPath, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="' . addslashes($material->file_name) . '"',
            ]);
        }

        // For Word & PowerPoint documents (DOC, DOCX, PPT, PPTX):
        return view('student.material-viewer', compact('material', 'user'));
    }

    /**
     * Secure Download Course Material
     */
    public function downloadMaterial(CourseMaterial $material)
    {
        $user = Auth::user();
        $this->authorizeMaterialAccess($user, $material);

        $disk = Storage::disk('public');
        if (!$disk->exists($material->file_path)) {
            abort(404, 'ম্যাটেরিয়াল ফাইলটি সার্ভারে পাওয়া যায়নি।');
        }

        $material->increment('download_count');

        return $disk->download($material->file_path, $material->file_name);
    }

    /**
     * Authorize that the authenticated student has access to this material
     */
    protected function authorizeMaterialAccess(User $user, CourseMaterial $material): void
    {
        if ($user->isAdmin()) {
            return;
        }

        $meeting = $material->liveMeeting;
        $courseId = $material->course_id ?? $meeting?->course_id;
        $batchId = $material->batch_id ?? $meeting?->batch_id;

        $enrollment = Enrollment::where(function ($q) use ($user) {
                $q->where('user_id', $user->id)
                  ->orWhere('student_email', $user->email);
                if (!empty($user->phone)) {
                    $q->orWhere('student_phone', $user->phone);
                }
            })
            ->when($courseId, fn ($q) => $q->where('course_id', $courseId))
            ->whereIn('status', ['active', 'completed'])
            ->first();

        if (!$enrollment) {
            abort(403, 'এই ম্যাটেরিয়ালটি দেখার বা ডাউনলোড করার অনুমতি আপনার অ্যাকাউন্টে নেই।');
        }

        if ($batchId && $enrollment->batch_id && $enrollment->batch_id !== $batchId) {
            abort(403, 'এই ম্যাটেরিয়ালটি আপনার নির্ধারিত ব্যাচের জন্য নয়।');
        }
    }
}
