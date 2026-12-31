@extends('layouts.student')

@section('title', 'সাপোর্ট টিকেট ও সহায়তা - স্টুডেন্ট পোর্টাল')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h2 class="text-xl sm:text-2xl font-black text-slate-900 flex items-center gap-2">
                <i class="fa-solid fa-headset text-emerald-600"></i>
                <span>স্টুডেন্ট সাপোর্ট ডেস্ক</span>
            </h2>
            <p class="text-xs sm:text-sm text-slate-500 mt-0.5">
                যেকোনো সমস্যা বা জিজ্ঞাসার জন্য টিকেট খুলুন এবং আমাদের টিমের সরাসরি উত্তর পান।
            </p>
        </div>
        <a href="{{ route('student.dashboard') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-xs font-bold text-slate-700 hover:bg-slate-50 transition self-start">
            <i class="fa-solid fa-arrow-left"></i> ড্যাশবোর্ড
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <!-- New Ticket Form -->
        <div class="lg:col-span-5 bg-white rounded-2xl sm:rounded-3xl border border-slate-200 shadow-sm p-5 sm:p-6 space-y-4">
            <h3 class="font-extrabold text-base text-slate-900 pb-3 border-b border-slate-100 flex items-center gap-2">
                <i class="fa-solid fa-plus-circle text-emerald-600"></i>
                <span>নতুন সাপোর্ট টিকেট</span>
            </h3>

            <form method="POST" action="{{ route('student.support.store') }}" class="space-y-3.5 text-xs sm:text-sm">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">বিষয়ের ধরন</label>
                    <select name="category" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-slate-50 font-semibold outline-none focus:ring-2 focus:ring-emerald-500">
                        <option value="class">লাইভ ক্লাস ও রেকর্ডিং</option>
                        <option value="payment">পেমেন্ট ও ভর্তি</option>
                        <option value="certificate">সার্টিফিকেট</option>
                        <option value="technical">টেকনিক্যাল সমস্যা</option>
                        <option value="general">সাধারণ জিজ্ঞাসা</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">বিষয় <span class="text-rose-500">*</span></label>
                    <input type="text" name="subject" value="{{ old('subject') }}" required
                           placeholder="যেমন: জুম ক্লাস লিংকে জয়েন করতে সমস্যা"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-slate-50 outline-none focus:ring-2 focus:ring-emerald-500">
                    @error('subject') <p class="text-rose-600 text-[11px] mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">বিস্তারিত লিখুন <span class="text-rose-500">*</span></label>
                    <textarea name="message" rows="4" required
                              placeholder="আপনার সমস্যার বিস্তারিত বিবরণ..."
                              class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-slate-50 outline-none focus:ring-2 focus:ring-emerald-500">{{ old('message') }}</textarea>
                    @error('message') <p class="text-rose-600 text-[11px] mt-1">{{ $message }}</p> @enderror
                </div>

                <button type="submit"
                        class="w-full py-2.5 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-xs sm:text-sm shadow-md transition cursor-pointer">
                    <i class="fa-solid fa-paper-plane mr-1"></i> টিকেট পাঠান
                </button>
            </form>
        </div>

        <!-- My Tickets List -->
        <div class="lg:col-span-7 bg-white rounded-2xl sm:rounded-3xl border border-slate-200 shadow-sm p-5 sm:p-6 space-y-4">
            <h3 class="font-extrabold text-base text-slate-900 pb-3 border-b border-slate-100 flex items-center justify-between">
                <span>আমার সাপোর্ট টিকেটসমূহ</span>
                <span class="text-xs px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-700">{{ $tickets->count() }}টি</span>
            </h3>

            @forelse($tickets as $t)
                <a href="{{ route('student.support.show', $t->id) }}"
                   class="block p-4 rounded-2xl border border-slate-200 hover:border-emerald-400 hover:bg-emerald-50/20 transition space-y-2">
                    <div class="flex items-center justify-between gap-2 flex-wrap">
                        <div class="flex items-center gap-2">
                            <span class="font-mono font-black text-xs text-emerald-700">{{ $t->ticket_number }}</span>
                            <span class="text-[11px] px-2 py-0.5 rounded-md bg-slate-100 text-slate-600 font-semibold">{{ $t->category_label }}</span>
                        </div>
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold
                            {{ $t->status === 'resolved' || $t->status === 'closed' ? 'bg-emerald-100 text-emerald-800' : ($t->status === 'in_progress' ? 'bg-blue-100 text-blue-800' : 'bg-amber-100 text-amber-800') }}">
                            {{ $t->status_label }}
                        </span>
                    </div>
                    <div class="font-bold text-sm text-slate-900">{{ $t->subject }}</div>
                    <div class="text-[11px] text-slate-500 flex items-center justify-between">
                        <span>মোট বার্তা: {{ $t->replies_count }}টি</span>
                        <span>{{ ($t->last_reply_at ?? $t->created_at)?->diffForHumans() }}</span>
                    </div>
                </a>
            @empty
                <div class="py-10 text-center text-slate-400">
                    <i class="fa-solid fa-ticket text-3xl mb-2 text-slate-300"></i>
                    <div class="font-bold text-sm text-slate-600">আপনার কোনো সাপোর্ট টিকেট নেই</div>
                    <div class="text-xs mt-1">বাম পাশের ফর্ম থেকে যেকোনো সহায়তার জন্য টিকেট খুলতে পারেন।</div>
                </div>
            @endforelse
        </div>

    </div>
</div>
@endsection
