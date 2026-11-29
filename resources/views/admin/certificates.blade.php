@extends('layouts.admin')

@section('title', 'কোর্স সার্টিফিকেট ও সনদপত্র ব্যবস্থাপনা')

@section('content')
<div class="space-y-6" x-data="certificateManager()">

    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-2">
        <div>
            <div class="text-xs font-bold text-emerald-600 uppercase tracking-wider flex items-center gap-1.5">
                <i class="fa-solid fa-award"></i>
                <span>ন্যাশনাল জার্নালিস্ট ক্লাব ও আমার বাংলা একাডেমি</span>
            </div>
            <h2 class="text-xl sm:text-2xl font-black text-slate-900 mt-0.5">
                সার্টিফিকেট ও সনদপত্র প্রদান
            </h2>
            <p class="text-xs text-slate-500 mt-1">
                ৮০% বা তদূর্ধ্ব উপস্থিতি সম্পন্ন শিক্ষার্থীদের সনদপত্র যাচাই, ইস্যু, ভিউ এবং নিয়ন্ত্রণ করুন।
            </p>
        </div>

        <div class="flex items-center gap-2 self-start sm:self-auto">
            <a href="{{ route('certificates.verify') }}" target="_blank"
               class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs shadow-sm transition">
                <i class="fa-solid fa-shield-halved text-emerald-400"></i>
                <span>পাবলিক ভেরিফিকেশন পেজ</span>
            </a>
        </div>
    </div>

    <!-- Summary KPI Stats Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
        <!-- Total Students -->
        <div class="p-4 rounded-2xl bg-white border border-slate-200/80 shadow-xs">
            <div class="flex items-center justify-between text-slate-400">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-500">মোট শিক্ষার্থী</span>
                <div class="w-8 h-8 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center text-sm">
                    <i class="fa-solid fa-users"></i>
                </div>
            </div>
            <div class="text-2xl sm:text-3xl font-black text-slate-900 mt-2">
                {{ $totalStudents }} <span class="text-xs font-normal text-slate-500">জন</span>
            </div>
        </div>

        <!-- Issued Certificates -->
        <div class="p-4 rounded-2xl bg-emerald-50/60 border border-emerald-200/80 shadow-xs">
            <div class="flex items-center justify-between text-emerald-700">
                <span class="text-xs font-bold uppercase tracking-wider text-emerald-800">ইস্যুকৃত সনদ</span>
                <div class="w-8 h-8 rounded-xl bg-emerald-500/20 text-emerald-700 flex items-center justify-center text-sm">
                    <i class="fa-solid fa-circle-check"></i>
                </div>
            </div>
            <div class="text-2xl sm:text-3xl font-black text-emerald-900 mt-2">
                {{ $totalIssued }} <span class="text-xs font-normal text-emerald-700">টি</span>
            </div>
        </div>

        <!-- Eligible without certificate -->
        <div class="p-4 rounded-2xl bg-amber-50/60 border border-amber-200/80 shadow-xs">
            <div class="flex items-center justify-between text-amber-700">
                <span class="text-xs font-bold uppercase tracking-wider text-amber-800">ইস্যুযোগ্য (৮০%+ হাজিরা)</span>
                <div class="w-8 h-8 rounded-xl bg-amber-500/20 text-amber-700 flex items-center justify-center text-sm">
                    <i class="fa-solid fa-hourglass-half"></i>
                </div>
            </div>
            @php
                $eligibleCount = $allEnrollments->filter(fn($e) => $e->is_eligible && (!$e->certificate || $e->certificate->status !== 'issued'))->count();
            @endphp
            <div class="text-2xl sm:text-3xl font-black text-amber-900 mt-2">
                {{ $eligibleCount }} <span class="text-xs font-normal text-amber-700">জন</span>
            </div>
        </div>

        <!-- Revoked Certificates -->
        <div class="p-4 rounded-2xl bg-rose-50/60 border border-rose-200/80 shadow-xs">
            <div class="flex items-center justify-between text-rose-700">
                <span class="text-xs font-bold uppercase tracking-wider text-rose-800">বাতিলকৃত সনদ</span>
                <div class="w-8 h-8 rounded-xl bg-rose-500/20 text-rose-700 flex items-center justify-center text-sm">
                    <i class="fa-solid fa-ban"></i>
                </div>
            </div>
            <div class="text-2xl sm:text-3xl font-black text-rose-900 mt-2">
                {{ $totalRevoked }} <span class="text-xs font-normal text-rose-700">টি</span>
            </div>
        </div>
    </div>

    <!-- Filter Bar & Search -->
    <div class="bg-white border border-slate-200/80 rounded-2xl p-4 shadow-xs space-y-3">
        <form method="GET" action="{{ route('admin.certificates.index') }}" class="flex flex-col md:flex-row items-center justify-between gap-3">
            <input type="hidden" name="tab" value="{{ $tab }}">

            <!-- Left: Batch filter & Search -->
            <div class="flex flex-col sm:flex-row items-center gap-2.5 w-full md:w-auto">
                <select name="batch_id" onchange="this.form.submit()"
                        class="w-full sm:w-auto px-3.5 py-2 rounded-xl border border-slate-300 text-xs font-bold bg-slate-50 text-slate-800 outline-hidden focus:border-emerald-600 focus:ring-2 focus:ring-emerald-500/20">
                    <option value="">সকল ব্যাচ</option>
                    @foreach($batches as $b)
                        <option value="{{ $b->id }}" {{ $selectedBatchId == $b->id ? 'selected' : '' }}>
                            {{ $b->name }}
                        </option>
                    @endforeach
                </select>

                <div class="relative w-full sm:w-72">
                    <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                    <input type="text" name="search" value="{{ $search }}"
                           placeholder="শিক্ষার্থীর নাম, মোবাইল বা সনদ নম্বর..."
                           class="w-full pl-9 pr-3 py-2 rounded-xl border border-slate-300 text-xs outline-hidden focus:border-emerald-600 focus:ring-2 focus:ring-emerald-500/20">
                </div>

                <button type="submit" class="w-full sm:w-auto px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-white font-bold text-xs transition cursor-pointer">
                    ফিল্টার
                </button>

                @if($selectedBatchId || !empty($search) || $tab !== 'all')
                    <a href="{{ route('admin.certificates.index') }}" class="text-xs text-rose-600 hover:text-rose-700 font-bold px-2 py-1">
                        রিসেট
                    </a>
                @endif
            </div>

            <!-- Right: Tab Switcher -->
            <div class="flex items-center gap-1 bg-slate-100 p-1 rounded-xl w-full md:w-auto overflow-x-auto text-xs font-bold">
                <a href="{{ route('admin.certificates.index', ['tab' => 'all', 'batch_id' => $selectedBatchId, 'search' => $search]) }}"
                   class="px-3 py-1.5 rounded-lg transition {{ $tab === 'all' ? 'bg-white text-slate-900 shadow-xs' : 'text-slate-600 hover:text-slate-900' }}">
                    সকল ({{ $allEnrollments->count() }})
                </a>
                <a href="{{ route('admin.certificates.index', ['tab' => 'issued', 'batch_id' => $selectedBatchId, 'search' => $search]) }}"
                   class="px-3 py-1.5 rounded-lg transition {{ $tab === 'issued' ? 'bg-white text-emerald-800 shadow-xs' : 'text-slate-600 hover:text-slate-900' }}">
                    ইস্যুকৃত ({{ $totalIssued }})
                </a>
                <a href="{{ route('admin.certificates.index', ['tab' => 'eligible', 'batch_id' => $selectedBatchId, 'search' => $search]) }}"
                   class="px-3 py-1.5 rounded-lg transition {{ $tab === 'eligible' ? 'bg-white text-amber-800 shadow-xs' : 'text-slate-600 hover:text-slate-900' }}">
                    ইস্যুযোগ্য
                </a>
                <a href="{{ route('admin.certificates.index', ['tab' => 'revoked', 'batch_id' => $selectedBatchId, 'search' => $search]) }}"
                   class="px-3 py-1.5 rounded-lg transition {{ $tab === 'revoked' ? 'bg-white text-rose-800 shadow-xs' : 'text-slate-600 hover:text-slate-900' }}">
                    বাতিলকৃত ({{ $totalRevoked }})
                </a>
            </div>
        </form>
    </div>

    <!-- Students & Certificate Table Card -->
    <div class="bg-white border border-slate-200/80 rounded-2xl shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs sm:text-sm">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-600 font-bold uppercase tracking-wider text-[11px]">
                        <th class="py-3 px-4">শিক্ষার্থীর তথ্য</th>
                        <th class="py-3 px-4">ব্যাচ</th>
                        <th class="py-3 px-4 text-center">উপস্থিতি (হাজিরা)</th>
                        <th class="py-3 px-4 text-center">সার্টিফিকেট স্ট্যাটাস</th>
                        <th class="py-3 px-4 text-right">কার্যক্রম (Actions)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($allEnrollments as $enr)
                        @php
                            $cert = $enr->certificate;
                            $attPct = $enr->attendance_percentage ?? 0;
                            $isEligible = $enr->is_eligible;
                        @endphp
                        <tr class="hover:bg-slate-50/80 transition">
                            <!-- Student info -->
                            <td class="py-3 px-4">
                                <div class="font-bold text-slate-900 text-sm sm:text-base leading-snug">
                                    {{ $enr->student_name }}
                                </div>
                                <div class="text-xs text-slate-500 font-mono mt-0.5">
                                    {{ $enr->student_phone }} &bull; {{ $enr->student_email }}
                                </div>
                            </td>

                            <!-- Batch -->
                            <td class="py-3 px-4 whitespace-nowrap">
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-bold bg-slate-100 text-slate-700 border border-slate-200">
                                    <i class="fa-solid fa-layer-group text-[10px] text-slate-500"></i>
                                    <span>{{ $enr->batch?->name ?? '১ম ব্যাচ' }}</span>
                                </span>
                            </td>

                            <!-- Attendance -->
                            <td class="py-3 px-4 text-center whitespace-nowrap">
                                <div class="inline-flex flex-col items-center">
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-extrabold {{ $attPct >= 80 ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                        <i class="fa-solid {{ $attPct >= 80 ? 'fa-circle-check text-emerald-600' : 'fa-clock text-amber-600' }} text-[10px]"></i>
                                        <span>{{ $attPct }}%</span>
                                    </span>
                                    <span class="text-[10px] text-slate-400 mt-0.5 font-medium">
                                        {{ $enr->present_count }}/{{ $enr->total_sessions }} ক্লাস
                                    </span>
                                </div>
                            </td>

                            <!-- Certificate Status -->
                            <td class="py-3 px-4 text-center whitespace-nowrap">
                                @if($cert && $cert->isIssued())
                                    <div class="inline-flex flex-col items-center gap-0.5">
                                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                            <i class="fa-solid fa-award text-emerald-600 text-xs"></i>
                                            <span>ইস্যুকৃত</span>
                                        </span>
                                        <span class="text-[10px] font-mono font-bold text-slate-600 mt-0.5">
                                            {{ $cert->certificate_number }}
                                        </span>
                                        <span class="text-[9px] text-slate-400">
                                            {{ $cert->issue_date?->format('d M, Y') }}
                                        </span>
                                    </div>
                                @elseif($cert && $cert->isRevoked())
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-bold bg-rose-100 text-rose-800 border border-rose-200">
                                        <i class="fa-solid fa-circle-xmark text-rose-600 text-xs"></i>
                                        <span>বাতিলকৃত (Revoked)</span>
                                    </span>
                                @elseif($isEligible)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-100 text-amber-800 border border-amber-200">
                                        <i class="fa-solid fa-star text-amber-600 text-xs"></i>
                                        <span>ইস্যুযোগ্য (৮০%+)</span>
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-600">
                                        <span>প্রগ্রেসাধীন (<৮০%)</span>
                                    </span>
                                @endif
                            </td>

                            <!-- Actions -->
                            <td class="py-3 px-4 text-right whitespace-nowrap">
                                <div class="flex items-center justify-end gap-1.5">
                                    @if($cert && $cert->isIssued())
                                        <!-- View Certificate -->
                                        <a href="{{ route('certificates.show', $cert->certificate_number) }}" target="_blank"
                                           class="px-2.5 py-1.5 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-700 font-bold text-xs border border-emerald-200 transition"
                                           title="সার্টিফিকেট দেখুন">
                                            <i class="fa-solid fa-eye"></i> দেখুন
                                        </a>

                                        <!-- Verify Link -->
                                        <a href="{{ route('certificates.verify', $cert->certificate_number) }}" target="_blank"
                                           class="px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs border border-slate-200 transition"
                                           title="পাবলিক ভেরিফিকেশন">
                                            <i class="fa-solid fa-shield-check"></i>
                                        </a>

                                        <!-- Edit / Reissue Modal Opener -->
                                        <button type="button"
                                                @click="openIssueModal({{ json_encode([
                                                    'enrollment_id' => $enr->id,
                                                    'student_name' => $cert->student_name,
                                                    'grade_text' => $cert->grade_text,
                                                    'attendance_percentage' => $cert->attendance_percentage,
                                                    'issue_date' => $cert->issue_date?->format('Y-m-d'),
                                                    'notes' => $cert->notes,
                                                    'is_edit' => true,
                                                    'cert_number' => $cert->certificate_number
                                                ]) }})"
                                                class="px-2.5 py-1.5 rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-700 font-bold text-xs border border-amber-200 transition"
                                                title="তথ্য সম্পাদনা">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </button>

                                        <!-- Revoke Action -->
                                        <form method="POST" action="{{ route('admin.certificates.revoke', $cert->id) }}"
                                              onsubmit="return confirm('আপনি কি নিশ্চিত যে এই সার্টিফিকেটটি বাতিল (Revoke) করতে চান?')">
                                            @csrf
                                            <button type="submit"
                                                    class="px-2 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 font-bold text-xs border border-rose-200 transition"
                                                    title="সার্টিফিকেট বাতিল করুন">
                                                <i class="fa-solid fa-ban"></i>
                                            </button>
                                        </form>

                                    @elseif($cert && $cert->isRevoked())
                                        <!-- Reissue Action -->
                                        <form method="POST" action="{{ route('admin.certificates.reissue', $cert->id) }}">
                                            @csrf
                                            <button type="submit"
                                                    class="px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-xs transition">
                                                <i class="fa-solid fa-rotate-left"></i> পুনরায় সক্রিয় করুন
                                            </button>
                                        </form>
                                    @else
                                        <!-- Issue Certificate Button -->
                                        <button type="button"
                                                @click="openIssueModal({{ json_encode([
                                                    'enrollment_id' => $enr->id,
                                                    'student_name' => $enr->student_name,
                                                    'grade_text' => 'কৃতিত্বের সাথে উত্তীর্ণ',
                                                    'attendance_percentage' => $attPct,
                                                    'issue_date' => date('Y-m-d'),
                                                    'notes' => '',
                                                    'is_edit' => false,
                                                    'cert_number' => ''
                                                ]) }})"
                                                class="px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-xs transition flex items-center gap-1.5 cursor-pointer">
                                            <i class="fa-solid fa-award"></i>
                                            <span>সনদ ইস্যু করুন</span>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center text-slate-400">
                                <i class="fa-solid fa-graduation-cap text-3xl mb-2 text-slate-300"></i>
                                <div class="font-bold text-sm text-slate-600">কোনো শিক্ষার্থী বা রেকর্ড পাওয়া যায়নি</div>
                                <div class="text-xs text-slate-400 mt-1">ফিল্টার রিসেট করে পুনরায় অনুসন্ধান করুন।</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- ================= ISSUE / EDIT CERTIFICATE MODAL ================= -->
    <div x-show="modalOpen"
         x-cloak
         class="fixed inset-0 z-50 overflow-y-auto"
         aria-labelledby="modal-title" role="dialog" aria-modal="true">

        <!-- Backdrop -->
        <div class="fixed inset-0 bg-slate-950/75 backdrop-blur-xs transition-opacity"
             @click="modalOpen = false"></div>

        <div class="flex min-h-screen items-center justify-center p-4">
            <div class="relative w-full max-w-lg rounded-3xl bg-white border border-slate-200 p-6 shadow-2xl transition-all"
                 @click.stop>

                <!-- Modal Header -->
                <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                    <div class="flex items-center gap-2.5">
                        <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-800 flex items-center justify-center text-lg">
                            <i class="fa-solid fa-award"></i>
                        </div>
                        <div>
                            <h3 class="text-base sm:text-lg font-black text-slate-900" x-text="form.is_edit ? 'সার্টিফিকেট তথ্য সম্পাদনা' : 'নতুন সার্টিফিকেট ইস্যু করুন'">
                            </h3>
                            <div class="text-xs text-slate-500">ন্যাশনাল জার্নালিস্ট ক্লাব অনুমোদিত সনদ</div>
                        </div>
                    </div>
                    <button type="button" @click="modalOpen = false" class="text-slate-400 hover:text-slate-600 p-1">
                        <i class="fa-solid fa-xmark text-lg"></i>
                    </button>
                </div>

                <!-- Form -->
                <form method="POST" action="{{ route('admin.certificates.issue') }}" class="space-y-4 pt-4">
                    @csrf
                    <input type="hidden" name="enrollment_id" :value="form.enrollment_id">

                    <!-- Student Name -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">
                            শিক্ষার্থীর নাম (সনদে যেভাবে মুদ্রিত হবে) <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" name="student_name" x-model="form.student_name" required
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:border-emerald-600 focus:ring-2 focus:ring-emerald-500/20 font-semibold outline-hidden">
                    </div>

                    <!-- Evaluation / Grade -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">
                                মূল্যায়ন / গ্রেড
                            </label>
                            <select name="grade_text" x-model="form.grade_text"
                                    class="w-full px-3 py-2.5 rounded-xl border border-slate-300 text-xs font-bold focus:border-emerald-600 focus:ring-2 focus:ring-emerald-500/20 outline-hidden">
                                <option value="কৃতিত্বের সাথে উত্তীর্ণ">কৃতিত্বের সাথে উত্তীর্ণ (Distinction)</option>
                                <option value="প্রথম বিভাগ (A+)">প্রথম বিভাগ (A+)</option>
                                <option value="চমৎকার পারফরম্যান্স">চমৎকার পারফরম্যান্স</option>
                                <option value="সফলভাবে সম্পন্ন">সফলভাবে সম্পন্ন (Passed)</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">
                                ক্লাসে উপস্থিতি শতকরা (%)
                            </label>
                            <input type="number" name="attendance_percentage" x-model="form.attendance_percentage" min="0" max="100"
                                   class="w-full px-3 py-2.5 rounded-xl border border-slate-300 text-xs font-bold focus:border-emerald-600 focus:ring-2 focus:ring-emerald-500/20 outline-hidden">
                        </div>
                    </div>

                    <!-- Issue Date -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">
                            ইস্যুর তারিখ (Issue Date)
                        </label>
                        <input type="date" name="issue_date" x-model="form.issue_date" required
                               class="w-full px-3 py-2.5 rounded-xl border border-slate-300 text-xs font-medium focus:border-emerald-600 focus:ring-2 focus:ring-emerald-500/20 outline-hidden">
                    </div>

                    <!-- Administrative Notes -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">
                            প্রশাসনিক নোট (ঐচ্ছিক)
                        </label>
                        <textarea name="notes" x-model="form.notes" rows="2"
                                  placeholder="অতিরিক্ত কোনো মন্তব্য বা ব্যাচ রিমার্কস..."
                                  class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:border-emerald-600 focus:ring-2 focus:ring-emerald-500/20 outline-hidden"></textarea>
                    </div>

                    <!-- Actions -->
                    <div class="flex items-center justify-end gap-2.5 pt-3 border-t border-slate-100">
                        <button type="button" @click="modalOpen = false"
                                class="px-4 py-2.5 rounded-xl border border-slate-300 text-xs font-bold text-slate-700 hover:bg-slate-50 transition">
                            বাতিল
                        </button>
                        <button type="submit"
                                class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-black text-xs shadow-md shadow-emerald-600/30 transition flex items-center gap-1.5 cursor-pointer">
                            <i class="fa-solid fa-award"></i>
                            <span x-text="form.is_edit ? 'আপডেট সংরক্ষণ করুন' : 'সনদ তৈরি ও ইস্যু করুন'"></span>
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>

</div>

<script>
    function certificateManager() {
        return {
            modalOpen: false,
            form: {
                enrollment_id: '',
                student_name: '',
                grade_text: 'কৃতিত্বের সাথে উত্তীর্ণ',
                attendance_percentage: 100,
                issue_date: '{{ date("Y-m-d") }}',
                notes: '',
                is_edit: false,
                cert_number: ''
            },
            openIssueModal(data) {
                this.form = Object.assign({}, this.form, data);
                this.modalOpen = true;
            }
        }
    }
</script>
@endsection
