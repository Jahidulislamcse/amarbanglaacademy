@extends('layouts.admin')

@section('title', 'ভর্তি হওয়া শিক্ষার্থী তালিকা - আমার বাংলা একাডেমি এডমিন')

@section('content')
<div class="space-y-6">

    <!-- Page Header & Action Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 flex items-center gap-2.5">
                <i class="fa-solid fa-graduation-cap text-emerald-600"></i>
                <span>কোর্সে ভর্তি হওয়া শিক্ষার্থী তালিকা</span>
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">
                “সাংবাদিকতা, আইন ও উপস্থাপনা” কোর্সে সফল পেমেন্ট সম্পন্নকারী শিক্ষার্থীদের তালিকা ও যোগাযোগের তথ্য
            </p>
        </div>

        <div class="flex items-center gap-2 flex-wrap sm:flex-nowrap">
            <!-- Manual Student Enrollment Trigger Button -->
            <button type="button" onclick="openCreateStudentModal()"
                    class="inline-flex items-center gap-2 bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white font-bold text-xs sm:text-sm px-4 py-2.5 rounded-xl shadow-md shadow-emerald-600/20 transition cursor-pointer">
                <i class="fa-solid fa-user-plus text-sm"></i>
                <span>+ ম্যানুয়াল ভর্তি</span>
            </button>
            <!-- Clean Duplicates Button -->
            <form method="POST" action="{{ route('admin.students.clean-duplicates') }}"
                  onsubmit="return confirm('অতিরিক্ত ডুপ্লিকেট পেন্ডিং রেজিস্ট্রেশন মুছে পরিষ্কার করতে চান?')">
                @csrf
                <button type="submit"
                        class="inline-flex items-center gap-1.5 bg-amber-500 hover:bg-amber-600 text-white font-semibold text-xs sm:text-sm px-3.5 py-2.5 rounded-xl shadow-sm transition"
                        title="অতিরিক্ত ডুপ্লিকেট পেন্ডিং ডেটা পরিষ্কার করুন">
                    <i class="fa-solid fa-broom"></i>
                    <span>ডুপ্লিকেট ক্লিন</span>
                </button>
            </form>

            <!-- Batch WhatsApp Group Builder Button -->
            <button type="button" onclick="openWhatsappGroupModal()"
                    class="inline-flex items-center gap-2 bg-green-600 hover:bg-green-700 text-white font-bold text-xs sm:text-sm px-3.5 py-2.5 rounded-xl shadow-sm transition cursor-pointer">
                <i class="fa-brands fa-whatsapp text-base"></i>
                <span>WhatsApp গ্রুপ</span>
            </button>

            <!-- CSV Export Button -->
            <a href="{{ route('admin.students.export', request()->query()) }}"
               class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-xs sm:text-sm px-4 py-2.5 rounded-xl shadow-sm transition">
                <i class="fa-solid fa-file-csv text-base"></i>
                <span>CSV ডাউনলোড</span>
            </a>
            <!-- Refresh Page -->
            <a href="{{ route('admin.students') }}"
               title="রিফ্রেশ"
               class="inline-flex items-center justify-center w-10 h-10 bg-white hover:bg-slate-50 text-slate-600 border border-slate-200 rounded-xl shadow-sm transition">
                <i class="fa-solid fa-rotate-right"></i>
            </a>
        </div>
    </div>

    <!-- KPI Metric Cards (Purchased Students Only) -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
        <!-- Total Enrolled Students -->
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm flex items-center gap-3">
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl shrink-0">
                <i class="fa-solid fa-user-graduate"></i>
            </div>
            <div>
                <div class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">মোট ভর্তি শিক্ষার্থী</div>
                <div class="text-xl sm:text-2xl font-bold text-slate-900 mt-0.5">{{ number_format($stats['total_students']) }} <span class="text-xs font-normal text-slate-500">জন</span></div>
            </div>
        </div>

        <!-- Total Revenue -->
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm flex items-center gap-3">
            <div class="w-12 h-12 rounded-xl bg-emerald-100 text-emerald-800 flex items-center justify-center text-xl shrink-0 font-bold">
                ৳
            </div>
            <div>
                <div class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">মোট সংগৃহীত ফি</div>
                <div class="text-xl sm:text-2xl font-bold text-emerald-700 mt-0.5">৳{{ number_format($stats['total_revenue']) }}</div>
            </div>
        </div>

        <!-- EPS Online Gateway -->
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm flex items-center gap-3">
            <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl shrink-0">
                <i class="fa-solid fa-bolt"></i>
            </div>
            <div>
                <div class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">EPS অনলাইন পেমেন্ট</div>
                <div class="text-xl sm:text-2xl font-bold text-blue-700 mt-0.5">{{ number_format($stats['eps_count']) }} <span class="text-xs font-normal text-slate-500">জন</span></div>
            </div>
        </div>

        <!-- Mobile Banking & Others -->
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm flex items-center gap-3">
            <div class="w-12 h-12 rounded-xl bg-pink-50 text-pink-600 flex items-center justify-center text-xl shrink-0">
                <i class="fa-solid fa-mobile-screen"></i>
            </div>
            <div>
                <div class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">বিকাশ/নগদ/অন্যান্য</div>
                <div class="text-xl sm:text-2xl font-bold text-slate-800 mt-0.5">{{ number_format($stats['mobile_count']) }} <span class="text-xs font-normal text-slate-500">জন</span></div>
            </div>
        </div>
    </div>

        <!-- PENDING PAYMENTS ALERT - Students who paid but status not confirmed -->
    @if($pendingPayments->isNotEmpty())
    <div class="bg-amber-50 border border-amber-300 rounded-2xl p-5 shadow-sm">
        <div class="flex items-center gap-3 mb-4">
            <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center text-lg shrink-0">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </div>
            <div>
                <h2 class="text-base font-bold text-amber-900">
                    &#9888; {{ $pendingPayments->count() }}টি পেমেন্ট অনুমোদনের অপেক্ষায়
                </h2>
                <p class="text-xs text-amber-700 mt-0.5">
                    এই শিক্ষার্থীরা পেমেন্ট শুরু করেছেন কিন্তু স্ট্যাটাস <strong>pending</strong> রয়েছে।
                    পেমেন্ট যাচাই করে নিশ্চিত করুন অথবা বাতিল করুন।
                </p>
            </div>
        </div>
        <div class="space-y-3">
            @foreach($pendingPayments as $pp)
            <div class="bg-white rounded-xl border border-amber-200 p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="flex items-start gap-3">
                    <div class="w-9 h-9 rounded-full bg-amber-100 text-amber-700 flex items-center justify-center text-sm font-bold shrink-0">
                        {{ strtoupper(substr($pp->student_name, 0, 1)) }}
                    </div>
                    <div class="min-w-0">
                        <p class="font-bold text-slate-900 text-sm">{{ $pp->student_name }}</p>
                        <p class="text-xs text-slate-500">{{ $pp->student_email }} &bull; {{ $pp->student_phone }}</p>
                        <div class="flex flex-wrap gap-2 mt-1">
                            @if($pp->batch)
                                <span class="text-[11px] bg-amber-100 text-amber-800 rounded px-1.5 py-0.5 font-bold">{{ $pp->batch->name }}</span>
                            @endif
                            <span class="text-[11px] bg-slate-100 text-slate-600 rounded px-1.5 py-0.5 font-mono">TrxID: {{ $pp->transaction_id }}</span>
                            <span class="text-[11px] bg-blue-50 text-blue-700 rounded px-1.5 py-0.5 font-semibold uppercase">{{ $pp->payment_method }}</span>
                            <span class="text-[11px] bg-emerald-50 text-emerald-700 rounded px-1.5 py-0.5 font-bold">৳{{ number_format($pp->amount) }}</span>
                            <span class="text-[11px] text-slate-400">{{ $pp->created_at ? $pp->created_at->format('d M Y, h:i A') : '' }}</span>
                        </div>
                    </div>
                </div>
                <div class="flex items-center gap-2 shrink-0 flex-wrap sm:flex-nowrap">
                    @if(strtolower($pp->payment_method) === 'eps')
                    <!-- Live EPS Verification Check -->
                    <form method="POST" action="{{ route('admin.payments.verify-eps', $pp->id) }}">
                        @csrf
                        <button type="submit"
                                title="EPS সার্ভার থেকে সরাসরি ভেরিফাই করুন টাকা জমা হয়েছে কিনা"
                                class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold shadow-sm transition">
                            <i class="fa-solid fa-arrows-rotate"></i>
                            <span>EPS চেক</span>
                        </button>
                    </form>
                    @endif

                    <!-- Manual Approve -->
                    <form method="POST" action="{{ route('admin.payments.update-status', $pp->id) }}"
                          onsubmit="return confirm('সতর্কতা: আপনি কি নিশ্চিত যে শিক্ষার্থী ম্যানুয়ালি বা EPS-এ টাকা পাঠিয়েছেন? ব্যাংক/বিকাশে টাকা জমা না হলে এটি নিশ্চিত করবেন না।')">
                        @csrf @method('PATCH')
                        <input type="hidden" name="status" value="completed">
                        <input type="hidden" name="notes" value="Admin manually approved pending payment.">
                        <button type="submit" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-sm transition">
                            <i class="fa-solid fa-circle-check"></i> পেমেন্ট নিশ্চিত করুন
                        </button>
                    </form>

                    <!-- Reject / Cancel -->
                    <form method="POST" action="{{ route('admin.payments.update-status', $pp->id) }}"
                          onsubmit="return confirm('পেমেন্ট বাতিল করবেন?')">
                        @csrf @method('PATCH')
                        <input type="hidden" name="status" value="failed">
                        <input type="hidden" name="notes" value="Admin rejected pending payment.">
                        <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl bg-red-100 hover:bg-red-200 text-red-700 text-xs font-bold transition">
                            <i class="fa-solid fa-xmark"></i> বাতিল
                        </button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Live Class Active Status & Control Banner -->
    @if($primaryCourse && $primaryCourse->live_meeting_url)
        <div class="bg-gradient-to-r from-slate-900 via-emerald-950 to-slate-900 rounded-2xl border border-emerald-500/40 p-5 shadow-lg text-white">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div class="flex items-start gap-3.5">
                    <div class="w-12 h-12 rounded-2xl bg-emerald-500/20 text-emerald-400 flex items-center justify-center text-xl shrink-0 border border-emerald-500/30">
                        @if(str_contains(strtolower($primaryCourse->live_meeting_url), 'zoom'))
                            <i class="fa-solid fa-video text-blue-400"></i>
                        @elseif(str_contains(strtolower($primaryCourse->live_meeting_url), 'meet.google'))
                            <i class="fa-solid fa-chalkboard-user text-emerald-400"></i>
                        @else
                            <i class="fa-solid fa-video"></i>
                        @endif
                    </div>
                    <div>
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="text-xs font-bold text-emerald-300 uppercase tracking-wide">সক্রিয় লাইভ মিটিং:</span>
                            @if($primaryCourse->is_live_now)
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-red-600 text-white animate-pulse">
                                    <span class="w-2 h-2 rounded-full bg-white"></span>
                                    লাইভ ক্লাস চলছে (LIVE NOW)
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-medium bg-slate-800 text-slate-300 border border-slate-700">
                                    <i class="fa-solid fa-clock text-[9px]"></i>
                                    শিডিউল করা (অফলাইন)
                                </span>
                            @endif
                        </div>
                        <h3 class="text-base sm:text-lg font-bold text-white mt-0.5">
                            {{ $primaryCourse->live_class_topic ?: 'সাংবাদিকতা, আইন ও উপস্থাপনা — অনলাইন লাইভ সেশন' }}
                        </h3>
                        <div class="flex items-center gap-3 text-xs text-slate-300 mt-1 flex-wrap font-mono">
                            <span class="text-emerald-300 truncate max-w-xs sm:max-w-md"><i class="fa-solid fa-link text-[10px] mr-1"></i> {{ $primaryCourse->live_meeting_url }}</span>
                            @if($primaryCourse->live_meeting_id)
                                <span><strong class="text-slate-400 font-sans">ID:</strong> {{ $primaryCourse->live_meeting_id }}</span>
                            @endif
                            @if($primaryCourse->live_meeting_passcode)
                                <span><strong class="text-slate-400 font-sans">Pass:</strong> {{ $primaryCourse->live_meeting_passcode }}</span>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Quick Action Buttons -->
                <div class="flex items-center gap-2 shrink-0 flex-wrap">
                    <a href="{{ $primaryCourse->live_meeting_url }}" target="_blank"
                       class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold shadow transition">
                        <i class="fa-solid fa-arrow-up-right-from-square"></i>
                        <span>মিটিং টেস্ট</span>
                    </a>
                    <a href="{{ route('admin.live-meetings') }}"
                       class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-white text-xs font-bold border border-emerald-700/60 shadow transition">
                        <i class="fa-solid fa-gear"></i>
                        <span>মিটিং ম্যানেজ করুন</span>
                    </a>
                </div>
            </div>
        </div>
    @else
        <!-- No Meeting Banner -->
        <div class="bg-gradient-to-r from-emerald-950 via-slate-900 to-emerald-950 rounded-2xl border border-emerald-800/50 p-4 shadow-sm text-white flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-emerald-500/20 text-emerald-400 flex items-center justify-center text-lg shrink-0">
                    <i class="fa-solid fa-video-slash"></i>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-white">আজকের ক্লাসের জন্য কোনো মিটিং লিংক সক্রিয় নেই</h3>
                    <p class="text-xs text-emerald-200/80">Zoom বা Google Meet লিংক সেট করলে শিক্ষার্থীরা তাদের পোর্টাল থেকে সরাসরি ক্লাসে ঢুকতে পারবে</p>
                </div>
            </div>
            <a href="{{ route('admin.live-meetings') }}"
               class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-slate-950 text-xs font-black shadow transition shrink-0">
                <i class="fa-solid fa-plus"></i>
                <span>মিটিং লিংক সেট করুন</span>
            </a>
        </div>
    @endif

    <!-- Search & Filter Card -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4 sm:p-5">
        <form method="GET" action="{{ route('admin.students') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end">
            <!-- Search Input -->
            <div class="lg:col-span-5">
                <label for="search" class="block text-xs font-semibold text-slate-700 mb-1.5">
                    শিক্ষার্থী অনুসন্ধান
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <i class="fa-solid fa-magnifying-glass text-xs"></i>
                    </div>
                    <input type="text" id="search" name="search" value="{{ request('search') }}"
                        placeholder="নাম, মোবাইল নম্বর, ইমেইল বা ট্রানজেকশন আইডি..."
                        class="w-full pl-9 pr-4 py-2 text-xs sm:text-sm bg-slate-50 border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition">
                </div>
            </div>

            <!-- Batch Filter -->
            <div class="lg:col-span-3">
                <label for="batch_id" class="block text-xs font-semibold text-slate-700 mb-1.5">
                    ব্যাচ অনুযায়ী
                </label>
                <select id="batch_id" name="batch_id" onchange="this.form.submit()"
                    class="w-full px-3 py-2 text-xs sm:text-sm bg-slate-50 border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition">
                    <option value="all" {{ ($selectedBatchFilter ?? '') === 'all' ? 'selected' : '' }}>সকল ব্যাচ</option>
                    @foreach(($batches ?? collect()) as $b)
                        <option value="{{ $b->id }}" {{ (string) ($selectedBatchFilter ?? '') === (string) $b->id ? 'selected' : '' }}>
                            {{ $b->name }} ({{ $b->enrollment_open ? 'ভর্তি চালু' : 'ভর্তি বন্ধ' }})
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Payment Method Filter -->
            <div class="lg:col-span-2">
                <label for="method" class="block text-xs font-semibold text-slate-700 mb-1.5">
                    পেমেন্ট মাধ্যম
                </label>
                <select id="method" name="method"
                    class="w-full px-3 py-2 text-xs sm:text-sm bg-slate-50 border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition">
                    <option value="">সকল মাধ্যম</option>
                    <option value="eps" {{ request('method') === 'eps' ? 'selected' : '' }}>EPS অনলাইন গেটওয়ে</option>
                    <option value="bkash" {{ request('method') === 'bkash' ? 'selected' : '' }}>বিকাশ (bKash)</option>
                    <option value="nagad" {{ request('method') === 'nagad' ? 'selected' : '' }}>নগদ (Nagad)</option>
                    <option value="rocket" {{ request('method') === 'rocket' ? 'selected' : '' }}>রকেট (Rocket)</option>
                    <option value="card" {{ request('method') === 'card' ? 'selected' : '' }}>কার্ড (Card)</option>
                </select>
            </div>

            <!-- Action Buttons -->
            <div class="lg:col-span-2 flex items-center gap-2">
                <button type="submit"
                    class="flex-1 bg-slate-900 hover:bg-slate-800 text-white font-semibold py-2 px-3 rounded-xl text-xs sm:text-sm transition flex items-center justify-center gap-1.5 shadow-sm">
                    <i class="fa-solid fa-filter text-xs"></i>
                    <span>ফিল্টার</span>
                </button>
                @if(request()->hasAny(['search', 'method', 'course_id', 'batch_id']))
                    <a href="{{ route('admin.students') }}"
                        title="রিসেট"
                        class="bg-slate-100 hover:bg-slate-200 text-slate-600 py-2 px-3 rounded-xl text-xs sm:text-sm transition flex items-center justify-center border border-slate-200">
                        <i class="fa-solid fa-xmark"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Students Table Card -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-4 sm:p-5 border-b border-slate-100 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-2">
            <div>
                <h2 class="font-bold text-slate-800 text-base flex items-center gap-2">
                    <i class="fa-solid fa-circle-check text-green-600"></i>
                    <span>সফল কোর্স ক্রয়ের শিক্ষার্থী তালিকা (মোট: {{ $payments->total() }})</span>
                </h2>
                <p class="text-xs text-slate-500 mt-0.5">পেমেন্ট সম্পন্নকারী সকল সক্রিয় শিক্ষার্থীর সম্পূর্ণ বিবরণ</p>
            </div>
            <div class="text-xs text-slate-500 bg-slate-50 px-3 py-1 rounded-lg border border-slate-200">
                পেজ: {{ $payments->currentPage() }} / {{ $payments->lastPage() > 0 ? $payments->lastPage() : 1 }}
            </div>
        </div>

        @if($payments->count() > 0)
            <!-- Responsive Table Container -->
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50/80 border-b border-slate-200 text-[11px] font-bold text-slate-600 uppercase tracking-wider">
                            <th class="py-3 px-4">#</th>
                            <th class="py-3 px-4">শিক্ষার্থী বিবরণ</th>
                            <th class="py-3 px-4">যোগাযোগ & WhatsApp</th>
                            <th class="py-3 px-4">কোর্স</th>
                            <th class="py-3 px-4 text-right">ফি (টাকা)</th>
                            <th class="py-3 px-4">পেমেন্ট মাধ্যম ও TrxID</th>
                            <th class="py-3 px-4 text-center">স্ট্যাটাস</th>
                            <th class="py-3 px-4 text-center">অ্যাকশন</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs text-slate-700">
                        @foreach($payments as $index => $payment)
                            @php
                                // Clean phone number for WhatsApp URL
                                $rawPhone = preg_replace('/[^0-9]/', '', $payment->student_phone);
                                if (str_starts_with($rawPhone, '0')) {
                                    $waPhone = '880' . substr($rawPhone, 1);
                                } elseif (str_starts_with($rawPhone, '880')) {
                                    $waPhone = $rawPhone;
                                } else {
                                    $waPhone = '880' . $rawPhone;
                                }
                                $waText = urlencode("আসসালামু আলাইকুম " . $payment->student_name . ", আমার বাংলা একাডেমীর কোর্সে ভর্তির বিষয়ে আপনার সাথে যোগাযোগ করা হচ্ছে।");
                                $waUrl = "https://wa.me/{$waPhone}?text={$waText}";

                                $enrollment = $payment->enrollment;
                                $lmsUser = $enrollment?->user;
                                $hasLms = !is_null($lmsUser);
                                $lmsUserId = $lmsUser?->username ?: ($lmsUser?->phone ?: $payment->student_phone);
                                $lmsPassword = $lmsUser?->plain_password ?? '';
                                $loginPortalUrl = url('/login');
                                $courseTitle = $payment->course?->bangla_title ?? $payment->course?->title ?? 'সাংবাদিকতা, আইন ও উপস্থাপনা';

                                $credMsg = urlencode("আসসালামু আলাইকুম {$payment->student_name},\nআমার বাংলা একাডেমীর \"{$courseTitle}\" কোর্সে আপনার ভর্তি নিশ্চিত হয়েছে।\n\nআপনার স্টুডেন্ট পোর্টাল লগইন তথ্য:\n🌐 ওয়েবসাইট: {$loginPortalUrl}\n👤 ইউজার আইডি: {$lmsUserId}\n🔑 পাসওয়ার্ড: {$lmsPassword}\n\nপোর্টালে লগইন করে সরাসরি লাইভ ক্লাস ও কোর্স ম্যাটেরিয়াল পাবেন।\nহেল্পলাইন: 01332549549");
                                $credentialsWaUrl = "https://wa.me/{$waPhone}?text={$credMsg}";

                                $studentModalData = [
                                    'id' => $payment->id,
                                    'enrollment_id' => $payment->enrollment_id,
                                    'student_name' => $payment->student_name,
                                    'student_phone' => $payment->student_phone,
                                    'student_email' => $payment->student_email,
                                    'course_title' => $courseTitle,
                                    'batch_no' => $payment->batch?->name ?? $payment->enrollment?->batch?->name ?? $payment->course?->batch_no ?? '১ম ব্যাচ',
                                    'amount' => number_format($payment->amount),
                                    'payment_method' => $payment->payment_method,
                                    'transaction_id' => $payment->transaction_id,
                                    'sender_phone' => $payment->sender_phone,
                                    'status' => $payment->status,
                                    'enrollment_status' => $enrollment?->status ?? 'active',
                                    'created_at' => $payment->created_at ? $payment->created_at->format('d M Y, h:i A') : 'N/A',
                                    'notes' => $payment->notes ?? '',
                                    'wa_url' => $waUrl,
                                    'has_lms' => $hasLms,
                                    'lms_user_id' => $lmsUserId,
                                    'lms_password' => $lmsPassword,
                                    'credentials_url' => $enrollment ? route('admin.students.credentials', $enrollment->id) : '',
                                    'credentials_wa_url' => $credentialsWaUrl,
                                    'login_portal_url' => $loginPortalUrl,
                                    'update_url' => route('admin.payments.update-status', $payment->id),
                                    'verify_eps_url' => route('admin.payments.verify-eps', $payment->id),
                                    'delete_url' => route('admin.payments.destroy', $payment->id),
                                ];
                            @endphp
                            <tr class="hover:bg-slate-50/60 transition">
                                <!-- Index -->
                                <td class="py-3.5 px-4 text-slate-400 font-mono">
                                    {{ $payments->firstItem() + $index }}
                                </td>

                                <!-- Student Info -->
                                <td class="py-3.5 px-4">
                                    <div class="font-bold text-slate-900 text-sm">{{ $payment->student_name }}</div>
                                    <div class="text-slate-500 text-[11px] mt-0.5 flex items-center gap-1.5">
                                        <i class="fa-regular fa-envelope text-slate-400"></i>
                                        <span>{{ $payment->student_email }}</span>
                                    </div>
                                    <div class="text-[10px] text-slate-400 mt-1 flex items-center gap-1">
                                        <i class="fa-regular fa-calendar-check text-slate-400"></i>
                                        <span>{{ $payment->created_at ? $payment->created_at->format('d M Y, h:i A') : 'N/A' }}</span>
                                    </div>
                                </td>

                                <!-- Contact & WhatsApp -->
                                <td class="py-3.5 px-4">
                                    <div class="font-mono text-slate-900 font-semibold">{{ $payment->student_phone }}</div>
                                    <div class="flex items-center gap-1.5 mt-1.5">
                                        <!-- WhatsApp Direct Message -->
                                        <a href="{{ $waUrl }}" target="_blank"
                                           class="inline-flex items-center gap-1 bg-green-500 hover:bg-green-600 text-white text-[11px] font-semibold px-2 py-0.5 rounded-lg shadow-sm transition">
                                            <i class="fa-brands fa-whatsapp text-xs"></i>
                                            <span>WhatsApp</span>
                                        </a>
                                        <!-- Call -->
                                        <a href="tel:{{ $payment->student_phone }}"
                                           class="inline-flex items-center gap-1 bg-slate-100 hover:bg-slate-200 text-slate-700 text-[11px] font-medium px-2 py-0.5 rounded-lg border border-slate-200 transition">
                                            <i class="fa-solid fa-phone text-[10px]"></i>
                                            <span>কল</span>
                                        </a>
                                    </div>
                                </td>

                                <!-- Course -->
                                <td class="py-3.5 px-4 max-w-[200px]">
                                    <div class="font-semibold text-slate-800 truncate" title="{{ $payment->course?->bangla_title }}">
                                        {{ $payment->course?->bangla_title ?? 'সাংবাদিকতা, আইন ও উপস্থাপনা' }}
                                    </div>
                                    <span class="inline-block text-[10px] bg-emerald-50 text-emerald-800 font-semibold px-2 py-0.5 rounded border border-emerald-200 mt-1">
                                        {{ $payment->batch?->name ?? $payment->enrollment?->batch?->name ?? $payment->course?->batch_no ?? '১ম ব্যাচ' }}
                                    </span>
                                </td>

                                <!-- Amount -->
                                <td class="py-3.5 px-4 text-right">
                                    <span class="font-bold text-sm text-emerald-700 font-mono">
                                        ৳{{ number_format($payment->amount) }}
                                    </span>
                                </td>

                                <!-- Payment Method & Trx ID -->
                                <td class="py-3.5 px-4">
                                    <!-- Method Badge -->
                                    <div class="flex items-center gap-1.5">
                                        @if(strtolower($payment->payment_method) === 'eps')
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[11px] font-semibold bg-blue-50 text-blue-700 border border-blue-200">
                                                <i class="fa-solid fa-bolt text-[10px]"></i>
                                                <span>EPS অনলাইন</span>
                                            </span>
                                        @elseif(strtolower($payment->payment_method) === 'bkash')
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[11px] font-semibold bg-pink-50 text-pink-700 border border-pink-200">
                                                <span>বিকাশ</span>
                                            </span>
                                        @elseif(strtolower($payment->payment_method) === 'nagad')
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[11px] font-semibold bg-orange-50 text-orange-700 border border-orange-200">
                                                <span>নগদ</span>
                                            </span>
                                        @elseif(strtolower($payment->payment_method) === 'rocket')
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[11px] font-semibold bg-purple-50 text-purple-700 border border-purple-200">
                                                <span>রকেট</span>
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[11px] font-semibold bg-slate-100 text-slate-700 border border-slate-200">
                                                <span>{{ strtoupper($payment->payment_method) }}</span>
                                            </span>
                                        @endif
                                    </div>

                                    <!-- Transaction ID with Copy -->
                                    <div class="mt-1 flex items-center gap-1">
                                        <span class="font-mono text-[11px] text-slate-700 select-all font-semibold">
                                            {{ $payment->transaction_id }}
                                        </span>
                                        <button type="button"
                                            onclick="copyTrxText('{{ $payment->transaction_id }}', this)"
                                            title="TrxID কপি করুন"
                                            class="text-slate-400 hover:text-emerald-600 p-0.5 transition">
                                            <i class="fa-regular fa-copy text-xs"></i>
                                        </button>
                                    </div>
                                    @if($payment->sender_phone && $payment->sender_phone !== $payment->student_phone)
                                        <div class="text-[10px] text-slate-400 mt-0.5">
                                            প্রেরক: {{ $payment->sender_phone }}
                                        </div>
                                    @endif
                                </td>

                                <!-- Payment & LMS Status Badges -->
                                <td class="py-3.5 px-4 text-center">
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-green-50 text-green-700 border border-green-200">
                                        <i class="fa-solid fa-circle-check text-[10px]"></i>
                                        <span>পেমেন্ট সফল</span>
                                    </span>
                                    @if($hasLms)
                                        <div class="mt-1">
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-medium bg-emerald-50 text-emerald-800 border border-emerald-200"
                                                  title="ইউজার আইডি: {{ $lmsUserId }} (পাসওয়ার্ড: {{ $lmsPassword }})">
                                                <i class="fa-solid fa-user-check text-[9px] text-emerald-600"></i>
                                                <span>LMS সক্রিয়</span>
                                            </span>
                                        </div>
                                    @else
                                        <div class="mt-1">
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-medium bg-amber-50 text-amber-800 border border-amber-200">
                                                <i class="fa-solid fa-user-clock text-[9px] text-amber-600"></i>
                                                <span>LMS বাকি</span>
                                            </span>
                                        </div>
                                    @endif
                                </td>

                                <!-- Actions -->
                                <td class="py-3.5 px-4 text-center">
                                    <div class="flex items-center justify-center gap-1.5 flex-wrap">
                                        <!-- View Details Modal Trigger -->
                                        <button type="button"
                                            onclick="openStudentModal({{ $payment->id }})"
                                            title="বিস্তারিত দেখুন ও পরিচালনা করুন"
                                            class="inline-flex items-center gap-1 bg-slate-100 hover:bg-emerald-50 text-slate-700 hover:text-emerald-700 text-xs font-semibold px-2.5 py-1 rounded-lg border border-slate-200 hover:border-emerald-200 transition cursor-pointer">
                                            <i class="fa-solid fa-eye text-xs"></i>
                                            <span>বিস্তারিত</span>
                                        </button>

                                        @if(strtolower($payment->payment_method) === 'eps')
                                            <!-- Live EPS Check -->
                                            <form method="POST" action="{{ route('admin.payments.verify-eps', $payment->id) }}" class="inline">
                                                @csrf
                                                <button type="submit"
                                                        title="EPS সার্ভার থেকে সরাসরি চেক করুন টাকা জমা হয়েছে কিনা"
                                                        class="inline-flex items-center gap-1 bg-blue-50 hover:bg-blue-100 text-blue-700 text-xs font-semibold px-2 py-1 rounded-lg border border-blue-200 transition">
                                                    <i class="fa-solid fa-arrows-rotate text-xs"></i>
                                                    <span>EPS চেক</span>
                                                </button>
                                            </form>
                                        @endif

                                        @if($hasLms)
                                            <!-- Send Credentials via WhatsApp -->
                                            <a href="{{ $credentialsWaUrl }}" target="_blank"
                                               title="WhatsApp-এ ইউজার আইডি ও পাসওয়ার্ড পাঠান"
                                               class="inline-flex items-center gap-1 bg-green-600 hover:bg-green-700 text-white text-xs font-semibold px-2.5 py-1 rounded-lg shadow-sm transition">
                                                <i class="fa-brands fa-whatsapp text-xs"></i>
                                                <span>আইডি পাঠান</span>
                                            </a>
                                        @else
                                            <!-- Quick Create LMS Credentials Trigger -->
                                            <button type="button"
                                                onclick="openStudentModal({{ $payment->id }}, true)"
                                                title="LMS ইউজার আইডি ও পাসওয়ার্ড তৈরি করুন"
                                                class="inline-flex items-center gap-1 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold px-2.5 py-1 rounded-lg shadow-sm transition">
                                                <i class="fa-solid fa-key text-xs"></i>
                                                <span>লগইন তৈরি</span>
                                            </button>
                                        @endif

                                        <!-- Delete Student/Payment Record -->
                                        <form method="POST" action="{{ route('admin.payments.destroy', $payment->id) }}" class="inline"
                                              onsubmit="return confirm('সতর্কতা: আপনি কি নিশ্চিতভাবে {{ $payment->student_name }}-এর ভর্তি ও পেমেন্ট রেকর্ড স্থায়ীভাবে মুছে ফেলতে চান?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    title="শিক্ষার্থীর রেকর্ড মুছে ফেলুন"
                                                    class="inline-flex items-center gap-1 bg-rose-50 hover:bg-rose-100 text-rose-700 hover:text-rose-800 text-xs font-semibold px-2 py-1 rounded-lg border border-rose-200 transition">
                                                <i class="fa-solid fa-trash-can text-xs"></i>
                                                <span>ডিলিট</span>
                                            </button>
                                        </form>
                                    </div>
                                    <script id="student-data-{{ $payment->id }}" type="application/json">
                                        {!! json_encode($studentModalData, JSON_UNESCAPED_UNICODE) !!}
                                    </script>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination Bar -->
            <div class="p-4 border-t border-slate-100 bg-slate-50/50 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-600">
                <div>
                    মোট <span class="font-bold text-slate-800">{{ $payments->total() }}</span> জন সফল শিক্ষার্থীর মধ্যে
                    <span class="font-bold text-slate-800">{{ $payments->firstItem() }}</span> থেকে
                    <span class="font-bold text-slate-800">{{ $payments->lastItem() }}</span> দেখানো হচ্ছে
                </div>
                <div>
                    {{ $payments->links() }}
                </div>
            </div>
        @else
            <!-- Empty State -->
            <div class="p-12 text-center">
                <div class="w-16 h-16 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mx-auto text-2xl mb-3">
                    <i class="fa-solid fa-user-check"></i>
                </div>
                <h3 class="text-base font-bold text-slate-700">কোনো সফল শিক্ষার্থী রেকর্ড পাওয়া যায়নি</h3>
                <p class="text-xs text-slate-500 mt-1 max-w-sm mx-auto">
                    @if(request()->hasAny(['search', 'method', 'batch_id']))
                        আপনার সার্চ বা ফিল্টার শর্ত অনুযায়ী কোনো ফলাফল নেই। অনুগ্রহ করে অন্য কি-ওয়ার্ড বা ফিল্টার ট্রাই করুন।
                    @else
                        এখনো কোনো শিক্ষার্থী কোর্সটির ফি সফলভাবে পরিশোধ করে ভর্তি সম্পন্ন করেননি। নতুন পেমেন্ট সফল হওয়ার সাথে সাথে স্বয়ংক্রিয়ভাবে এখানে প্রদর্শিত হবে।
                    @endif
                </p>
                @if(request()->hasAny(['search', 'method', 'batch_id']))
                    <div class="mt-4">
                        <a href="{{ route('admin.students') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-700 hover:underline">
                            <i class="fa-solid fa-rotate-left"></i>
                            <span>ফিল্টার রিসেট করুন</span>
                        </a>
                    </div>
                @endif
            </div>
        @endif
    </div>

    <!-- Student Details Modal (Pure Vanilla JS - 100% resilient & no CDN dependency) -->
    <div id="studentDetailModal"
         class="hidden fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4">

        <div class="relative bg-white rounded-3xl shadow-2xl max-w-lg w-full overflow-hidden border border-slate-200">

            <!-- Modal Header -->
            <div class="p-5 bg-gradient-to-r from-emerald-800 to-emerald-700 text-white flex items-center justify-between">
                <div>
                    <h3 id="modal-student-name" class="font-bold text-lg"></h3>
                    <p class="text-xs text-emerald-200 mt-0.5">ভর্তি ও পেমেন্ট বিস্তারিত তথ্য</p>
                </div>
                <button type="button" onclick="closeStudentModal()" class="text-emerald-200 hover:text-white p-1 rounded-lg">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <!-- Modal Body -->
            <div class="p-6 space-y-4 max-h-[75vh] overflow-y-auto text-xs sm:text-sm">
                <!-- Contact Action Bar -->
                <div class="flex items-center gap-2 p-3 bg-emerald-50 rounded-2xl border border-emerald-100">
                    <div class="flex-1">
                        <div class="text-[11px] text-slate-500">মোবাইল নম্বর</div>
                        <div id="modal-student-phone" class="font-bold text-slate-900 font-mono text-sm"></div>
                    </div>
                    <a id="modal-wa-link" href="#" target="_blank"
                       class="inline-flex items-center gap-1.5 bg-green-500 hover:bg-green-600 text-white text-xs font-bold px-3 py-2 rounded-xl shadow-sm transition">
                        <i class="fa-brands fa-whatsapp text-sm"></i>
                        <span>WhatsApp এ মেসেজ</span>
                    </a>
                </div>

                <!-- Info Grid -->
                <div class="grid grid-cols-2 gap-3">
                    <div class="p-3 bg-slate-50 rounded-xl border border-slate-100">
                        <div class="text-[11px] text-slate-500">ইমেইল ঠিকানা</div>
                        <div id="modal-student-email" class="font-semibold text-slate-800 break-all mt-0.5"></div>
                    </div>
                    <div class="p-3 bg-slate-50 rounded-xl border border-slate-100">
                        <div class="text-[11px] text-slate-500">ভর্তিকৃত কোর্স ও ব্যাচ</div>
                        <div id="modal-course-title" class="font-semibold text-slate-800 mt-0.5"></div>
                        <span id="modal-batch-no" class="inline-block text-[10px] bg-emerald-100 text-emerald-800 font-bold px-2 py-0.5 rounded mt-1"></span>
                    </div>
                    <div class="p-3 bg-slate-50 rounded-xl border border-slate-100">
                        <div class="text-[11px] text-slate-500">পরিশোধিত ফি</div>
                        <div class="font-bold text-emerald-700 text-base mt-0.5">৳<span id="modal-amount"></span></div>
                    </div>
                    <div class="p-3 bg-slate-50 rounded-xl border border-slate-100">
                        <div class="text-[11px] text-slate-500">পেমেন্ট মাধ্যম</div>
                        <div id="modal-payment-method" class="font-semibold text-slate-800 uppercase mt-0.5"></div>
                    </div>
                    <div class="p-3 bg-slate-50 rounded-xl border border-slate-100 col-span-2">
                        <div class="text-[11px] text-slate-500">ট্রানজেকশন আইডি (Transaction ID)</div>
                        <div id="modal-transaction-id" class="font-mono font-bold text-slate-900 text-sm mt-0.5 select-all"></div>
                    </div>
                    <div class="p-3 bg-slate-50 rounded-xl border border-slate-100">
                        <div class="text-[11px] text-slate-500">পেমেন্ট স্ট্যাটাস</div>
                        <div class="font-bold mt-0.5 flex items-center gap-1">
                            <i class="fa-solid fa-circle-check text-xs text-green-600"></i>
                            <span id="modal-status-text">সফল (COMPLETED)</span>
                        </div>
                    </div>
                    <div class="p-3 bg-slate-50 rounded-xl border border-slate-100">
                        <div class="text-[11px] text-slate-500">ভর্তির সময়</div>
                        <div id="modal-created-at" class="font-semibold text-slate-700 mt-0.5"></div>
                    </div>
                </div>

                <!-- Notes / Remarks if any -->
                <div id="modal-notes-box" class="p-3 bg-slate-50 rounded-xl border border-slate-100 hidden">
                    <div class="text-[11px] text-slate-500">পেমেন্ট নোট / ভেরিফিকেশন তথ্য</div>
                    <div id="modal-notes" class="text-xs text-slate-700 mt-0.5"></div>
                </div>

                <!-- EPS Live Gateway Verify Action Box -->
                <div id="modal-eps-box" class="p-3.5 bg-blue-50 rounded-2xl border border-blue-200 flex items-center justify-between gap-3 hidden">
                    <div>
                        <div class="text-xs font-bold text-blue-900 flex items-center gap-1.5">
                            <i class="fa-solid fa-bolt text-blue-600"></i>
                            <span>EPS লাইভ ভেরিফিকেশন</span>
                        </div>
                        <div class="text-[11px] text-blue-700 mt-0.5">ব্যাংক/বিকাশ গেটওয়ে থেকে সরাসরি ট্রানজেকশন স্ট্যাটাস চেক করুন</div>
                    </div>
                    <form id="modal-eps-form" action="" method="POST">
                        @csrf
                        <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold shadow-sm transition">
                            <i class="fa-solid fa-arrows-rotate"></i>
                            <span>EPS চেক</span>
                        </button>
                    </form>
                </div>

                <!-- Student LMS Login & Credentials Management Section -->
                <div id="modal-credentials-section" class="pt-4 border-t border-slate-200">
                    <div class="p-4 bg-emerald-50/70 border border-emerald-200 rounded-2xl space-y-3">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <div class="w-7 h-7 rounded-lg bg-emerald-600 text-white flex items-center justify-center text-xs font-bold">
                                    <i class="fa-solid fa-key"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-slate-900 text-xs uppercase tracking-wider">স্টুডেন্ট LMS পোর্টাল লগইন ও পাসওয়ার্ড</h4>
                                    <p class="text-[11px] text-slate-500">শিক্ষার্থী লগইন লিংক: <a href="{{ url('/login') }}" target="_blank" class="text-emerald-700 underline font-semibold">{{ url('/login') }}</a></p>
                                </div>
                            </div>
                            <span id="modal-lms-status-badge" class="px-2 py-0.5 rounded-full text-[10px] font-bold"></span>
                        </div>

                        <!-- Credentials Form -->
                        <form id="modal-credentials-form" action="" method="POST" class="space-y-3 pt-1">
                            @csrf
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                                <div>
                                    <label class="block text-[11px] font-semibold text-slate-700 mb-1">
                                        লগইন ইউজার আইডি (User ID / Phone)
                                    </label>
                                    <div class="relative">
                                        <i class="fa-solid fa-user absolute left-3 top-2.5 text-slate-400 text-xs"></i>
                                        <input id="modal-lms-username" type="text" name="username" required
                                               placeholder="মোবাইল নম্বর বা ইউজারনেম"
                                               class="w-full pl-8 pr-3 py-1.5 text-xs bg-white border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500 outline-none font-mono font-medium">
                                    </div>
                                </div>
                                <div>
                                    <div class="flex items-center justify-between mb-1">
                                        <label class="block text-[11px] font-semibold text-slate-700">
                                            লগইন পাসওয়ার্ড (Password)
                                        </label>
                                        <button type="button" onclick="generateAutoPassword()"
                                                class="text-[10px] font-bold text-emerald-700 hover:text-emerald-800 underline">
                                            + অটো পাসওয়ার্ড
                                        </button>
                                    </div>
                                    <div class="relative flex items-center">
                                        <i class="fa-solid fa-lock absolute left-3 text-slate-400 text-xs"></i>
                                        <input id="modal-lms-password" type="text" name="password" required
                                               placeholder="পাসওয়ার্ড প্রদান করুন"
                                               class="w-full pl-8 pr-8 py-1.5 text-xs bg-white border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500 outline-none font-mono font-medium">
                                        <button type="button" onclick="togglePasswordVisibility()" class="absolute right-2.5 text-slate-400 hover:text-slate-600">
                                            <i id="pwd-eye-icon" class="fa-solid fa-eye text-xs"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="flex items-center gap-2 pt-1">
                                <button type="submit"
                                        class="flex-1 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl text-xs shadow-sm transition flex items-center justify-center gap-1.5">
                                    <i class="fa-solid fa-floppy-disk"></i>
                                    <span>LMS অ্যাকাউন্ট সংরক্ষণ করুন</span>
                                </button>
                                <button type="button" id="modal-copy-cred-btn" onclick="copyModalCredentials()"
                                        class="px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold rounded-xl text-xs border border-slate-200 transition flex items-center gap-1"
                                        title="ইউজার আইডি ও পাসওয়ার্ড কপি করুন">
                                    <i class="fa-regular fa-copy"></i>
                                    <span>কপি</span>
                                </button>
                            </div>
                        </form>

                        <!-- Share WhatsApp Button -->
                        <div id="modal-wa-share-box" class="pt-2 border-t border-emerald-100 hidden">
                            <a id="modal-lms-wa-link" href="#" target="_blank"
                               class="w-full py-2 bg-green-600 hover:bg-green-700 text-white font-bold rounded-xl text-xs shadow-sm transition flex items-center justify-center gap-1.5">
                                <i class="fa-brands fa-whatsapp text-sm"></i>
                                <span>WhatsApp-এ আইডি ও পাসওয়ার্ড পাঠান</span>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Admin Remarks / Status Note Form -->
                <div class="pt-4 border-t border-slate-200">
                    <h4 class="font-bold text-slate-800 text-xs uppercase tracking-wider mb-2">স্ট্যাটাস ও এডমিন নোট আপডেট</h4>
                    <form id="modal-update-form" action="" method="POST" class="space-y-3">
                        @csrf
                        @method('PATCH')
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-600 mb-1">পেমেন্ট ও ভর্তির স্ট্যাটাস</label>
                            <select id="modal-status-select" name="status" class="w-full px-3 py-2 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500 outline-none">
                                <option value="completed">সফল (Completed) — কোর্সে ভর্তি নিশ্চিত</option>
                                <option value="pending">অপেক্ষমাণ (Pending) — এখনো যাচাই হয়নি</option>
                                <option value="cancelled">বাতিল (Cancelled) — টাকা জমা হয়নি</option>
                                <option value="failed">ব্যর্থ (Failed) — পেমেন্ট ফেইল</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-600 mb-1">অ্যাডমিন নোট / মন্তব্য</label>
                            <input id="modal-notes-input" type="text" name="notes" placeholder="যেমন: EPS-এ টাকা পাওয়া যায়নি / ম্যানুয়ালি যাচাইকৃত..." class="w-full px-3 py-2 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500 outline-none">
                        </div>
                        <button type="submit" class="w-full py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl text-xs shadow-sm transition">
                            স্ট্যাটাস ও নোট সংরক্ষণ করুন
                        </button>
                    </form>
                </div>

                <!-- Delete Student Permanently Action -->
                <div class="pt-3 border-t border-slate-200">
                    <form id="modal-delete-form" action="" method="POST"
                          onsubmit="return confirm('সতর্কতা: আপনি কি নিশ্চিতভাবে এই শিক্ষার্থীর সমস্ত রেকর্ড ও LMS অ্যাকাউন্ট স্থায়ীভাবে ডিলিট করতে চান? এই প্রক্রিয়াটি আর ফিরিয়ে আনা যাবে না।')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="w-full py-2 bg-rose-50 hover:bg-rose-100 text-rose-700 hover:text-rose-800 font-bold rounded-xl text-xs border border-rose-200 transition flex items-center justify-center gap-1.5">
                            <i class="fa-solid fa-trash-can"></i>
                            <span>এই শিক্ষার্থীর রেকর্ড স্থায়ীভাবে মুছে ফেলুন (Delete)</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Manual Create Student Modal (Pure Vanilla JS, high-contrast, responsive) -->
    <div id="createStudentModal"
         class="hidden fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4">

        <div class="relative bg-white rounded-3xl shadow-2xl max-w-xl w-full overflow-hidden border border-slate-200">

            <!-- Modal Header -->
            <div class="p-5 bg-gradient-to-r from-emerald-800 via-teal-800 to-emerald-700 text-white flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-white/20 text-white flex items-center justify-center text-lg font-bold">
                        <i class="fa-solid fa-user-plus"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-lg">নতুন শিক্ষার্থী ম্যানুয়ালি ভর্তি করুন</h3>
                        <p class="text-xs text-emerald-200 mt-0.5">বিকাশ/নগদ/অফলাইনে ফি পরিশোধকারী শিক্ষার্থীদের সরাসরি এন্ট্রি</p>
                    </div>
                </div>
                <button type="button" onclick="closeCreateStudentModal()" class="text-emerald-200 hover:text-white p-1 rounded-lg">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <!-- Modal Body / Form -->
            <form action="{{ route('admin.students.store') }}" method="POST" class="p-6 space-y-4 max-h-[80vh] overflow-y-auto text-xs sm:text-sm">
                @csrf

                <!-- Section 1: শিক্ষার্থী মৌলিক তথ্য -->
                <div class="space-y-3">
                    <h4 class="font-bold text-slate-800 text-xs uppercase tracking-wider flex items-center gap-1.5 pb-1 border-b border-slate-100">
                        <i class="fa-solid fa-id-card text-emerald-600"></i>
                        <span>শিক্ষার্থীর ব্যক্তিগত তথ্য</span>
                    </h4>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[11px] font-bold text-slate-700 mb-1">
                                শিক্ষার্থীর পুরো নাম <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="student_name" required placeholder="যেমন: মো. সেলিম রানা"
                                   class="w-full px-3 py-2 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500 outline-none">
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold text-slate-700 mb-1">
                                মোবাইল নম্বর (WhatsApp) <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="student_phone" required id="manual_student_phone"
                                   oninput="syncManualUsername(this.value)"
                                   placeholder="যেমন: 01789901188"
                                   class="w-full px-3 py-2 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500 outline-none font-mono">
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold text-slate-700 mb-1">
                                ইমেইল ঠিকানা <span class="text-slate-400 font-normal">(ঐচ্ছিক)</span>
                            </label>
                            <input type="email" name="student_email" placeholder="example@gmail.com"
                                   class="w-full px-3 py-2 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500 outline-none">
                            <span class="text-[10px] text-slate-400">খালি রাখলে স্বয়ংক্রিয় ইমেইল তৈরি হবে</span>
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold text-slate-700 mb-1">
                                কোর্সের নাম <span class="text-red-500">*</span>
                            </label>
                            <select name="course_id" required class="w-full px-3 py-2 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500 outline-none">
                                @foreach($courses as $c)
                                    <option value="{{ $c->id }}" {{ $c->id == ($primaryCourse->id ?? 1) ? 'selected' : '' }}>
                                        {{ $c->bangla_title ?? $c->title }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold text-slate-700 mb-1">
                                ব্যাচ নির্বাচন
                            </label>
                            <select name="batch_id" class="w-full px-3 py-2 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500 outline-none">
                                <option value="">স্বয়ংক্রিয় (সর্বশেষ ব্যাচ)</option>
                                @foreach(($batches ?? collect()) as $b)
                                    <option value="{{ $b->id }}" {{ (string) request('batch_id') === (string) $b->id ? 'selected' : '' }}>
                                        {{ $b->name }} ({{ $b->enrollment_open ? 'ভর্তি চালু' : 'ভর্তি বন্ধ' }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Section 2: পেমেন্ট তথ্য -->
                <div class="space-y-3 pt-2">
                    <h4 class="font-bold text-slate-800 text-xs uppercase tracking-wider flex items-center gap-1.5 pb-1 border-b border-slate-100">
                        <i class="fa-solid fa-money-check-dollar text-emerald-600"></i>
                        <span>পেমেন্ট ও ট্রানজেকশন তথ্য</span>
                    </h4>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[11px] font-bold text-slate-700 mb-1">
                                পেমেন্ট মাধ্যম <span class="text-red-500">*</span>
                            </label>
                            <select name="payment_method" required class="w-full px-3 py-2 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500 outline-none">
                                <option value="bkash">বিকাশ (bKash Send Money)</option>
                                <option value="nagad">নগদ (Nagad Personal)</option>
                                <option value="rocket">রকেট (Rocket)</option>
                                <option value="bank">ব্যাংক ডিপোজিট</option>
                                <option value="cash">ক্যাশ / সরাসরি পেমেন্ট</option>
                                <option value="eps">EPS অনলাইন গেটওয়ে</option>
                                <option value="card">কার্ড পেমেন্ট</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold text-slate-700 mb-1">
                                পরিশোধিত ফি (টাকা) <span class="text-red-500">*</span>
                            </label>
                            <input type="number" name="amount" required value="{{ (int) ($primaryCourse?->effective_price ?? 999) }}"
                                   class="w-full px-3 py-2 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500 outline-none font-bold text-emerald-800">
                        </div>

                        <div>
                            <div class="flex items-center justify-between mb-1">
                                <label class="block text-[11px] font-bold text-slate-700">
                                    ট্রানজেকশন আইডি (TrxID)
                                </label>
                                <button type="button" onclick="generateManualTrxId()"
                                        class="text-[10px] font-bold text-emerald-700 hover:text-emerald-800 underline">
                                    + অটো TrxID
                                </button>
                            </div>
                            <input type="text" name="transaction_id" id="manual_transaction_id" placeholder="যেমন: BK62940223"
                                   class="w-full px-3 py-2 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500 outline-none font-mono">
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold text-slate-700 mb-1">
                                প্রেরক মোবাইল নম্বর <span class="text-slate-400 font-normal">(ঐচ্ছিক)</span>
                            </label>
                            <input type="text" name="sender_phone" placeholder="যদি অন্য নম্বর থেকে পাঠানো হয়"
                                   class="w-full px-3 py-2 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500 outline-none font-mono">
                        </div>
                    </div>
                </div>

                <!-- Section 3: LMS পোর্টাল লগইন ও ক্রেডেনশিয়ালস -->
                <div class="space-y-3 pt-2">
                    <div class="p-3.5 bg-emerald-50/70 border border-emerald-200 rounded-2xl space-y-3">
                        <div class="flex items-center justify-between">
                            <h4 class="font-bold text-slate-900 text-xs uppercase tracking-wider flex items-center gap-1.5">
                                <i class="fa-solid fa-key text-emerald-600"></i>
                                <span>স্টুডেন্ট LMS পোর্টাল লগইন তথ্য</span>
                            </h4>
                            <span class="text-[10px] px-2 py-0.5 rounded-full font-bold bg-green-100 text-green-800 border border-green-200">
                                অটো সক্রিয় হবে
                            </span>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-[11px] font-semibold text-slate-700 mb-1">
                                    ইউজার আইডি (User ID)
                                </label>
                                <input type="text" name="username" id="manual_username"
                                       placeholder="মোবাইল নম্বর বা ইউজারনেম"
                                       class="w-full px-3 py-1.5 text-xs bg-white border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500 outline-none font-mono">
                                <span class="text-[10px] text-slate-500">ডিফল্ট শিক্ষার্থীর মোবাইল নম্বর</span>
                            </div>

                            <div>
                                <div class="flex items-center justify-between mb-1">
                                    <label class="block text-[11px] font-semibold text-slate-700">
                                        লগইন পাসওয়ার্ড
                                    </label>
                                    <button type="button" onclick="generateManualPassword()"
                                            class="text-[10px] font-bold text-emerald-700 hover:text-emerald-800 underline">
                                        + অটো পাসওয়ার্ড
                                    </button>
                                </div>
                                <div class="relative flex items-center">
                                    <input type="text" name="password" id="manual_password"
                                           placeholder="পাসওয়ার্ড"
                                           class="w-full px-3 py-1.5 text-xs bg-white border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500 outline-none font-mono font-bold">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Admin Notes -->
                <div>
                    <label class="block text-[11px] font-semibold text-slate-600 mb-1">মন্তব্য / রেফারেন্স নোট</label>
                    <input type="text" name="notes" placeholder="যেমন: সরাসরি অফিসে এসে ক্যাশ দিয়েছে / বিকাশ ভেরিফাইড"
                           class="w-full px-3 py-2 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500 outline-none">
                </div>

                <!-- Modal Actions -->
                <div class="pt-3 border-t border-slate-200 flex items-center justify-end gap-2.5">
                    <button type="button" onclick="closeCreateStudentModal()"
                            class="px-4 py-2.5 rounded-xl border border-slate-300 hover:bg-slate-100 text-slate-700 font-bold text-xs transition">
                        বাতিল
                    </button>
                    <button type="submit"
                            class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white font-black text-xs shadow-md shadow-emerald-600/30 transition">
                        <i class="fa-solid fa-user-check"></i>
                        <span>ভর্তি নিশ্চিত ও LMS অ্যাকাউন্ট তৈরি করুন</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>

@push('scripts')
<script>
function openStudentModal(id, focusLms) {
    var script = document.getElementById('student-data-' + id);
    if (!script) return;
    try {
        var data = JSON.parse(script.textContent);
        document.getElementById('modal-student-name').textContent = data.student_name || '';
        document.getElementById('modal-student-phone').textContent = data.student_phone || '';
        document.getElementById('modal-student-email').textContent = data.student_email || '';
        document.getElementById('modal-course-title').textContent = data.course_title || '';
        var batchEl = document.getElementById('modal-batch-no');
        if (batchEl) batchEl.textContent = data.batch_no || '১ম ব্যাচ';
        document.getElementById('modal-amount').textContent = data.amount || '';
        document.getElementById('modal-payment-method').textContent = (data.payment_method || '').toUpperCase();
        document.getElementById('modal-transaction-id').textContent = data.transaction_id || '';
        document.getElementById('modal-created-at').textContent = data.created_at || '';
        document.getElementById('modal-wa-link').href = data.wa_url || '#';

        var notesBox = document.getElementById('modal-notes-box');
        if (data.notes && data.notes.trim() !== '') {
            document.getElementById('modal-notes').textContent = data.notes;
            notesBox.classList.remove('hidden');
        } else {
            notesBox.classList.add('hidden');
        }

        var epsBox = document.getElementById('modal-eps-box');
        if ((data.payment_method || '').toLowerCase() === 'eps') {
            epsBox.classList.remove('hidden');
            document.getElementById('modal-eps-form').action = data.verify_eps_url || '';
        } else {
            epsBox.classList.add('hidden');
        }

        document.getElementById('modal-update-form').action = data.update_url || '';
        document.getElementById('modal-status-select').value = data.status || 'completed';
        document.getElementById('modal-notes-input').value = data.notes || '';

        var deleteForm = document.getElementById('modal-delete-form');
        if (deleteForm) {
            deleteForm.action = data.delete_url || '';
        }

        var statusBadgeText = document.getElementById('modal-status-text');
        if (data.status === 'completed') {
            statusBadgeText.textContent = 'সফল (COMPLETED)';
            statusBadgeText.className = 'text-green-600 font-bold';
        } else if (data.status === 'pending') {
            statusBadgeText.textContent = 'অপেক্ষমাণ (PENDING)';
            statusBadgeText.className = 'text-amber-600 font-bold';
        } else if (data.status === 'cancelled') {
            statusBadgeText.textContent = 'বাতিল (CANCELLED)';
            statusBadgeText.className = 'text-red-600 font-bold';
        } else {
            statusBadgeText.textContent = (data.status || '').toUpperCase();
            statusBadgeText.className = 'text-slate-600 font-bold';
        }

        // Student LMS Credentials population
        var credForm = document.getElementById('modal-credentials-form');
        credForm.action = data.credentials_url || '';
        document.getElementById('modal-lms-username').value = data.lms_user_id || data.student_phone || '';
        document.getElementById('modal-lms-password').value = data.lms_password || '';

        var lmsBadge = document.getElementById('modal-lms-status-badge');
        var waShareBox = document.getElementById('modal-wa-share-box');
        var lmsWaLink = document.getElementById('modal-lms-wa-link');

        if (data.has_lms) {
            lmsBadge.textContent = 'LMS সক্রিয়';
            lmsBadge.className = 'px-2 py-0.5 rounded-full text-[10px] font-bold bg-green-100 text-green-800 border border-green-200';
            waShareBox.classList.remove('hidden');
            lmsWaLink.href = data.credentials_wa_url || '#';
        } else {
            lmsBadge.textContent = 'লগইন তৈরি বাকি';
            lmsBadge.className = 'px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800 border border-amber-200';
            waShareBox.classList.add('hidden');
            if (!data.lms_password) {
                generateAutoPassword();
            }
        }

        var modal = document.getElementById('studentDetailModal');
        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';

        if (focusLms) {
            setTimeout(function() {
                var lmsSec = document.getElementById('modal-credentials-section');
                if (lmsSec) {
                    lmsSec.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
                var pwdField = document.getElementById('modal-lms-password');
                if (pwdField) pwdField.focus();
            }, 100);
        }
    } catch(e) {
        console.error('Failed to parse student data', e);
    }
}

function generateAutoPassword() {
    var randomNum = Math.floor(100 + Math.random() * 900);
    document.getElementById('modal-lms-password').value = 'AB2026#' + randomNum;
}

function togglePasswordVisibility() {
    var input = document.getElementById('modal-lms-password');
    var icon = document.getElementById('pwd-eye-icon');
    if (input.type === 'password') {
        input.type = 'text';
        icon.className = 'fa-solid fa-eye-slash text-xs';
    } else {
        input.type = 'password';
        icon.className = 'fa-solid fa-eye text-xs';
    }
}

function copyModalCredentials() {
    var user = document.getElementById('modal-lms-username').value;
    var pwd = document.getElementById('modal-lms-password').value;
    var loginUrl = '{{ url("/login") }}';
    var text = "স্টুডেন্ট পোর্টাল লগইন:\nওয়েবসাইট: " + loginUrl + "\nইউজার আইডি: " + user + "\nপাসওয়ার্ড: " + pwd;
    copyTrxText(text, document.getElementById('modal-copy-cred-btn'));
}

function closeStudentModal() {
    var modal = document.getElementById('studentDetailModal');
    if (modal) {
        modal.classList.add('hidden');
        document.body.style.overflow = '';
    }
}

// Manual Create Student Modal Helpers
function openCreateStudentModal() {
    var modal = document.getElementById('createStudentModal');
    if (modal) {
        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
        var pwdInput = document.getElementById('manual_password');
        if (pwdInput && !pwdInput.value) {
            generateManualPassword();
        }
        var trxInput = document.getElementById('manual_transaction_id');
        if (trxInput && !trxInput.value) {
            generateManualTrxId();
        }
    }
}

function closeCreateStudentModal() {
    var modal = document.getElementById('createStudentModal');
    if (modal) {
        modal.classList.add('hidden');
        document.body.style.overflow = '';
    }
}

function syncManualUsername(phone) {
    var unInput = document.getElementById('manual_username');
    if (unInput && (!unInput.value || unInput.dataset.touched !== 'true')) {
        unInput.value = phone.trim();
    }
}

function generateManualPassword() {
    var pwdInput = document.getElementById('manual_password');
    if (pwdInput) {
        pwdInput.value = 'AB2026#' + Math.floor(100 + Math.random() * 900);
    }
}

function generateManualTrxId() {
    var chars = '0123456789ABCDEFGHJKLMNPQRSTUVWXYZ';
    var res = 'BK';
    for (var i = 0; i < 8; i++) {
        res += chars.charAt(Math.floor(Math.random() * chars.length));
    }
    var trxInput = document.getElementById('manual_transaction_id');
    if (trxInput) {
        trxInput.value = res;
    }
}

function copyTrxText(text, btn) {
    if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(text).then(function() {
            var icon = btn.querySelector('i');
            if (icon) {
                var orig = icon.className;
                icon.className = 'fa-solid fa-check text-emerald-600 text-xs';
                setTimeout(function() { icon.className = orig; }, 2000);
            }
        });
    } else {
        window.prompt('তথ্য কপি করুন:', text);
    }
}

document.addEventListener('DOMContentLoaded', function() {
    var modal = document.getElementById('studentDetailModal');
    if (modal) {
        modal.addEventListener('click', function(e) {
            if (e.target === modal) {
                closeStudentModal();
            }
        });
    }

    var createModal = document.getElementById('createStudentModal');
    if (createModal) {
        createModal.addEventListener('click', function(e) {
            if (e.target === createModal) {
                closeCreateStudentModal();
            }
        });
    }

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeStudentModal();
            closeCreateStudentModal();
            closeWhatsappGroupModal();
        }
    });

    var waModal = document.getElementById('whatsappGroupModal');
    if (waModal) {
        waModal.addEventListener('click', function(e) {
            if (e.target === waModal) {
                closeWhatsappGroupModal();
            }
        });
    }

    // Check if open_manual URL parameter is present
    var urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('open_manual') === '1') {
        openCreateStudentModal();
    }
});

var waGroupStudents = [];
var waGroupCurrentBatch = null;

function openWhatsappGroupModal() {
    var modal = document.getElementById('whatsappGroupModal');
    if (!modal) return;
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    document.body.style.overflow = 'hidden';
    loadWhatsappGroupData();
}

function closeWhatsappGroupModal() {
    var modal = document.getElementById('whatsappGroupModal');
    if (!modal) return;
    modal.classList.add('hidden');
    modal.classList.remove('flex');
    document.body.style.overflow = '';
}

function loadWhatsappGroupData() {
    var batchId = document.getElementById('waBatchSelect').value;
    var status = document.getElementById('waStatusSelect').value;
    var listEl = document.getElementById('waStudentsList');
    var countEl = document.getElementById('waStudentCountBadge');

    listEl.innerHTML = '<div class="py-8 text-center text-xs text-slate-500"><i class="fa-solid fa-spinner fa-spin mr-1.5"></i> শিক্ষার্থীদের তালিকা লোড হচ্ছে...</div>';

    var url = "{{ route('admin.students.whatsapp-group-data') }}?batch_id=" + encodeURIComponent(batchId) + "&status=" + encodeURIComponent(status);

    fetch(url, {
        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(function(r) { return r.json(); })
    .then(function(data) {
        if (!data.success) {
            listEl.innerHTML = '<div class="py-6 text-center text-xs text-rose-600 font-semibold">' + (data.message || 'তথ্য লোড করা যায়নি') + '</div>';
            return;
        }

        waGroupCurrentBatch = data.batch;
        waGroupStudents = data.students || [];

        document.getElementById('waGroupLinkInput').value = data.batch.whatsapp_group_link || '';
        document.getElementById('waContactsCsvBtn').href = "{{ route('admin.students.whatsapp-contacts-csv') }}?batch_id=" + encodeURIComponent(data.batch.id) + "&status=" + encodeURIComponent(status);

        countEl.textContent = waGroupStudents.length + ' জন';
        renderWhatsappStudentsList();
    })
    .catch(function() {
        listEl.innerHTML = '<div class="py-6 text-center text-xs text-rose-600 font-semibold">সার্ভার থেকে তথ্য লোড করতে সমস্যা হয়েছে।</div>';
    });
}

function renderWhatsappStudentsList() {
    var listEl = document.getElementById('waStudentsList');
    if (!waGroupStudents.length) {
        listEl.innerHTML = '<div class="py-8 text-center text-xs text-slate-500">এই ব্যাচে নির্বাচিত স্ট্যাটাসে কোনো শিক্ষার্থী পাওয়া যায়নি।</div>';
        updateWaSelectedCount();
        return;
    }

    var savedLink = (document.getElementById('waGroupLinkInput').value || '').trim();
    var batchName = waGroupCurrentBatch ? waGroupCurrentBatch.name : 'ব্যাচ';

    var html = '';
    waGroupStudents.forEach(function(st, idx) {
        var inviteText = 'আসসালামু আলাইকুম ' + st.name + ', আমার বাংলা একাডেমি (' + batchName + ')-এর অফিসিয়াল WhatsApp গ্রুপে যুক্ত হওয়ার জন্য নিচের লিংকে ক্লিক করুন: ' + (savedLink || '[গ্রুপ লিংক]');
        var waUrl = 'https://wa.me/' + encodeURIComponent(st.wa_phone) + '?text=' + encodeURIComponent(inviteText);
        var statusBadge = st.status === 'completed'
            ? '<span class="px-1.5 py-0.5 rounded bg-emerald-100 text-emerald-700 text-[10px] font-bold">অনুমোদিত</span>'
            : '<span class="px-1.5 py-0.5 rounded bg-amber-100 text-amber-700 text-[10px] font-bold">পেন্ডিং</span>';

        html += '<div class="flex items-center justify-between gap-2 px-3 py-2.5 bg-white hover:bg-slate-50 border-b border-slate-100 last:border-b-0">'
            + '<label class="flex items-center gap-2.5 min-w-0 cursor-pointer flex-1">'
            + '<input type="checkbox" class="wa-student-cb rounded border-slate-300 text-emerald-600 focus:ring-emerald-500" data-index="' + idx + '" checked onchange="updateWaSelectedCount()">'
            + '<div class="min-w-0">'
            + '<div class="text-xs font-bold text-slate-800 truncate">' + escapeHtml(st.name) + ' ' + statusBadge + '</div>'
            + '<div class="text-[11px] font-mono text-slate-500">' + escapeHtml(st.intl_phone) + '</div>'
            + '</div>'
            + '</label>'
            + '<a href="' + waUrl + '" target="_blank" class="shrink-0 inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg bg-green-50 hover:bg-green-100 text-green-700 border border-green-200 text-[11px] font-bold transition" title="WhatsApp-এ ইনভাইট পাঠান">'
            + '<i class="fa-brands fa-whatsapp"></i> <span>ইনভাইট</span>'
            + '</a>'
            + '</div>';
    });

    listEl.innerHTML = html;
    updateWaSelectedCount();
}

function escapeHtml(str) {
    return String(str || '').replace(/[&<>"']/g, function(m) {
        return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' }[m];
    });
}

function toggleAllWaStudents(checked) {
    document.querySelectorAll('.wa-student-cb').forEach(function(cb) {
        cb.checked = checked;
    });
    updateWaSelectedCount();
}

function updateWaSelectedCount() {
    var checked = document.querySelectorAll('.wa-student-cb:checked').length;
    var el = document.getElementById('waSelectedCount');
    if (el) el.textContent = checked + ' জন সিলেক্টেড';
}

function copySelectedWhatsappNumbers(btn) {
    var numbers = [];
    document.querySelectorAll('.wa-student-cb:checked').forEach(function(cb) {
        var idx = parseInt(cb.getAttribute('data-index'), 10);
        if (waGroupStudents[idx]) {
            numbers.push(waGroupStudents[idx].intl_phone);
        }
    });

    if (!numbers.length) {
        alert('অনুগ্রহ করে অন্তত একজন শিক্ষার্থী সিলেক্ট করুন।');
        return;
    }

    var text = numbers.join('\n');
    if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(text).then(function() {
            var orig = btn.innerHTML;
            btn.innerHTML = '<i class="fa-solid fa-check"></i> <span>' + numbers.length + 'টি নম্বর কপি হয়েছে!</span>';
            setTimeout(function() { btn.innerHTML = orig; }, 2200);
        });
    } else {
        window.prompt('নম্বরগুলো কপি করুন:', text);
    }
}

function saveBatchWhatsappLink() {
    if (!waGroupCurrentBatch) return;
    var input = document.getElementById('waGroupLinkInput');
    var msgEl = document.getElementById('waLinkSaveMsg');
    var link = (input.value || '').trim();

    msgEl.className = 'text-[11px] font-semibold text-slate-500 mt-1';
    msgEl.textContent = 'সংরক্ষণ হচ্ছে...';

    var url = "{{ url('/admin/batches') }}/" + waGroupCurrentBatch.id + "/whatsapp-link";

    fetch(url, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ whatsapp_group_link: link || null })
    })
    .then(function(r) { return r.json().then(function(d) { return { ok: r.ok, data: d }; }); })
    .then(function(res) {
        if (!res.ok || !res.data.success) {
            msgEl.className = 'text-[11px] font-semibold text-rose-600 mt-1';
            msgEl.textContent = (res.data && res.data.message) ? res.data.message : 'সঠিক লিংক দিন।';
            return;
        }
        waGroupCurrentBatch.whatsapp_group_link = res.data.whatsapp_group_link;
        msgEl.className = 'text-[11px] font-semibold text-emerald-700 mt-1';
        msgEl.textContent = res.data.message;
        renderWhatsappStudentsList();
    })
    .catch(function() {
        msgEl.className = 'text-[11px] font-semibold text-rose-600 mt-1';
        msgEl.textContent = 'লিংক সংরক্ষণ করতে সমস্যা হয়েছে।';
    });
}
</script>

<!-- Batch-wise WhatsApp Group Builder Modal -->
<div id="whatsappGroupModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-xs p-3 sm:p-4">
    <div class="bg-white w-full max-w-2xl rounded-2xl shadow-2xl border border-slate-200 overflow-hidden flex flex-col max-h-[92vh]">
        <!-- Modal Header -->
        <div class="bg-gradient-to-r from-green-700 to-emerald-700 px-5 py-4 text-white flex items-center justify-between shrink-0">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-white/15 flex items-center justify-center text-xl">
                    <i class="fa-brands fa-whatsapp"></i>
                </div>
                <div>
                    <h3 class="font-bold text-base sm:text-lg leading-tight">ব্যাচভিত্তিক WhatsApp গ্রুপ তৈরি ও ইনভাইট</h3>
                    <p class="text-[11px] text-emerald-100">ব্যাচের সকল শিক্ষার্থীর নম্বর একসাথে এক্সপোর্ট, কপি ও গ্রুপ লিংক শেয়ার করুন</p>
                </div>
            </div>
            <button type="button" onclick="closeWhatsappGroupModal()" class="text-white/80 hover:text-white p-1.5 rounded-lg transition">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <!-- Modal Body -->
        <div class="p-4 sm:p-5 space-y-4 overflow-y-auto">
            <!-- Batch & Status Selectors -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label for="waBatchSelect" class="block text-xs font-bold text-slate-700 mb-1">ব্যাচ নির্বাচন করুন</label>
                    <select id="waBatchSelect" onchange="loadWhatsappGroupData()"
                            class="w-full px-3 py-2 text-xs sm:text-sm bg-slate-50 border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500 outline-none">
                        @foreach(($batches ?? collect()) as $b)
                            <option value="{{ $b->id }}" {{ (string) ($batchId ?? '') === (string) $b->id ? 'selected' : '' }}>
                                {{ $b->name }} {{ $b->batch_code ? '(' . $b->batch_code . ')' : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="waStatusSelect" class="block text-xs font-bold text-slate-700 mb-1">শিক্ষার্থী ফিল্টার</label>
                    <select id="waStatusSelect" onchange="loadWhatsappGroupData()"
                            class="w-full px-3 py-2 text-xs sm:text-sm bg-slate-50 border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500 outline-none">
                        <option value="completed" selected>শুধু অনুমোদিত (Approved)</option>
                        <option value="all">সকল (Approved + Pending)</option>
                    </select>
                </div>
            </div>

            <!-- 1-Click Actions for Creating Group -->
            <div class="p-3.5 rounded-xl bg-emerald-50/70 border border-emerald-200 space-y-2.5">
                <div class="text-xs font-bold text-emerald-900 flex items-center gap-1.5">
                    <i class="fa-solid fa-wand-magic-sparkles text-emerald-600"></i>
                    <span>দ্রুত WhatsApp গ্রুপ তৈরির সহজ মাধ্যম:</span>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <a id="waContactsCsvBtn" href="#"
                       class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold shadow-xs transition">
                        <i class="fa-solid fa-address-book"></i>
                        <span>Google Contacts CSV ডাউনলোড</span>
                    </a>
                    <button type="button" onclick="copySelectedWhatsappNumbers(this)"
                            class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg bg-white hover:bg-slate-100 text-slate-800 border border-slate-300 text-xs font-bold transition cursor-pointer">
                        <i class="fa-regular fa-copy text-emerald-600"></i>
                        <span>সকল নম্বর কপি করুন</span>
                    </button>
                    <a href="https://web.whatsapp.com/" target="_blank"
                       class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg bg-green-600 hover:bg-green-700 text-white text-xs font-bold transition">
                        <i class="fa-brands fa-whatsapp"></i>
                        <span>WhatsApp Web খুলুন</span>
                    </a>
                </div>
                <p class="text-[11px] text-slate-600 leading-relaxed">
                    টিপস: <strong>Google Contacts CSV</strong> ডাউনলোড করে <a href="https://contacts.google.com" target="_blank" class="text-emerald-700 underline font-semibold">contacts.google.com</a>-এ Import করলে ব্যাচের সব নম্বর একসাথে ফোনে সেভ হয়ে যাবে—তখন WhatsApp-এ New Group খুলে সহজেই সবাইকে অ্যাড করতে পারবেন।
                </p>
            </div>

            <!-- Save Batch WhatsApp Group Invite Link -->
            <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200">
                <label for="waGroupLinkInput" class="block text-xs font-bold text-slate-700 mb-1.5">
                    ব্যাচের WhatsApp গ্রুপ ইনভাইট লিংক (ঐচ্ছিক — সেভ করলে ১ ক্লিকে ইনভাইট পাঠানো যাবে)
                </label>
                <div class="flex flex-col sm:flex-row gap-2">
                    <input type="url" id="waGroupLinkInput" placeholder="https://chat.whatsapp.com/..."
                           class="flex-1 px-3 py-2 text-xs sm:text-sm bg-white border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500 outline-none">
                    <button type="button" onclick="saveBatchWhatsappLink()"
                            class="px-4 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold transition shrink-0 cursor-pointer">
                        লিংক সেভ করুন
                    </button>
                </div>
                <div id="waLinkSaveMsg" class="text-[11px] mt-1"></div>
            </div>

            <!-- Student List Header & Select All -->
            <div>
                <div class="flex items-center justify-between mb-2">
                    <div class="flex items-center gap-2">
                        <span class="text-xs font-bold text-slate-800">ব্যাচের শিক্ষার্থী তালিকা</span>
                        <span id="waStudentCountBadge" class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-bold">0 জন</span>
                        <span id="waSelectedCount" class="text-[11px] text-slate-500 font-medium">0 জন সিলেক্টেড</span>
                    </div>
                    <div class="flex items-center gap-2 text-[11px]">
                        <button type="button" onclick="toggleAllWaStudents(true)" class="text-emerald-700 hover:underline font-semibold cursor-pointer">সব সিলেক্ট</button>
                        <span class="text-slate-300">|</span>
                        <button type="button" onclick="toggleAllWaStudents(false)" class="text-slate-500 hover:underline font-semibold cursor-pointer">সব আনসিলেক্ট</button>
                    </div>
                </div>
                <div id="waStudentsList" class="border border-slate-200 rounded-xl max-h-60 overflow-y-auto divide-y divide-slate-100 bg-white"></div>
            </div>
        </div>
    </div>
</div>
@endpush
@endsection
