@extends('layouts.admin')

@section('title', 'হাজিরা শিট: ' . $session->title . ' - আমার বাংলা একাডেমি এডমিন')

@section('content')
@php
    $studentMap = [];
    foreach ($enrollments as $enr) {
        $u = $enr->user;
        $att = $u ? ($attendances[$u->id] ?? null) : null;
        $isPres = $att && $att->isPresent();
        $studentMap[$enr->id] = [
            'enrollmentId' => $enr->id,
            'userId' => $u?->id,
            'isPresent' => (bool) $isPres,
            'joinMethod' => $att?->join_method,
            'attendedAt' => $att?->attended_at ? $att->attended_at->format('h:i A') : '',
            'loading' => false,
        ];
    }
@endphp

<div class="space-y-6" x-data="attendanceSheetManager({
    sessionId: {{ $session->id }},
    totalEnrolled: {{ $totalEnrolled }},
    presentCount: {{ $presentCount }},
    percentage: {{ $percentage }},
    students: {{ Js::from($studentMap) }}
})">

    <!-- Floating Sleek Toast Notification -->
    <div x-show="toast.show"
         x-transition:enter="transform ease-out duration-300 transition"
         x-transition:enter-start="translate-y-2 opacity-0 sm:translate-y-0 sm:translate-x-2"
         x-transition:enter-end="translate-y-0 opacity-100 sm:translate-x-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed top-5 right-5 z-[9999] max-w-sm w-full shadow-2xl rounded-2xl pointer-events-auto border overflow-hidden p-4 flex items-start gap-3"
         :class="toast.type === 'error' ? 'bg-rose-900 text-white border-rose-700' : 'bg-slate-900 text-white border-emerald-500/50'"
         style="display: none;">
        <div class="shrink-0 mt-0.5">
            <template x-if="toast.type === 'error'">
                <i class="fa-solid fa-circle-exclamation text-rose-400 text-lg"></i>
            </template>
            <template x-if="toast.type !== 'error'">
                <i class="fa-solid fa-circle-check text-emerald-400 text-lg"></i>
            </template>
        </div>
        <div class="flex-1">
            <p class="text-xs sm:text-sm font-semibold leading-relaxed" x-text="toast.message"></p>
        </div>
        <button type="button" @click="toast.show = false" class="text-white/60 hover:text-white p-1">
            <i class="fa-solid fa-xmark text-sm"></i>
        </button>
    </div>

    <!-- Header & Navigation -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs text-slate-500 mb-1">
                <a href="{{ route('admin.attendance.index') }}" class="hover:text-emerald-700">হাজিরা ব্যবস্থাপনা</a>
                <span>/</span>
                <span class="text-slate-800 font-semibold">হাজিরা শিট</span>
            </div>
            <h1 class="text-2xl font-bold text-slate-900 flex items-center gap-2.5 flex-wrap">
                <i class="fa-solid fa-clipboard-check text-emerald-600"></i>
                <span>{{ $session->title }}</span>
                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ $session->batch ? 'bg-blue-50 text-blue-700 border border-blue-200' : 'bg-slate-100 text-slate-600 border border-slate-200' }}">
                    {{ $session->batch?->name ?? 'সকল ব্যাচ' }}
                </span>
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">
                তারিখ: <strong>{{ $session->session_date->format('d M, Y') }}</strong> ({{ $session->session_date->isoFormat('dddd') }})
                @if($session->notes) • নোট: {{ $session->notes }} @endif
            </p>
        </div>

        <div class="flex items-center gap-2.5 flex-wrap">
            <a href="{{ route('admin.attendance.index') }}"
               class="inline-flex items-center gap-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs sm:text-sm px-3.5 py-2 rounded-xl border border-slate-300 transition">
                <i class="fa-solid fa-arrow-left"></i>
                <span>সকল সেশন</span>
            </a>

            <button type="button"
                    @click="markAllPresent()"
                    :disabled="isMarkingAll"
                    class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs sm:text-sm px-4 py-2 rounded-xl shadow-xs transition disabled:opacity-50">
                <i class="fa-solid fa-spinner fa-spin" x-show="isMarkingAll" style="display: none;"></i>
                <i class="fa-solid fa-check-double" x-show="!isMarkingAll"></i>
                <span>সকলকে উপস্থিত মার্ক করুন</span>
            </button>
        </div>
    </div>

    <!-- Attendance Summary Mini Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-lg shrink-0">
                <i class="fa-solid fa-users"></i>
            </div>
            <div>
                <div class="text-[11px] font-semibold text-slate-500">মোট তালিকাভুক্ত শিক্ষার্থী</div>
                <div class="text-lg font-black text-slate-900"><span x-text="totalEnrolled + ' জন'">{{ $totalEnrolled }} জন</span></div>
            </div>
        </div>

        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-lg shrink-0">
                <i class="fa-solid fa-user-check"></i>
            </div>
            <div>
                <div class="text-[11px] font-semibold text-slate-500">মোট উপস্থিত</div>
                <div class="text-lg font-black text-emerald-600"><span x-text="presentCount + ' জন'">{{ $presentCount }} জন</span></div>
            </div>
        </div>

        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center text-lg shrink-0">
                <i class="fa-solid fa-user-xmark"></i>
            </div>
            <div>
                <div class="text-[11px] font-semibold text-slate-500">অনুপস্থিত</div>
                <div class="text-lg font-black text-rose-600"><span x-text="absentCount + ' জন'">{{ max(0, $totalEnrolled - $presentCount) }} জন</span></div>
            </div>
        </div>

        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center text-lg shrink-0">
                <i class="fa-solid fa-chart-pie"></i>
            </div>
            <div>
                <div class="text-[11px] font-semibold text-slate-500">উপস্থিতি হার</div>
                <div class="text-lg font-black transition-colors" :class="percentage >= 70 ? 'text-emerald-600' : 'text-amber-600'">
                    <span x-text="percentage + '%'">{{ $percentage }}%</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Student Attendance Sheet Table -->
    <div class="bg-white rounded-3xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="p-4 sm:p-5 border-b border-slate-100 flex items-center justify-between">
            <h2 class="font-bold text-base text-slate-900 flex items-center gap-2">
                <i class="fa-solid fa-table-list text-emerald-600"></i>
                <span>শিক্ষার্থী হাজিরা তালিকা</span>
            </h2>
            <span class="text-xs text-slate-500">
                বাটনে ক্লিক করে পেজ রিলোড ছাড়াই তাৎক্ষণিক উপস্থিতি স্ট্যাটাস পরিবর্তন করুন
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs sm:text-sm">
                <thead>
                    <tr class="bg-slate-50/75 border-b border-slate-200 text-slate-600 font-bold uppercase tracking-wider text-[11px]">
                        <th class="py-2.5 px-3 sm:px-4 w-12 text-center">নং</th>
                        <th class="py-2.5 px-3 sm:px-4">শিক্ষার্থীর নাম ও বিবরণ</th>
                        <th class="py-2.5 px-3 sm:px-4">ফোন নম্বর ও ইমেইল</th>
                        <th class="py-2.5 px-3 sm:px-4 text-center">উপস্থিতি স্ট্যাটাস</th>
                        <th class="py-2.5 px-3 sm:px-4 text-center">যোগদানের মাধ্যম ও সময়</th>
                        <th class="py-2.5 px-3 sm:px-4 text-right">হাজিরা অ্যাকশন</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($enrollments as $idx => $enrollment)
                        @php
                            $user = $enrollment->user;
                            $att = $user ? ($attendances[$user->id] ?? null) : null;
                            $isPresent = $att && $att->isPresent();
                        @endphp
                        <tr class="hover:bg-slate-50/70 transition"
                            :class="students[{{ $enrollment->id }}]?.isPresent ? 'bg-emerald-50/20' : ''">
                            <td class="py-2.5 px-3 sm:px-4 text-center font-bold text-slate-400">
                                {{ $idx + 1 }}
                            </td>
                            <td class="py-2.5 px-3 sm:px-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold shrink-0 transition-colors"
                                         :class="students[{{ $enrollment->id }}]?.isPresent ? 'bg-emerald-600 text-white' : 'bg-slate-200 text-slate-700'">
                                        {{ mb_substr($enrollment->student_name, 0, 1) }}
                                    </div>
                                    <div>
                                        <div class="font-bold text-slate-900">{{ $enrollment->student_name }}</div>
                                        <div class="flex items-center gap-1.5 flex-wrap mt-0.5">
                                            <span class="text-[11px] text-slate-400 font-mono">
                                                ID: {{ $user?->username ?? ('STU-' . $enrollment->id) }}
                                            </span>
                                            @if($enrollment->batch)
                                                <span class="text-[10px] font-bold bg-emerald-50 text-emerald-700 px-1.5 py-0.2 rounded border border-emerald-200">
                                                    {{ $enrollment->batch->name }}
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-2.5 px-3 sm:px-4">
                                <div class="font-mono text-slate-800 font-semibold">{{ $enrollment->student_phone }}</div>
                                <div class="text-[11px] text-slate-400">{{ $enrollment->student_email }}</div>
                            </td>
                            <td class="py-2.5 px-3 sm:px-4 text-center whitespace-nowrap">
                                <span x-show="students[{{ $enrollment->id }}]?.isPresent"
                                      style="{{ $isPresent ? '' : 'display:none;' }}"
                                      class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                    <i class="fa-solid fa-circle-check text-emerald-600"></i>
                                    <span>উপস্থিত (Present)</span>
                                </span>
                                <span x-show="!students[{{ $enrollment->id }}]?.isPresent"
                                      style="{{ $isPresent ? 'display:none;' : '' }}"
                                      class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                                    <i class="fa-solid fa-circle-xmark text-rose-500"></i>
                                    <span>অনুপস্থিত (Absent)</span>
                                </span>
                            </td>
                            <td class="py-2.5 px-3 sm:px-4 text-center whitespace-nowrap">
                                <div x-show="students[{{ $enrollment->id }}]?.isPresent"
                                     style="{{ $isPresent ? '' : 'display:none;' }}">
                                    <div class="text-xs font-medium text-slate-700">
                                        <span x-show="students[{{ $enrollment->id }}]?.joinMethod === 'online_join'" class="text-emerald-700 font-semibold">
                                            <i class="fa-solid fa-globe text-[11px] mr-1"></i>অনলাইনে জয়েন
                                        </span>
                                        <span x-show="students[{{ $enrollment->id }}]?.joinMethod !== 'online_join'" class="text-blue-700 font-semibold">
                                            <i class="fa-solid fa-user-shield text-[11px] mr-1"></i>এডমিন ম্যানুয়াল
                                        </span>
                                    </div>
                                    <div class="text-[10px] text-slate-400 mt-0.5" x-text="students[{{ $enrollment->id }}]?.attendedAt || 'ক্লাস সময়'">
                                        {{ $att?->attended_at ? $att->attended_at->format('h:i A') : 'ক্লাস সময়' }}
                                    </div>
                                </div>
                                <span x-show="!students[{{ $enrollment->id }}]?.isPresent"
                                      style="{{ $isPresent ? 'display:none;' : '' }}"
                                      class="text-slate-400 text-xs">—</span>
                            </td>
                            <td class="py-2.5 px-3 sm:px-4 text-right whitespace-nowrap">
                                <button type="button"
                                        @click="toggleAttendance({{ $enrollment->id }}, {{ $user?->id ?? 'null' }})"
                                        :disabled="students[{{ $enrollment->id }}]?.loading"
                                        :class="students[{{ $enrollment->id }}]?.isPresent ? 'text-rose-700 bg-rose-50 hover:bg-rose-100 border-rose-200' : 'text-emerald-800 bg-emerald-50 hover:bg-emerald-100 border-emerald-300 font-bold'"
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs border transition disabled:opacity-50 {{ $isPresent ? 'text-rose-700 bg-rose-50 hover:bg-rose-100 border-rose-200' : 'text-emerald-800 bg-emerald-50 hover:bg-emerald-100 border-emerald-300 font-bold' }}">
                                    <i class="fa-solid fa-spinner fa-spin text-xs" x-show="students[{{ $enrollment->id }}]?.loading" style="display: none;"></i>
                                    <span x-show="!students[{{ $enrollment->id }}]?.loading">
                                        <span x-show="students[{{ $enrollment->id }}]?.isPresent" style="{{ $isPresent ? '' : 'display:none;' }}" class="inline-flex items-center gap-1">
                                            <i class="fa-solid fa-xmark"></i>
                                            <span>অনুপস্থিত</span>
                                        </span>
                                        <span x-show="!students[{{ $enrollment->id }}]?.isPresent" style="{{ $isPresent ? 'display:none;' : '' }}" class="inline-flex items-center gap-1">
                                            <i class="fa-solid fa-check"></i>
                                            <span>উপস্থিত</span>
                                        </span>
                                    </span>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-8 text-center text-slate-400">
                                কোনো সক্রিয় শিক্ষার্থী পাওয়া যায়নি।
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

<script>
function attendanceSheetManager(config) {
    return {
        sessionId: config.sessionId,
        totalEnrolled: config.totalEnrolled || 0,
        presentCount: config.presentCount || 0,
        absentCount: Math.max(0, (config.totalEnrolled || 0) - (config.presentCount || 0)),
        percentage: config.percentage || 0,
        students: config.students || {},
        isMarkingAll: false,
        toast: {
            show: false,
            message: '',
            type: 'success',
            timeout: null
        },

        showToast(message, type = 'success') {
            this.toast.message = message;
            this.toast.type = type;
            this.toast.show = true;
            if (this.toast.timeout) clearTimeout(this.toast.timeout);
            this.toast.timeout = setTimeout(() => {
                this.toast.show = false;
            }, 3500);
        },

        async toggleAttendance(enrollmentId, userId) {
            const student = this.students[enrollmentId];
            if (!student || student.loading) return;

            student.loading = true;
            try {
                const res = await fetch(`{{ url('/admin/attendance/sessions') }}/${this.sessionId}/toggle`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({
                        enrollment_id: enrollmentId,
                        user_id: userId
                    })
                });

                const data = await res.json();
                if (data.success) {
                    student.isPresent = data.status === 'present';
                    student.joinMethod = data.join_method || 'manual_admin';
                    student.attendedAt = data.status === 'present' ? (data.attended_at || '') : '';

                    this.presentCount = data.present_count;
                    this.absentCount = data.absent_count;
                    this.percentage = data.percentage;

                    this.showToast(data.message || 'উপস্থিতি সফলভাবে আপডেট করা হয়েছে!', 'success');
                } else {
                    this.showToast(data.message || 'আপডেট করতে সমস্যা হয়েছে।', 'error');
                }
            } catch (err) {
                this.showToast('নেটওয়ার্ক ত্রুটি হয়েছে, অনুগ্রহ করে আবার চেষ্টা করুন।', 'error');
            } finally {
                student.loading = false;
            }
        },

        async markAllPresent() {
            if (!confirm('আপনি কি এই সেশনে সকল সক্রিয় শিক্ষার্থীকে উপস্থিত হিসেবে মার্ক করতে চান?')) {
                return;
            }

            this.isMarkingAll = true;
            try {
                const res = await fetch(`{{ url('/admin/attendance/sessions') }}/${this.sessionId}/mark-all-present`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                const data = await res.json();
                if (data.success) {
                    for (const id in this.students) {
                        this.students[id].isPresent = true;
                        this.students[id].joinMethod = 'manual_admin';
                        this.students[id].attendedAt = data.attended_at || '';
                    }

                    this.presentCount = data.present_count;
                    this.absentCount = 0;
                    this.percentage = 100;

                    this.showToast(data.message || 'সকলকে উপস্থিত মার্ক করা হয়েছে!', 'success');
                } else {
                    this.showToast(data.message || 'আপডেট করতে সমস্যা হয়েছে।', 'error');
                }
            } catch (err) {
                this.showToast('নেটওয়ার্ক ত্রুটি হয়েছে, অনুগ্রহ করে আবার চেষ্টা করুন।', 'error');
            } finally {
                this.isMarkingAll = false;
            }
        }
    };
}

document.addEventListener('alpine:init', () => {
    if (window.Alpine) {
        window.Alpine.data('attendanceSheetManager', attendanceSheetManager);
    }
});
</script>
@endsection
