@extends('layouts.student')

@section('title', 'স্টুডেন্ট এলএমএস পোর্টাল - আমার বাংলা একাডেমি')

@section('content')
@php
    $activeMeeting = $currentMeeting ?? $course?->currentOrNextMeeting($enrollment?->batch_id);
    $isLiveNow = isset($isLiveNow)
        ? (bool) $isLiveNow
        : (($activeMeeting && $activeMeeting->is_live_now) || ($course?->is_live_now));
    $liveTopic = $activeMeeting?->title ?: ($course?->live_class_topic ?? ($course?->bangla_title ?? 'সাংবাদিকতা, আইন ও উপস্থাপনা'));
    $liveSchedule = $activeMeeting?->formatted_schedule ?: ($studentBatch?->formatted_schedule ?? ($course?->live_schedule_text ?? 'রাত ৯:০০ টা'));
    $liveMeetingId = $activeMeeting?->meeting_id ?: $course?->live_meeting_id;
    $liveMeetingPasscode = $activeMeeting?->meeting_passcode ?: $course?->live_meeting_passcode;
    $batchDisplayName = $studentBatch?->name ?? $course?->batch_no ?? '১ম ব্যাচ';
@endphp

<div class="space-y-5 sm:space-y-6">

    <!-- ==================== SECTION 1: OVERVIEW & LIVE CLASS ==================== -->
    <section id="overview" class="scroll-mt-20 sm:scroll-mt-24 space-y-5 sm:space-y-6">

        <!-- Compact Mobile Student Welcome & Batch Strip (< sm) -->
        <div class="sm:hidden bg-white rounded-2xl border border-slate-200 p-3.5 shadow-sm flex items-center justify-between gap-3">
            <div class="flex items-center gap-2.5 min-w-0">
                <div class="w-9 h-9 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center font-extrabold text-sm shrink-0">
                    {{ !empty($user->name) ? mb_strtoupper(mb_substr($user->name, 0, 1, 'UTF-8'), 'UTF-8') : 'শ' }}
                </div>
                <div class="min-w-0">
                    <div class="text-xs font-extrabold text-slate-900 truncate">{{ $user->name }}</div>
                    <div class="text-[11px] text-slate-500 font-medium truncate">
                        {{ $course?->bangla_title ?? 'সাংবাদিকতা, আইন ও উপস্থাপনা' }}
                    </div>
                </div>
            </div>
            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-800 border border-emerald-200 shrink-0">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                {{ $batchDisplayName }}
            </span>
        </div>

        <!-- 0. CLASS SCHEDULE NOTICE BANNER -->
        <div class="bg-gradient-to-r from-emerald-50 via-teal-50 to-blue-50 border-2 border-emerald-500/30 rounded-2xl sm:rounded-3xl p-4 sm:p-5 shadow-sm flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div class="flex items-start sm:items-center gap-3 sm:gap-3.5">
                <div class="w-10 h-10 sm:w-11 sm:h-11 rounded-2xl bg-emerald-600 text-white flex items-center justify-center text-base sm:text-lg shrink-0 shadow-md shadow-emerald-600/20">
                    <i class="fa-solid fa-bullhorn animate-bounce"></i>
                </div>
                <div class="min-w-0">
                    <div class="flex items-center gap-2 flex-wrap">
                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-600 text-white shadow-sm">
                            <i class="fa-solid fa-bell text-[10px]"></i>
                            <span>ক্লাস শিডিউল নোটিশ</span>
                        </span>
                        <span class="text-xs font-bold text-emerald-950">
                            লাইভ ক্লাসের সাপ্তাহিক সময়সূচি
                        </span>
                    </div>
                    <p class="text-xs sm:text-sm text-slate-800 font-semibold mt-1 leading-relaxed">
                        আমাদের সকল লাইভ ক্লাস <span class="text-emerald-900 font-extrabold underline decoration-emerald-500 decoration-2">প্রতি বৃহস্পতি, শুক্র ও শনিবার</span> রাত ৯:০০ টায় অনুষ্ঠিত হবে।
                    </p>
                </div>
            </div>

            <!-- Days Badges -->
            <div class="grid grid-cols-2 sm:flex items-center gap-2 flex-wrap shrink-0">
                <span class="inline-flex items-center justify-center gap-1.5 px-2.5 py-1.5 rounded-xl text-xs font-bold bg-white text-emerald-900 border border-emerald-200 shadow-sm">
                    <i class="fa-regular fa-calendar-check text-emerald-600 text-xs"></i>
                    <span>বৃহস্পতিবার</span>
                </span>
                <span class="inline-flex items-center justify-center gap-1.5 px-2.5 py-1.5 rounded-xl text-xs font-bold bg-white text-emerald-900 border border-emerald-200 shadow-sm">
                    <i class="fa-regular fa-calendar-check text-emerald-600 text-xs"></i>
                    <span>শুক্রবার</span>
                </span>
                <span class="inline-flex items-center justify-center gap-1.5 px-2.5 py-1.5 rounded-xl text-xs font-bold bg-white text-emerald-900 border border-emerald-200 shadow-sm">
                    <i class="fa-regular fa-calendar-check text-emerald-600 text-xs"></i>
                    <span>শনিবার</span>
                </span>
                <span class="inline-flex items-center justify-center gap-1.5 px-2.5 py-1.5 rounded-xl text-xs font-bold bg-emerald-700 text-white shadow-sm">
                    <i class="fa-regular fa-clock text-xs"></i>
                    <span>রাত ৯:০০ টা</span>
                </span>
            </div>
        </div>

        <!-- 1. LIVE CLASSROOM HERO SECTION (Direct Meeting Redirect Feature) -->
        <div class="bg-gradient-to-br from-slate-900 via-emerald-950 to-slate-950 rounded-2xl sm:rounded-3xl p-5 sm:p-7 lg:p-8 text-white shadow-xl relative overflow-hidden border border-emerald-900/60">
            <!-- Decorative Background Accent -->
            <div class="absolute -right-16 -top-16 w-64 h-64 bg-emerald-500/10 rounded-full blur-3xl pointer-events-none"></div>

            <div class="relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-5 sm:gap-6 items-center">
                <!-- Left text -->
                <div class="lg:col-span-8 space-y-3">
                    <div class="flex items-center gap-2 flex-wrap">
                        @if($isLiveNow)
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-black bg-rose-600 text-white animate-pulse shadow-md shadow-rose-600/30">
                                <span class="w-2 h-2 rounded-full bg-white"></span>
                                লাইভ ক্লাস চলছে (LIVE NOW)
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30">
                                <i class="fa-solid fa-clock text-xs"></i>
                                শিডিউল করা লাইভ ক্লাস
                            </span>
                        @endif
                        <span class="text-xs text-slate-300 font-medium">প্ল্যাটফর্ম: {{ $course?->live_platform ?? 'Zoom & Google Meet' }}</span>
                    </div>

                    <h2 class="text-lg sm:text-2xl lg:text-3xl font-extrabold leading-snug">
                        {{ $liveTopic }}
                    </h2>

                    <!-- Prominent Class Schedule Box when not live -->
                    @if(!$isLiveNow)
                        <div class="inline-flex items-center gap-3 p-3 sm:px-4 sm:py-2.5 bg-amber-500/10 border border-amber-500/30 rounded-2xl text-amber-200 w-full sm:w-auto">
                            <div class="w-9 h-9 rounded-xl bg-amber-500/20 text-amber-300 flex items-center justify-center text-base shrink-0">
                                <i class="fa-regular fa-calendar-check"></i>
                            </div>
                            <div class="min-w-0">
                                <span class="text-[11px] text-amber-300/80 block font-medium">পরবর্তী ক্লাসের সময়সূচি:</span>
                                <strong class="text-sm sm:text-base text-amber-200 font-bold block truncate">
                                    {{ $liveSchedule }}
                                </strong>
                            </div>
                        </div>
                    @endif

                    <p class="text-xs sm:text-sm text-slate-300 leading-relaxed max-w-2xl">
                        @if($isLiveNow)
                            ক্লাস শুরু হয়েছে! নিচের বাটনে ক্লিক করে সরাসরি Zoom বা Google Meet-এ যুক্ত হতে পারবেন। কোনো পাসকোড লাগলে তা নিচে দেওয়া আছে।
                        @else
                            নির্ধারিত ক্লাসের সময়ে এডমিন থেকে ক্লাস শুরু করা হলে নিচের বাটনটি স্বয়ংক্রিয়ভাবে সক্রিয় হবে এবং আপনি সরাসরি ক্লাসে যোগ দিতে পারবেন।
                        @endif
                    </p>

                    <!-- Meeting Details Badges if available when live -->
                    @if($isLiveNow && ($liveMeetingId || $liveMeetingPasscode))
                        <div class="flex items-center gap-2.5 sm:gap-3 pt-1 text-xs font-mono flex-wrap">
                            @if($liveMeetingId)
                                <div class="bg-white/10 px-3 py-1.5 rounded-xl border border-white/15 flex items-center gap-2">
                                    <span class="text-slate-400 font-sans">মিটিং আইডি:</span>
                                    <strong class="text-white select-all">{{ $liveMeetingId }}</strong>
                                </div>
                            @endif
                            @if($liveMeetingPasscode)
                                <div class="bg-white/10 px-3 py-1.5 rounded-xl border border-white/15 flex items-center gap-2">
                                    <span class="text-slate-400 font-sans">পাসকোড:</span>
                                    <strong class="text-white select-all">{{ $liveMeetingPasscode }}</strong>
                                </div>
                            @endif
                        </div>
                    @endif
                </div>

                <!-- Right Big Action Button -->
                <div class="lg:col-span-4 flex flex-col items-stretch sm:items-start lg:items-end justify-center">
                    @if($isLiveNow)
                        <!-- Active Button when class is Live Now -->
                        <a href="{{ route('student.live-class') }}" target="_blank"
                           class="w-full sm:w-auto inline-flex items-center justify-center gap-2.5 bg-gradient-to-r from-emerald-500 to-teal-500 hover:from-emerald-600 hover:to-teal-600 text-white font-black text-sm sm:text-base px-6 py-4 rounded-2xl shadow-xl shadow-emerald-500/30 transform hover:-translate-y-0.5 active:scale-95 transition">
                            <span class="w-2.5 h-2.5 rounded-full bg-white animate-ping"></span>
                            <i class="fa-solid fa-video text-lg"></i>
                            <span>সরাসরি ক্লাসে যোগ দিন</span>
                            <i class="fa-solid fa-arrow-up-right-from-square text-xs"></i>
                        </a>
                        <span class="text-[11px] text-emerald-300 font-semibold mt-2 text-center lg:text-right w-full">
                            এখন লাইভ চলছে — এক ক্লিকে ক্লাসে যোগ দিন
                        </span>
                    @else
                        <!-- Disabled Button before Scheduled Time / when not live -->
                        <div class="w-full sm:w-auto inline-flex items-center justify-center gap-2.5 bg-slate-800/90 text-slate-400 font-bold text-sm sm:text-base px-5 sm:px-6 py-3.5 sm:py-4 rounded-2xl border border-slate-700/80 cursor-not-allowed select-none shadow-inner text-center">
                            <i class="fa-solid fa-lock text-slate-500 shrink-0"></i>
                            <span>ক্লাস শুরুর সময়ে লিংক সক্রিয় হবে</span>
                        </div>
                        <div class="w-full text-center lg:text-right mt-2.5 space-y-0.5">
                            <span class="text-[11px] text-amber-300 font-semibold block">
                                <i class="fa-solid fa-clock text-[10px] mr-1"></i>
                                শিডিউল: {{ $liveSchedule }}
                            </span>
                            <span class="text-[10px] text-slate-400 block">
                                নির্ধারিত সময়ে বাটনটি সক্রিয় হবে
                            </span>
                            @if(isset($recordings) && count($recordings) > 0)
                                <a href="{{ route('student.recordings.watch', $recordings->last()->id) }}"
                                   class="inline-flex items-center gap-1.5 text-[11px] text-emerald-400 hover:text-emerald-300 font-bold hover:underline pt-1">
                                    <i class="fa-solid fa-circle-play text-[10px]"></i>
                                    <span>সর্বশেষ ক্লাস রেকর্ডিং দেখুন</span>
                                    <i class="fa-solid fa-arrow-right text-[9px]"></i>
                                </a>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- 2. STUDENT STATS & BATCH INFO -->
        <div class="grid grid-cols-1 min-[380px]:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
            <!-- Enrolled Course -->
            <div class="bg-white p-3.5 sm:p-4 rounded-2xl border border-slate-200 shadow-sm flex items-center gap-3">
                <div class="w-10 h-10 sm:w-11 sm:h-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-base sm:text-lg shrink-0">
                    <i class="fa-solid fa-book-open-reader"></i>
                </div>
                <div class="min-w-0">
                    <div class="text-[11px] font-semibold text-slate-500">ভর্তিকৃত কোর্স</div>
                    <div class="text-xs sm:text-sm font-bold text-slate-900 truncate" title="{{ $course?->bangla_title }}">
                        {{ $course?->bangla_title ?? 'সাংবাদিকতা, আইন ও উপস্থাপনা' }}
                    </div>
                </div>
            </div>

            <!-- Batch & Schedule -->
            <div class="bg-white p-3.5 sm:p-4 rounded-2xl border border-slate-200 shadow-sm flex items-center gap-3">
                <div class="w-10 h-10 sm:w-11 sm:h-11 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-base sm:text-lg shrink-0">
                    <i class="fa-solid fa-calendar-days"></i>
                </div>
                <div class="min-w-0">
                    <div class="text-[11px] font-semibold text-slate-500">ক্লাসের দিন ও সময়</div>
                    <div class="text-xs sm:text-sm font-bold text-slate-900 leading-snug">
                        প্রতি বৃহস্পতি, শুক্র ও শনিবার
                    </div>
                    <div class="text-[10px] text-emerald-700 font-semibold mt-0.5 truncate">রাত ৯:০০ টা ({{ $batchDisplayName }})</div>
                </div>
            </div>

            <!-- Total Classes / Attendance -->
            <div class="bg-white p-3.5 sm:p-4 rounded-2xl border border-slate-200 shadow-sm flex items-center gap-3">
                <div class="w-10 h-10 sm:w-11 sm:h-11 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center text-base sm:text-lg shrink-0">
                    <i class="fa-solid fa-clipboard-user"></i>
                </div>
                <div class="min-w-0 flex-1">
                    <div class="flex items-center justify-between gap-1">
                        <span class="text-[11px] font-semibold text-slate-500 truncate">আমার উপস্থিতি</span>
                        <span class="text-xs font-black {{ ($attendanceStats['percentage'] ?? 100) >= 80 ? 'text-emerald-600' : 'text-amber-600' }}">
                            {{ $attendanceStats['percentage'] ?? 100 }}%
                        </span>
                    </div>
                    <div class="text-xs font-bold text-slate-900 mt-0.5 truncate">
                        @if(($attendanceStats['total_sessions'] ?? 0) > 0)
                            {{ $attendanceStats['present_count'] }}/{{ $attendanceStats['total_sessions'] }} টি ক্লাসে উপস্থিত
                        @else
                            ক্লাস শুরু অপেক্ষায় (১০০%)
                        @endif
                    </div>
                    <div class="w-full bg-slate-100 rounded-full h-1.5 mt-1.5 overflow-hidden">
                        <div class="h-full {{ ($attendanceStats['percentage'] ?? 100) >= 80 ? 'bg-emerald-500' : 'bg-amber-500' }} rounded-full transition-all"
                             style="width: {{ min(100, $attendanceStats['percentage'] ?? 100) }}%"></div>
                    </div>
                </div>
            </div>

            <!-- Enrollment Status -->
            <div class="bg-white p-3.5 sm:p-4 rounded-2xl border border-slate-200 shadow-sm flex items-center gap-3">
                <div class="w-10 h-10 sm:w-11 sm:h-11 rounded-xl bg-green-50 text-green-600 flex items-center justify-center text-base sm:text-lg shrink-0">
                    <i class="fa-solid fa-circle-check"></i>
                </div>
                <div class="min-w-0">
                    <div class="text-[11px] font-semibold text-slate-500">ভর্তি স্ট্যাটাস</div>
                    <div class="text-xs sm:text-sm font-bold text-green-700 flex items-center gap-1">
                        <span>সক্রিয় শিক্ষার্থী</span>
                    </div>
                    <div class="text-[10px] text-slate-500 font-medium mt-0.5 truncate">{{ $batchDisplayName }}</div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== SECTION 2: CLASS SCHEDULE & MEETINGS ==================== -->
    <section id="schedule" class="scroll-mt-20 sm:scroll-mt-24">
        <div class="bg-white rounded-2xl sm:rounded-3xl border border-slate-200 shadow-sm p-4 sm:p-6 lg:p-7 space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-4 border-b border-slate-100">
                <div>
                    <h3 class="font-bold text-base sm:text-lg text-slate-900 flex items-center gap-2">
                        <i class="fa-solid fa-calendar-days text-emerald-600"></i>
                        <span>ক্লাসের তারিখ ও সময়সূচি (Class Schedule Calendar)</span>
                    </h3>
                    <p class="text-xs text-slate-500 mt-0.5">
                        লাইভ ক্লাস অনুষ্ঠিত হবে প্রতি বৃহস্পতি, শুক্র ও শনিবার রাত ৯:০০ টায়
                    </p>
                </div>
                <span class="text-xs font-semibold px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 self-start sm:self-auto shrink-0">
                    নির্ধারিত ক্লাস: {{ isset($scheduledMeetings) ? count($scheduledMeetings) : 0 }}টি
                </span>
            </div>

            @if(isset($scheduledMeetings) && count($scheduledMeetings) > 0)
                <!-- Mobile Card List (< sm) -->
                <div class="sm:hidden space-y-3">
                    @foreach($scheduledMeetings as $m)
                        @php $isThisMeetingLive = $m->is_live_now; @endphp
                        <div class="p-3.5 rounded-2xl border {{ $isThisMeetingLive ? 'border-rose-300 bg-rose-50/40' : 'border-slate-200 bg-slate-50/70' }} space-y-2.5">
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <div class="text-xs font-extrabold text-slate-900">
                                        {{ $m->starts_at ? $m->starts_at->format('d M, Y') : 'N/A' }}
                                        <span class="font-normal text-slate-500">({{ $m->starts_at ? $m->starts_at->isoFormat('dddd') : '' }})</span>
                                    </div>
                                    <div class="text-[11px] font-bold text-emerald-700 mt-0.5 flex items-center gap-1">
                                        <i class="fa-regular fa-clock text-[10px]"></i>
                                        <span>{{ $m->starts_at ? $m->starts_at->format('h:i A') : 'N/A' }}</span>
                                        @if($m->schedule_text)
                                            <span class="text-amber-700 font-medium">&bull; {{ $m->schedule_text }}</span>
                                        @endif
                                    </div>
                                </div>
                                @if($isThisMeetingLive)
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-100 text-rose-700 animate-pulse shrink-0">
                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-600"></span>
                                        লাইভ চলছে
                                    </span>
                                @elseif($m->starts_at && $m->starts_at->isPast())
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-slate-200/80 text-slate-700 shrink-0">
                                        সম্পন্ন
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-blue-50 text-blue-700 border border-blue-200 shrink-0">
                                        আসন্ন ক্লাস
                                    </span>
                                @endif
                            </div>

                            <div class="font-bold text-sm text-slate-900 leading-snug">
                                {{ $m->title }}
                            </div>

                            @if($m->materials && $m->materials->count() > 0)
                                <div class="pt-2 border-t border-slate-200/60 space-y-1.5">
                                    <span class="text-[11px] font-bold text-amber-800 flex items-center gap-1.5">
                                        <i class="fa-solid fa-paperclip text-[10px] text-amber-600"></i>
                                        <span>কোর্স ম্যাটেরিয়াল ও লেকচার শিট ({{ $m->materials->count() }}টি):</span>
                                    </span>
                                    <div class="space-y-1">
                                        @foreach($m->materials as $mat)
                                            <div class="p-2 rounded-xl bg-white border border-slate-200 flex items-center justify-between gap-2 shadow-2xs">
                                                <div class="flex items-center gap-2 min-w-0">
                                                    <i class="{{ $mat->file_icon }} text-xs shrink-0"></i>
                                                    <span class="text-xs font-semibold text-slate-800 truncate" title="{{ $mat->title }}">
                                                        {{ $mat->title }}
                                                    </span>
                                                    <span class="text-[9px] text-slate-400 font-mono shrink-0">({{ $mat->formatted_file_size }})</span>
                                                </div>
                                                <div class="flex items-center gap-1 shrink-0">
                                                    <a href="{{ route('student.materials.view', $mat->id) }}" target="_blank"
                                                       class="px-2 py-1 rounded-lg text-[10px] font-bold bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 transition"
                                                       title="সরাসরি দেখুন">
                                                        <i class="fa-regular fa-eye"></i> দেখুন
                                                    </a>
                                                    <a href="{{ route('student.materials.download', $mat->id) }}"
                                                       class="px-2 py-1 rounded-lg text-[10px] font-bold bg-slate-100 hover:bg-slate-200 text-slate-700 border border-slate-200 transition"
                                                       title="ডাউনলোড">
                                                        <i class="fa-solid fa-download"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            <div class="pt-1">
                                @if($isThisMeetingLive)
                                    <a href="{{ route('student.live-class') }}" target="_blank"
                                       class="w-full inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs shadow-sm transition">
                                        <i class="fa-solid fa-video text-[11px]"></i>
                                        <span>যুক্ত হন</span>
                                    </a>
                                @elseif($m->hasRecording())
                                    <a href="{{ route('student.recordings.watch', $m->id) }}"
                                       class="w-full inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-sm transition">
                                        <i class="fa-solid fa-circle-play text-[11px]"></i>
                                        <span>রেকর্ডিং দেখুন</span>
                                    </a>
                                @else
                                    <div class="w-full inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-xl bg-slate-200/70 text-slate-500 font-semibold text-xs">
                                        <i class="fa-solid fa-lock text-[10px]"></i>
                                        <span>নির্ধারিত সময়ে সক্রিয় হবে</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Desktop & Tablet Table (>= sm) -->
                <div class="hidden sm:block overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs sm:text-sm">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200 text-slate-600 font-bold uppercase tracking-wider text-[11px]">
                                <th class="py-2.5 px-3 sm:px-4">তারিখ ও বার</th>
                                <th class="py-2.5 px-3 sm:px-4">ক্লাসের সময়</th>
                                <th class="py-2.5 px-3 sm:px-4">ক্লাসের বিষয় / টপিক</th>
                                <th class="py-2.5 px-3 sm:px-4 text-center">স্ট্যাটাস</th>
                                <th class="py-2.5 px-3 sm:px-4 text-right">যোগদান</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($scheduledMeetings as $m)
                                @php $isThisMeetingLive = $m->is_live_now; @endphp
                                <tr class="hover:bg-slate-50/70 transition {{ $isThisMeetingLive ? 'bg-red-50/30' : '' }}">
                                    <td class="py-3 px-3 sm:px-4 whitespace-nowrap">
                                        <div class="font-bold text-slate-800">
                                            {{ $m->starts_at ? $m->starts_at->format('d M, Y') : 'N/A' }}
                                        </div>
                                        <div class="text-[10px] text-slate-400">
                                            {{ $m->starts_at ? $m->starts_at->isoFormat('dddd') : '' }}
                                        </div>
                                    </td>
                                    <td class="py-3 px-3 sm:px-4 whitespace-nowrap">
                                        <div class="font-bold text-slate-900 flex items-center gap-1">
                                            <i class="fa-regular fa-clock text-emerald-600 text-xs"></i>
                                            <span>{{ $m->starts_at ? $m->starts_at->format('h:i A') : 'N/A' }}</span>
                                        </div>
                                        @if($m->schedule_text)
                                            <div class="text-[10px] text-amber-700 mt-0.5">{{ $m->schedule_text }}</div>
                                        @endif
                                    </td>
                                    <td class="py-3 px-3 sm:px-4">
                                        <div class="font-semibold text-slate-900">{{ $m->title }}</div>
                                        @if($m->materials && $m->materials->count() > 0)
                                            <div class="mt-1.5 flex items-center gap-1.5 flex-wrap">
                                                <span class="text-[10px] text-amber-800 font-bold flex items-center gap-1">
                                                    <i class="fa-solid fa-paperclip text-[9px] text-amber-600"></i>
                                                    <span>ম্যাটেরিয়াল:</span>
                                                </span>
                                                @foreach($m->materials as $mat)
                                                    <div class="inline-flex items-center gap-1 px-2 py-0.5 rounded-lg bg-amber-50/80 hover:bg-amber-100 border border-amber-200/80 text-[11px] text-slate-800 transition">
                                                        <i class="{{ $mat->file_icon }} text-[10px]"></i>
                                                        <span class="font-medium max-w-[140px] truncate" title="{{ $mat->title }}">{{ $mat->title }}</span>
                                                        <a href="{{ route('student.materials.view', $mat->id) }}" target="_blank"
                                                           class="text-emerald-700 hover:text-emerald-900 font-bold text-[10px] px-1 hover:underline ml-0.5"
                                                           title="সরাসরি দেখুন">
                                                            দেখুন
                                                        </a>
                                                        <span class="text-slate-300">|</span>
                                                        <a href="{{ route('student.materials.download', $mat->id) }}"
                                                           class="text-slate-600 hover:text-slate-900 text-[10px] px-1"
                                                           title="ডাউনলোড ({{ $mat->formatted_file_size }})">
                                                            <i class="fa-solid fa-download text-[9px]"></i>
                                                        </a>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endif
                                    </td>
                                    <td class="py-3 px-3 sm:px-4 text-center whitespace-nowrap">
                                        @if($isThisMeetingLive)
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-bold bg-red-100 text-red-700 animate-pulse">
                                                <span class="w-1.5 h-1.5 rounded-full bg-red-600"></span>
                                                লাইভ চলছে
                                            </span>
                                        @elseif($m->starts_at && $m->starts_at->isPast())
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-slate-100 text-slate-600">
                                                সম্পন্ন
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-blue-50 text-blue-700 border border-blue-200">
                                                আসন্ন ক্লাস
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-3 px-3 sm:px-4 text-right whitespace-nowrap">
                                        @if($isThisMeetingLive)
                                            <a href="{{ route('student.live-class') }}" target="_blank"
                                               class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-red-600 hover:bg-red-700 text-white font-bold text-xs shadow-sm transition animate-pulse">
                                                <i class="fa-solid fa-video text-[10px]"></i>
                                                <span>যুক্ত হন</span>
                                            </a>
                                        @elseif($m->hasRecording())
                                            <a href="{{ route('student.recordings.watch', $m->id) }}"
                                               class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-sm transition">
                                                <i class="fa-solid fa-circle-play text-[10px]"></i>
                                                <span>রেকর্ডিং দেখুন</span>
                                            </a>
                                        @else
                                            <span class="text-slate-400 text-xs flex items-center justify-end gap-1">
                                                <i class="fa-solid fa-lock text-[10px]"></i>
                                                <span>লক</span>
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="p-6 rounded-2xl bg-slate-50 border border-slate-200/80 text-center">
                    <div class="w-11 h-11 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center mx-auto text-lg mb-2">
                        <i class="fa-regular fa-calendar"></i>
                    </div>
                    <p class="text-xs sm:text-sm font-bold text-slate-800">
                        নতুন ক্লাস শিডিউল শীঘ্রই প্রকাশ করা হবে
                    </p>
                    <p class="text-[11px] text-slate-500 mt-1 max-w-md mx-auto">
                        নিয়মিত ক্লাস প্রতি বৃহস্পতি, শুক্র ও শনিবার রাত ৯:০০ টায় অনুষ্ঠিত হয়। নতুন তারিখ যুক্ত হলে এখানে দেখতে পাবেন।
                    </p>
                </div>
            @endif
        </div>
    </section>

    <!-- ==================== SECTION 3: CLASS RECORDINGS ARCHIVE ==================== -->
    <section id="recordings" class="scroll-mt-20 sm:scroll-mt-24">
        <div class="bg-white rounded-2xl sm:rounded-3xl border border-slate-200 shadow-sm p-4 sm:p-6 lg:p-7 space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-4 border-b border-slate-100">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-lg font-bold shrink-0">
                        <i class="fa-solid fa-circle-play"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-base sm:text-lg text-slate-900">
                            ক্লাস রেকর্ডিং ও ভিডিও লেকচার
                        </h3>
                        <p class="text-xs text-slate-500 mt-0.5">
                            পূর্ববর্তী সকল ক্লাসের পূর্ণাঙ্গ রেকর্ডিং (সুরক্ষিত আনব্র্যান্ডেড প্লেয়ার)
                        </p>
                    </div>
                </div>
                <span class="text-xs font-semibold px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 self-start sm:self-auto shrink-0">
                    উপলব্ধ রেকর্ডিং: {{ isset($recordings) ? count($recordings) : 0 }}টি
                </span>
            </div>

            @if(isset($recordings) && count($recordings) > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-3.5 sm:gap-4">
                    @foreach($recordings as $index => $rec)
                        <div class="p-4 bg-slate-50 hover:bg-emerald-50/20 rounded-2xl border border-slate-200 hover:border-emerald-300 transition flex flex-col justify-between space-y-3 group">
                            <div>
                                <div class="flex items-center justify-between text-[11px] text-slate-500 mb-1.5">
                                    <span class="font-semibold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded border border-emerald-200">
                                        লেকচার #{{ $index + 1 }}
                                    </span>
                                    <span>{{ $rec->starts_at ? $rec->starts_at->format('d M, Y') : 'ক্লাস' }}</span>
                                </div>
                                <h4 class="font-bold text-sm text-slate-900 group-hover:text-emerald-800 transition line-clamp-2">
                                    {{ $rec->title }}
                                </h4>
                                @if($rec->recording_notes)
                                    <p class="text-[11px] text-slate-500 mt-1 line-clamp-1">
                                        {{ $rec->recording_notes }}
                                    </p>
                                @endif

                                @if($rec->materials && $rec->materials->count() > 0)
                                    <div class="mt-2 pt-2 border-t border-slate-200/60 flex items-center gap-1.5 flex-wrap">
                                        <span class="text-[10px] font-bold text-amber-800 flex items-center gap-1">
                                            <i class="fa-solid fa-paperclip text-[9px] text-amber-600"></i> ম্যাটেরিয়াল ({{ $rec->materials->count() }}):
                                        </span>
                                        @foreach($rec->materials as $mat)
                                            <a href="{{ route('student.materials.view', $mat->id) }}" target="_blank"
                                               class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[10px] font-semibold bg-amber-50 text-amber-800 hover:bg-amber-100 border border-amber-200 transition"
                                               title="{{ $mat->title }} (সরাসরি দেখুন)">
                                                <i class="{{ $mat->file_icon }} text-[9px]"></i>
                                                <span class="max-w-[100px] truncate">{{ $mat->title }}</span>
                                            </a>
                                        @endforeach
                                    </div>
                                @endif
                            </div>

                            <div class="flex items-center justify-between pt-3 border-t border-slate-200/80 gap-2">
                                <span class="text-[11px] text-slate-500 font-mono truncate">
                                    <i class="fa-regular fa-clock text-emerald-600 mr-1 text-[10px]"></i>
                                    {{ $rec->recording_duration ?: 'পূর্ণ ক্লাস' }}
                                </span>
                                <a href="{{ route('student.recordings.watch', $rec->id) }}"
                                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-sm transition group-hover:scale-105 shrink-0">
                                    <i class="fa-solid fa-play text-[10px]"></i>
                                    <span>ভিডিও দেখুন</span>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="p-6 rounded-2xl bg-slate-50 border border-slate-200/80 text-center">
                    <div class="w-11 h-11 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center mx-auto text-lg mb-2">
                        <i class="fa-solid fa-film"></i>
                    </div>
                    <p class="text-xs sm:text-sm font-bold text-slate-800">
                        এখনো কোনো ক্লাস রেকর্ডিং প্রকাশিত হয়নি
                    </p>
                    <p class="text-[11px] text-slate-500 mt-1 max-w-md mx-auto">
                        প্রতিটি লাইভ ক্লাস সম্পন্ন হওয়ার পর রেকর্ডিং এখানে যুক্ত করা হবে, যা আপনি যেকোনো সময় দেখতে পারবেন।
                    </p>
                </div>
            @endif
        </div>
    </section>

    <!-- OFFICIAL WHATSAPP BATCH GROUP CARD -->
    <div class="p-4 sm:p-5 rounded-2xl bg-gradient-to-r from-emerald-50 via-teal-50 to-green-50 border border-emerald-200 shadow-sm flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div class="flex items-start sm:items-center gap-3.5">
            <div class="w-11 h-11 sm:w-12 sm:h-12 rounded-2xl bg-green-500 text-white flex items-center justify-center text-2xl shadow-sm shrink-0">
                <i class="fa-brands fa-whatsapp"></i>
            </div>
            <div>
                <h3 class="font-extrabold text-sm sm:text-base text-slate-900">
                    {{ $batchDisplayName }}-এর অফিসিয়াল WhatsApp গ্রুপে যুক্ত থাকুন
                </h3>
                <p class="text-xs text-slate-600 mt-0.5 leading-relaxed">
                    সকল জরুরি নোটিশ, ক্লাসের লিংক, রেকর্ডিং এবং ট্রেইনারদের সাথে সরাসরি প্রশ্নোত্তর এই গ্রুপে পরিচালিত হয়।
                </p>
            </div>
        </div>
        <a href="https://chat.whatsapp.com/EeM7caaCmE79NR0BFdrwWh?s=sh&p=a&iam=2" target="_blank"
           class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-green-600 hover:bg-green-700 text-white font-bold text-xs sm:text-sm px-4 py-2.5 rounded-xl shadow-sm shrink-0 transition">
            <i class="fa-brands fa-whatsapp text-base"></i>
            <span>গ্রুপে যুক্ত হন</span>
        </a>
    </div>

    <!-- ==================== SECTION 4: ATTENDANCE SUMMARY & HISTORY ==================== -->
    <section id="attendance" class="scroll-mt-20 sm:scroll-mt-24">
        <div class="bg-white rounded-2xl sm:rounded-3xl border border-slate-200 shadow-sm p-4 sm:p-6 lg:p-7 space-y-5 sm:space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-slate-100">
                <div>
                    <h3 class="font-bold text-base sm:text-lg text-slate-900 flex items-center gap-2">
                        <i class="fa-solid fa-clipboard-check text-emerald-600"></i>
                        <span>আমার ক্লাসের হাজিরা ও উপস্থিতির হার</span>
                    </h3>
                    <p class="text-xs text-slate-500 mt-0.5">
                        লাইভ ক্লাসে যোগ দিলে স্বয়ংক্রিয়ভাবে আপনার হাজিরা গণনা করা হয়।
                    </p>
                </div>
                <div class="flex items-center gap-2 self-start sm:self-auto">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold {{ ($attendanceStats['percentage'] ?? 100) >= 80 ? 'bg-emerald-100 text-emerald-800 border border-emerald-200' : 'bg-amber-100 text-amber-800 border border-amber-200' }}">
                        <i class="fa-solid {{ ($attendanceStats['percentage'] ?? 100) >= 80 ? 'fa-circle-check text-emerald-600' : 'fa-circle-exclamation text-amber-600' }}"></i>
                        <span>উপস্থিতির হার: {{ $attendanceStats['percentage'] ?? 100 }}%</span>
                    </span>
                </div>
            </div>

            <!-- Attendance Stats Grid -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
                <div class="bg-slate-50 p-3.5 sm:p-4 rounded-2xl border border-slate-200/80">
                    <div class="text-[11px] font-semibold text-slate-500">মোট ক্লাস সম্পন্ন</div>
                    <div class="text-lg sm:text-xl font-black text-slate-900 mt-1">
                        {{ $attendanceStats['total_sessions'] ?? 0 }} <span class="text-xs font-normal text-slate-500">টি</span>
                    </div>
                </div>

                <div class="bg-emerald-50/60 p-3.5 sm:p-4 rounded-2xl border border-emerald-200/80">
                    <div class="text-[11px] font-semibold text-emerald-800">উপস্থিত ছিলেন</div>
                    <div class="text-lg sm:text-xl font-black text-emerald-700 mt-1">
                        {{ $attendanceStats['present_count'] ?? 0 }} <span class="text-xs font-normal text-emerald-600">টি</span>
                    </div>
                </div>

                <div class="bg-rose-50/60 p-3.5 sm:p-4 rounded-2xl border border-rose-200/80">
                    <div class="text-[11px] font-semibold text-rose-800">অনুপস্থিত</div>
                    <div class="text-lg sm:text-xl font-black text-rose-700 mt-1">
                        {{ $attendanceStats['absent_count'] ?? 0 }} <span class="text-xs font-normal text-rose-600">টি</span>
                    </div>
                </div>

                <div class="bg-purple-50/60 p-3.5 sm:p-4 rounded-2xl border border-purple-200/80">
                    <div class="text-[11px] font-semibold text-purple-800">উপস্থিতির শতকরা হার</div>
                    <div class="text-lg sm:text-xl font-black text-purple-700 mt-1">
                        {{ $attendanceStats['percentage'] ?? 100 }}%
                    </div>
                </div>
            </div>

            <!-- Progress Bar & Certificate Notice -->
            <div class="p-4 rounded-2xl bg-gradient-to-r from-emerald-50/60 to-teal-50/40 border border-emerald-100 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 text-xs">
                <div class="flex items-start sm:items-center gap-2.5">
                    <div class="w-8 h-8 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                        <i class="fa-solid fa-award"></i>
                    </div>
                    <div>
                        <strong class="text-slate-800 font-bold block">সনদপত্র (Certificate) প্রাপ্তির শর্ত:</strong>
                        <span class="text-slate-600">কোর্সের চূড়ান্ত সনদ অর্জনের জন্য ন্যূনতম ৮০% ক্লাসে সক্রিয় উপস্থিতি আবশ্যক।</span>
                    </div>
                </div>
                <div class="w-full sm:w-48 shrink-0">
                    <div class="flex items-center justify-between text-[11px] font-semibold text-slate-600 mb-1">
                        <span>বর্তমান প্রগ্রেস</span>
                        <span class="font-bold text-emerald-700">{{ $attendanceStats['percentage'] ?? 100 }}%</span>
                    </div>
                    <div class="w-full bg-slate-200 rounded-full h-2 overflow-hidden">
                        <div class="h-full bg-gradient-to-r from-emerald-500 to-teal-500 rounded-full transition-all duration-500"
                             style="width: {{ min(100, $attendanceStats['percentage'] ?? 100) }}%"></div>
                    </div>
                </div>
            </div>

            <!-- Detailed Session Attendance History -->
            @if(count($sessions) > 0)
                <!-- Mobile Session Cards (< sm) -->
                <div class="sm:hidden space-y-2.5">
                    @foreach($sessions as $sess)
                        @php
                            $myAttendance = $sess->attendances->first();
                            $isPresent = $myAttendance && $myAttendance->isPresent();
                        @endphp
                        <div class="p-3.5 rounded-2xl border border-slate-200 bg-slate-50/70 space-y-2">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-xs font-bold text-slate-800">
                                    {{ $sess->session_date->format('d M, Y') }}
                                    <span class="text-[10px] font-normal text-slate-400">({{ $sess->session_date->isoFormat('dddd') }})</span>
                                </span>
                                @if($isPresent)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-800 shrink-0">
                                        <i class="fa-solid fa-circle-check text-emerald-600 text-[10px]"></i>
                                        <span>উপস্থিত</span>
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-rose-50 text-rose-700 border border-rose-200 shrink-0">
                                        <i class="fa-solid fa-circle-xmark text-rose-500 text-[10px]"></i>
                                        <span>অনুপস্থিত</span>
                                    </span>
                                @endif
                            </div>
                            <div class="text-xs font-bold text-slate-900">{{ $sess->title }}</div>
                            @if($isPresent)
                                <div class="text-[11px] text-slate-500 font-mono">
                                    যোগদান: {{ $myAttendance->attended_at ? $myAttendance->attended_at->format('h:i A') : 'ক্লাস টাইম' }}
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>

                <!-- Desktop Attendance Table (>= sm) -->
                <div class="hidden sm:block overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs sm:text-sm">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200 text-slate-600 font-bold uppercase tracking-wider text-[11px]">
                                <th class="py-2.5 px-3 sm:px-4">তারিখ</th>
                                <th class="py-2.5 px-3 sm:px-4">ক্লাসের বিষয়</th>
                                <th class="py-2.5 px-3 sm:px-4 text-center">উপস্থিতি স্ট্যাটাস</th>
                                <th class="py-2.5 px-3 sm:px-4 text-right">যোগদানের সময়</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($sessions as $sess)
                                @php
                                    $myAttendance = $sess->attendances->first();
                                    $isPresent = $myAttendance && $myAttendance->isPresent();
                                @endphp
                                <tr class="hover:bg-slate-50/70 transition">
                                    <td class="py-3 px-3 sm:px-4 whitespace-nowrap">
                                        <div class="font-bold text-slate-800">{{ $sess->session_date->format('d M, Y') }}</div>
                                        <div class="text-[10px] text-slate-400">{{ $sess->session_date->isoFormat('dddd') }}</div>
                                    </td>
                                    <td class="py-3 px-3 sm:px-4">
                                        <div class="font-semibold text-slate-900">{{ $sess->title }}</div>
                                    </td>
                                    <td class="py-3 px-3 sm:px-4 text-center whitespace-nowrap">
                                        @if($isPresent)
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">
                                                <i class="fa-solid fa-circle-check text-emerald-600"></i>
                                                <span>উপস্থিত</span>
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-rose-50 text-rose-700">
                                                <i class="fa-solid fa-circle-xmark text-rose-500"></i>
                                                <span>অনুপস্থিত</span>
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-3 px-3 sm:px-4 text-right whitespace-nowrap text-slate-500 font-mono text-xs">
                                        @if($isPresent)
                                            {{ $myAttendance->attended_at ? $myAttendance->attended_at->format('h:i A') : 'ক্লাস টাইম' }}
                                        @else
                                            —
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="p-6 rounded-2xl bg-slate-50 border border-slate-200/80 text-center">
                    <div class="w-12 h-12 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center mx-auto text-xl mb-2">
                        <i class="fa-solid fa-calendar-check"></i>
                    </div>
                    <p class="text-xs sm:text-sm font-semibold text-slate-700">
                        এখনো কোনো ক্লাস সেশন সম্পন্ন হয়নি
                    </p>
                    <p class="text-[11px] text-slate-500 mt-1 max-w-md mx-auto">
                        ক্লাস শুরু হলে নির্ধারিত সময়ে ড্যাশবোর্ডের লাইভ বাটনে ক্লিক করে ক্লাসে ঢুকলে আপনার হাজিরা স্বয়ংক্রিয়ভাবে এখানে যুক্ত হবে।
                    </p>
                </div>
            @endif
        </div>
    </section>

    <!-- ==================== SECTION: COURSE COMPLETION CERTIFICATE ==================== -->
    <section id="certificate" class="scroll-mt-20 sm:scroll-mt-24">
        <div class="bg-white rounded-2xl sm:rounded-3xl border border-slate-200 shadow-sm p-4 sm:p-6 lg:p-7 space-y-5">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-4 border-b border-slate-100">
                <div>
                    <h3 class="font-bold text-base sm:text-lg text-slate-900 flex items-center gap-2">
                        <i class="fa-solid fa-award text-amber-500"></i>
                        <span>অফিসিয়াল কোর্স সমাপনী সনদপত্র (Certificate)</span>
                    </h3>
                    <p class="text-xs text-slate-500 mt-0.5">
                        আমার বাংলা একাডেমি কর্তৃক অনুমোদিত ও ভেরিফায়েবল সনদ
                    </p>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-xs font-bold px-3 py-1 rounded-full {{ $certificate && $certificate->isIssued() ? 'bg-emerald-100 text-emerald-800 border border-emerald-200' : 'bg-amber-100 text-amber-800 border border-amber-200' }} self-start sm:self-auto shrink-0">
                        <i class="fa-solid {{ $certificate && $certificate->isIssued() ? 'fa-circle-check text-emerald-600' : 'fa-hourglass-half text-amber-600' }} mr-1"></i>
                        <span>{{ $certificate && $certificate->isIssued() ? 'সনদপত্র প্রস্তুত ও অর্জিত' : 'কোর্স সমাপনী সাপেক্ষে' }}</span>
                    </span>
                </div>
            </div>

            @if($certificate && $certificate->isIssued())
                <!-- Certificate Issued Banner & Showcase Card -->
                <div class="rounded-2xl sm:rounded-3xl bg-gradient-to-br from-slate-950 via-slate-900 to-emerald-950 text-white p-5 sm:p-7 border border-emerald-500/30 shadow-xl relative overflow-hidden">
                    <div class="absolute -right-16 -top-16 w-56 h-56 bg-emerald-500/10 rounded-full blur-3xl pointer-events-none"></div>

                    <div class="relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
                        <div class="lg:col-span-8 space-y-4">
                            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-amber-400/20 text-amber-300 border border-amber-400/30 text-xs font-black">
                                <i class="fa-solid fa-medal text-amber-400"></i>
                                <span>অভিনন্দন! আপনার সনদপত্র ইস্যু করা হয়েছে</span>
                            </div>

                            <div>
                                <h4 class="text-xl sm:text-2xl font-black text-white">
                                    {{ $certificate->student_name }}
                                </h4>
                                <p class="text-xs sm:text-sm text-slate-300 mt-1 leading-relaxed">
                                    আপনি সাফল্যের সাথে <strong class="text-emerald-400 font-bold">"{{ $certificate->course?->bangla_title ?? $certificate->course_title }}"</strong> ({{ $certificate->batch?->name ?? $certificate->batch_name ?? '১ম ব্যাচ' }}@if($certificate->batch?->display_code) &bull; {{ $certificate->batch->display_code }}@endif) কোর্সটি সম্পন্ন করেছেন। আপনার অফিসিয়াল ডিজিটাল ভেরিফায়েবল সার্টিফিকেট প্রস্তুত।
                                </p>
                            </div>

                            <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5 pt-1 text-xs">
                                <div class="p-2.5 rounded-xl bg-slate-900/80 border border-slate-800">
                                    <div class="text-[10px] text-slate-400 font-bold">সনদ আইডি</div>
                                    <div class="font-mono font-bold text-amber-400 truncate mt-0.5">{{ $certificate->certificate_number }}</div>
                                </div>
                                <div class="p-2.5 rounded-xl bg-slate-900/80 border border-slate-800">
                                    <div class="text-[10px] text-slate-400 font-bold">মূল্যায়ন / গ্রেড</div>
                                    <div class="font-bold text-emerald-300 truncate mt-0.5">{{ $certificate->grade_text ?? 'কৃতিত্বের সাথে উত্তীর্ণ' }}</div>
                                </div>
                                <div class="p-2.5 rounded-xl bg-slate-900/80 border border-slate-800 col-span-2 sm:col-span-1">
                                    <div class="text-[10px] text-slate-400 font-bold">ইস্যুর তারিখ</div>
                                    <div class="font-bold text-slate-200 truncate mt-0.5">{{ $certificate->formatted_issue_date_bn }}</div>
                                </div>
                            </div>

                            <div class="flex flex-wrap items-center gap-2.5 pt-2">
                                <a href="{{ route('certificates.show', $certificate->certificate_number) }}" target="_blank"
                                   class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 text-white font-extrabold text-xs sm:text-sm shadow-lg shadow-emerald-600/30 transition">
                                    <i class="fa-solid fa-award"></i>
                                    <span>সনদপত্র দেখুন ও প্রিন্ট করুন</span>
                                </a>
                                <button type="button" onclick="openPhotocardModal('studentPhotocardModal')"
                                   class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-amber-400 hover:bg-amber-500 text-slate-950 font-extrabold text-xs sm:text-sm shadow-lg shadow-amber-500/20 transition cursor-pointer">
                                    <i class="fa-solid fa-camera-retro"></i>
                                    <span>ফটোকার্ড ডাউনলোড</span>
                                </button>
                                <a href="{{ route('certificates.verify', $certificate->certificate_number) }}" target="_blank"
                                   class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 border border-slate-700 font-bold text-xs transition">
                                    <i class="fa-solid fa-shield-check text-emerald-400"></i>
                                    <span>ভেরিফিকেশন পেজ</span>
                                </a>
                            </div>
                        </div>

                        <x-photocard-generator
                            modalId="studentPhotocardModal"
                            :studentName="$certificate->student_name"
                            :courseTitle="$certificate->course?->bangla_title ?? $certificate->course_title"
                            :batchName="$certificate->batch?->name ?? $certificate->batch_name ?? '১ম ব্যাচ'"
                            :certificateNumber="$certificate->certificate_number"
                        />

                        <!-- Right QR & Visual Mockup -->
                        <div class="lg:col-span-4 flex flex-col items-center justify-center p-4 rounded-2xl bg-slate-900/90 border border-slate-800 text-center">
                            <div class="bg-white p-2 rounded-xl shadow-md mb-2">
                                <img src="{{ $certificate->qr_code_url }}" alt="QR Code" class="w-24 h-24 sm:w-28 sm:h-28 object-contain">
                            </div>
                            <span class="text-[10px] font-mono text-slate-400 block tracking-wider">
                                {{ $certificate->certificate_number }}
                            </span>
                            <span class="text-[10px] text-emerald-400 font-bold flex items-center gap-1 mt-1">
                                <i class="fa-solid fa-circle-check text-[10px]"></i> স্ক্যান করে সত্যতা যাচাইযোগ্য
                            </span>
                        </div>
                    </div>
                </div>

            @else
                <!-- Certificate Progress & Qualification Notice -->
                <div class="rounded-2xl border border-slate-200 bg-slate-50/70 p-5 sm:p-6 space-y-4">
                    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                        <div class="flex items-start gap-3.5">
                            <div class="w-12 h-12 rounded-2xl bg-amber-100 text-amber-700 flex items-center justify-center text-xl shrink-0">
                                <i class="fa-solid fa-award"></i>
                            </div>
                            <div class="space-y-1">
                                <h4 class="font-extrabold text-slate-900 text-sm sm:text-base">
                                    অফিসিয়াল কোর্স সার্টিফিকেট প্রাপ্তির শর্তাবলি
                                </h4>
                                <p class="text-xs text-slate-600 leading-relaxed">
                                    কোর্সের ১২টি লেকচার সমাপ্তির পর ন্যূনতম ৮০% উপস্থিতি ও চূড়ান্ত ব্যবহারিক মূল্যায়নের ভিত্তিতে প্রতিটি শিক্ষার্থীর জন্য ভেরিফায়েবল ডিজিটাল সার্টিফিকেট প্রদান করা হবে।
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- 3 Criteria Badges -->
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-2">
                        <div class="p-3.5 rounded-xl bg-white border border-slate-200">
                            <div class="flex items-center justify-between text-xs font-bold text-slate-700 mb-1">
                                <span>১. উপস্থিতি (৮০% আবশ্যক)</span>
                                <span class="{{ ($attendanceStats['percentage'] ?? 100) >= 80 ? 'text-emerald-600' : 'text-amber-600' }}">
                                    {{ $attendanceStats['percentage'] ?? 100 }}%
                                </span>
                            </div>
                            <div class="w-full bg-slate-100 rounded-full h-1.5 overflow-hidden">
                                <div class="h-full {{ ($attendanceStats['percentage'] ?? 100) >= 80 ? 'bg-emerald-500' : 'bg-amber-500' }}"
                                     style="width: {{ min(100, $attendanceStats['percentage'] ?? 100) }}%"></div>
                            </div>
                            <span class="text-[10px] text-slate-500 block mt-1.5">
                                {{ ($attendanceStats['percentage'] ?? 100) >= 80 ? '✓ উপস্থিতির শর্ত পূরণ হয়েছে' : 'উপস্থিতি বৃদ্ধি প্রয়োজন' }}
                            </span>
                        </div>

                        <div class="p-3.5 rounded-xl bg-white border border-slate-200">
                            <div class="text-xs font-bold text-slate-700 mb-1">২. কোর্স কারিকুলাম</div>
                            <div class="text-xs font-bold text-slate-900">১২টি প্র্যাকটিক্যাল মডিউল</div>
                            <span class="text-[10px] text-slate-500 block mt-1.5">সাংবাদিকতা, আইন ও উপস্থাপনা</span>
                        </div>

                        <div class="p-3.5 rounded-xl bg-white border border-slate-200">
                            <div class="text-xs font-bold text-slate-700 mb-1">৩. সনদ অনুমোদন</div>
                            <div class="text-xs font-bold text-emerald-700">আমার বাংলা একাডেমি</div>
                            <span class="text-[10px] text-slate-500 block mt-1.5">ব্যবস্থাপনায়: সাংবাদিক নাজীর আহম্মেদ খান</span>
                        </div>
                    </div>

                    <div class="p-3 rounded-xl bg-amber-50/80 border border-amber-200/80 text-xs text-amber-900 flex items-center gap-2">
                        <i class="fa-solid fa-circle-info text-amber-600 shrink-0"></i>
                        <span>কোর্স সম্পন্ন ও পরীক্ষা গ্রহণের পর এডমিন প্যানেল থেকে শিক্ষার্থীদের নামে স্বতন্ত্র QR কোড সম্বলিত ভেরিফায়েবল সনদপত্র ইস্যু করা হবে।</span>
                    </div>
                </div>
            @endif

        </div>
    </section>

    <!-- ==================== SECTION 5: COURSE CURRICULUM & MODULES ==================== -->
    <section id="curriculum" class="scroll-mt-20 sm:scroll-mt-24">
        <div class="bg-white rounded-2xl sm:rounded-3xl border border-slate-200 shadow-sm p-4 sm:p-6 lg:p-7 space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-4 border-b border-slate-100">
                <div>
                    <h3 class="font-bold text-base sm:text-lg text-slate-900 flex items-center gap-2">
                        <i class="fa-solid fa-list-check text-emerald-600"></i>
                        <span>কোর্স কারিকুলাম ও মডিউলসমূহ (১২টি লেকচার)</span>
                    </h3>
                    <p class="text-xs text-slate-500 mt-0.5">
                        সাংবাদিকতা, আইন ও উপস্থাপনা কোর্সের সম্পূর্ণ সিলেবাস ও পাঠ্যসূচি
                    </p>
                </div>
                <span class="text-xs font-semibold px-3 py-1 rounded-full bg-slate-100 text-slate-700 self-start sm:self-auto shrink-0">
                    মোট ১২টি লাইভ ক্লাস
                </span>
            </div>

            <!-- Modules List -->
            @php
                $defaultModules = [
                    ['order' => 1, 'title' => 'সাংবাদিকতার পরিচিতি ও মৌলিক ধারণা', 'duration' => '১ম ক্লাস • ২ ঘণ্টা', 'desc' => 'সংবাদের সংজ্ঞা, উপাদান, সংবাদের মূল্যবোধ (News Values), সাংবাদিকতার মৌলিক নীতিমালা ও সামাজিক দায়বদ্ধতা।'],
                    ['order' => 2, 'title' => 'সংবাদ তৈরি, কাঠামো ও রিভার্স পিরামিড পদ্ধতি', 'duration' => '২য় ক্লাস • ২ ঘণ্টা', 'desc' => '5W1H ফর্মুলা, কার্যকর ইন্ট্রো ও লিড লেখার কৌশল, ইনভার্টেড পিরামিড কাঠামো, সংবাদ সোর্স যাচাই ও এডিটিং।'],
                    ['order' => 3, 'title' => 'অনুসন্ধানী সাংবাদিকতা (Investigative Journalism)', 'duration' => '৩য় ক্লাস • ২ ঘণ্টা', 'desc' => 'অনুসন্ধানী রিপোর্টের বিষয় নির্বাচন, গোপন তথ্য সংগ্রহ, ডকুমেন্ট বিশ্লেষণ, ইন্টারভিউ কৌশল ও ব্যক্তিগত ঝুঁকি মোকাবেলা।'],
                    ['order' => 4, 'title' => 'তথ্য অধিকার আইন (RTI) ও সাংবাদিকদের অধিকার', 'duration' => '৪র্থ ক্লাস • ২ ঘণ্টা', 'desc' => 'তথ্য অধিকার আইন ২০০৯ ব্যবহার করে সরকারি/বেসরকারি দফতর থেকে তথ্য প্রাপ্তির আবেদন ফরম ও আইনি অধিকার।'],
                    ['order' => 5, 'title' => 'ডিজিটাল নিরাপত্তা ও সাইবার আইন', 'duration' => '৫ম ক্লাস • ২ ঘণ্টা', 'desc' => 'সাইবার সিকিউরিটি আইন, মানহানি মামলা, ডিজিটাল কন্টেন্টের আইনি সীমানা ও সামাজিক যোগাযোগ মাধ্যমে সাংবাদিকতা নীতি।'],
                    ['order' => 6, 'title' => 'সাক্ষাৎকার গ্রহণ কৌশল ও সোর্স রক্ষা', 'duration' => '৬ষ্ঠ ক্লাস • ২ ঘণ্টা', 'desc' => 'কঠিন প্রশ্ন করার কায়দা, অন-দ্য-রেকর্ড বনাম অফ-দ্য-রেকর্ড নিয়ম, সোর্সের নিরাপত্তা নিশ্চিতকরণ ও বিশ্বাসযোগ্যতা রক্ষা।'],
                    ['order' => 7, 'title' => 'টিভি ও ডিজিটাল নিউজে ক্যামেরার সামনে উপস্থাপনা', 'duration' => '৭ম ক্লাস • ২ ঘণ্টা', 'desc' => 'ক্যামেরা ফেস করার আত্মবিশ্বাস, বডি ল্যাঙ্গুয়েজ, চোখের দৃষ্টি (Eye Contact), টেলিপ্রম্পটার ব্যবহারের কৌশল।'],
                    ['order' => 8, 'title' => 'বাচনভঙ্গি, ভয়েস মড্যুলেশন ও উচ্চারণ শুদ্ধতা', 'duration' => '৮ম ক্লাস • ২ ঘণ্টা', 'desc' => 'প্রমিত বাংলা উচ্চারণ, কণ্ঠস্বরের ওঠানামা (Voice Modulation), পিচ কন্ট্রোল, নিঃশ্বাস নিয়ন্ত্রণ ও জড়তা কাটানোর অনুশীলন।'],
                    ['order' => 9, 'title' => 'নিউজ বুলেটিন ও লাইভ রিপোর্টিং কৌশল', 'duration' => '৯ম ক্লাস • ২ ঘণ্টা', 'desc' => 'অন-স্পট লাইভ রিপোর্টিং, ব্রেকিং নিউজ হ্যান্ডলিং, স্টুডিও উপস্থাপক ও ফিল্ড রিপোর্টারের কার্যকর সমন্বয়।'],
                    ['order' => 10, 'title' => 'মোবাইল জার্নালিজম (MoJo) ও ভিডিও এডিটিং', 'duration' => '১০ম ক্লাস • ২ ঘণ্টা', 'desc' => 'স্মার্টফোনে পেশাদার ভিডিও ধারণ, ক্যাপকাট/মোবাইল অ্যাপে ভিডিও এডিটিং, সাবটাইটেল ও ফেসবুক/ইউটিউবে প্রকাশ।'],
                    ['order' => 11, 'title' => 'ফ্যাক্ট চেকিং ও ভুয়া তথ্য (Fake News) যাচাই', 'duration' => '১১তম ক্লাস • ২ ঘণ্টা', 'desc' => 'গুগল রিভার্স ইমেজ সার্চ, ভিডিও ভেরিফিকেশন টুলস, ডিপফেক ও সোশ্যাল মিডিয়া প্রপাগান্ডা শনাক্তকরণ।'],
                    ['order' => 12, 'title' => 'কোর্স সমাপনী, প্র্যাকটিক্যাল অ্যাসাইনমেন্ট ও সার্টিফিকেশন', 'duration' => '১২তম ক্লাস • ২ ঘণ্টা', 'desc' => 'চূড়ান্ত ব্যবহারিক উপস্থাপনা পরীক্ষা, অ্যাসাইনমেন্ট মূল্যায়ন, ক্যারিয়ার গাইডলাইন ও সার্টিফিকেট সংক্রান্ত নির্দেশনা।'],
                ];
            @endphp

            <div class="space-y-2.5 sm:space-y-3">
                @foreach($defaultModules as $mod)
                    <div class="border border-slate-200 rounded-2xl overflow-hidden transition"
                         :class="openModule === {{ $mod['order'] }} ? 'border-emerald-500 bg-emerald-50/20 shadow-sm' : 'bg-white hover:border-slate-300'">
                        <button type="button"
                                @click="openModule = (openModule === {{ $mod['order'] }} ? null : {{ $mod['order'] }})"
                                class="w-full p-3.5 sm:p-4 text-left flex items-center justify-between gap-3 cursor-pointer">
                            <div class="flex items-center gap-3 min-w-0">
                                <span class="w-8 h-8 rounded-xl flex items-center justify-center font-bold text-xs shrink-0"
                                      :class="openModule === {{ $mod['order'] }} ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-700'">
                                    {{ $mod['order'] }}
                                </span>
                                <div class="min-w-0">
                                    <h4 class="font-bold text-xs sm:text-sm text-slate-900 leading-snug">{{ $mod['title'] }}</h4>
                                    <span class="text-[11px] text-slate-500 block mt-0.5">{{ $mod['duration'] }}</span>
                                </div>
                            </div>
                            <i class="fa-solid fa-chevron-down text-xs text-slate-400 transition-transform duration-200 shrink-0"
                               :class="openModule === {{ $mod['order'] }} ? 'rotate-180 text-emerald-600' : ''"></i>
                        </button>
                        <div x-show="openModule === {{ $mod['order'] }}"
                             x-transition.opacity.duration.150ms
                             class="px-3.5 sm:px-4 pb-4 pt-2 text-xs text-slate-600 border-t border-slate-100">
                            <p class="leading-relaxed">{{ $mod['desc'] }}</p>
                            <div class="mt-3 flex items-center gap-2 flex-wrap">
                                <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-lg border border-emerald-200">
                                    <i class="fa-solid fa-video text-[10px]"></i> লাইভ ক্লাস অন্তর্ভুক্ত
                                </span>
                                <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-slate-600 bg-slate-100 px-2.5 py-1 rounded-lg">
                                    <i class="fa-solid fa-file-lines text-[10px]"></i> লেকচার নোট দেওয়া হবে
                                </span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- ==================== SECTION 6: STUDENT SUPPORT & GUIDELINES ==================== -->
    <section id="support" class="scroll-mt-20 sm:scroll-mt-24">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <!-- Guidelines -->
            <div class="bg-white p-5 sm:p-6 rounded-2xl sm:rounded-3xl border border-slate-200 shadow-sm space-y-3">
                <h4 class="font-bold text-sm sm:text-base text-slate-900 flex items-center gap-2">
                    <i class="fa-solid fa-circle-info text-emerald-600"></i>
                    <span>অনলাইন ক্লাসের গুরুত্বপূর্ণ নির্দেশনাবলী</span>
                </h4>
                <ul class="text-xs sm:text-sm text-slate-600 space-y-2 list-disc list-inside leading-relaxed">
                    <li>ক্লাস শুরুর ৫ মিনিট আগেই জুম/মিট লিংকে জয়েন করুন।</li>
                    <li>ক্লাস চলাকালীন অডিও মিউট রাখুন; প্রশ্ন করার সময় Hand Raise করুন।</li>
                    <li>উচ্চারণ ও উপস্থাপনা অনুশীলনের সময় ক্যামেরা অন রাখা বাধ্যতামূলক।</li>
                    <li>সনদপত্র (Certificate) প্রাপ্তির জন্য কমপক্ষে ৮০% উপস্থিতি ও সমাপনী অ্যাসাইনমেন্ট জমা দেওয়া আবশ্যক।</li>
                </ul>
            </div>

            <!-- Helpline -->
            <div class="bg-white p-5 sm:p-6 rounded-2xl sm:rounded-3xl border border-slate-200 shadow-sm space-y-3">
                <h4 class="font-bold text-sm sm:text-base text-slate-900 flex items-center gap-2">
                    <i class="fa-solid fa-headset text-emerald-600"></i>
                    <span>যেকোনো প্রয়োজনে শিক্ষার্থী সাপোর্ট</span>
                </h4>
                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                    লগইন সংক্রান্ত কোনো অসুবিধা হলে বা ক্লাসের লিংক না পেলে যেকোনো সময় সরাসরি আমাদের হেল্পলাইনে কল বা হোয়াটসঅ্যাপ করতে পারেন:
                </p>
                <div class="pt-1 flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5">
                    <a href="https://wa.me/8801332549549" target="_blank"
                       class="inline-flex items-center justify-center gap-2 bg-green-600 hover:bg-green-700 text-white font-bold text-xs sm:text-sm px-4 py-2.5 rounded-xl shadow-sm transition">
                        <i class="fa-brands fa-whatsapp text-base"></i>
                        <span>হোয়াটসঅ্যাপ: ০১৩৩২-৫৪৯৫৪৯</span>
                    </a>
                    <a href="tel:01332549549"
                       class="inline-flex items-center justify-center gap-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs sm:text-sm px-4 py-2.5 rounded-xl border border-slate-200 transition">
                        <i class="fa-solid fa-phone text-xs"></i>
                        <span>কল করুন</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

</div>
@endsection
