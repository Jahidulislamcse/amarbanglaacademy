@extends('layouts.app')

@section('title', 'সাপোর্ট ডেস্ক ও সহায়তা - আমার বাংলা একাডেমি')

@section('content')
<section class="py-10 sm:py-16 bg-slate-50 min-h-[75vh]">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

        <!-- Header -->
        <div class="text-center max-w-2xl mx-auto space-y-2">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">
                <i class="fa-solid fa-headset"></i> সাপোর্ট ও হেল্প ডেস্ক
            </span>
            <h1 class="text-2xl sm:text-3xl font-black text-slate-900">কীভাবে আপনাকে সাহায্য করতে পারি?</h1>
            <p class="text-xs sm:text-sm text-slate-600">
                ভর্তি, পেমেন্ট, ক্লাস বা সার্টিফিকেট সংক্রান্ত যেকোনো সহায়তার জন্য সাপোর্ট টিকেট খুলুন অথবা আপনার টিকেট নম্বর দিয়ে উত্তর দেখুন।
            </p>
        </div>

        @if(session('success'))
            <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs sm:text-sm font-bold flex items-center gap-2.5 shadow-xs">
                <i class="fa-solid fa-circle-check text-emerald-600 text-lg"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

            <!-- Left: Submit New Support Ticket -->
            <div class="lg:col-span-7 bg-white rounded-3xl border border-slate-200 shadow-sm p-6 sm:p-7 space-y-4">
                <h2 class="text-base sm:text-lg font-extrabold text-slate-900 flex items-center gap-2 pb-3 border-b border-slate-100">
                    <i class="fa-solid fa-ticket text-emerald-600"></i>
                    <span>নতুন সাপোর্ট টিকেট জমা দিন</span>
                </h2>

                <form method="POST" action="{{ route('support.store') }}" class="space-y-4 text-xs sm:text-sm">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">আপনার নাম <span class="text-rose-500">*</span></label>
                            <input type="text" name="name" value="{{ old('name', auth()->user()->name ?? '') }}" required
                                   placeholder="যেমন: মো: রহিম উদ্দিন"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-slate-50 focus:ring-2 focus:ring-emerald-500 outline-none">
                            @error('name') <p class="text-rose-600 text-[11px] mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">মোবাইল নম্বর <span class="text-rose-500">*</span></label>
                            <input type="text" name="phone" value="{{ old('phone', auth()->user()->phone ?? '') }}" required
                                   placeholder="017XXXXXXXX"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-slate-50 focus:ring-2 focus:ring-emerald-500 outline-none font-mono">
                            @error('phone') <p class="text-rose-600 text-[11px] mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">ইমেইল (ঐচ্ছিক)</label>
                            <input type="email" name="email" value="{{ old('email', auth()->user()->email ?? '') }}"
                                   placeholder="example@mail.com"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-slate-50 focus:ring-2 focus:ring-emerald-500 outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">সমস্যার ধরন</label>
                            <select name="category" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-slate-50 focus:ring-2 focus:ring-emerald-500 outline-none font-semibold">
                                <option value="general">সাধারণ জিজ্ঞাসা</option>
                                <option value="payment">পেমেন্ট ও ভর্তি</option>
                                <option value="class">লাইভ ক্লাস ও রেকর্ডিং</option>
                                <option value="certificate">সার্টিফিকেট</option>
                                <option value="technical">টেকনিক্যাল সমস্যা</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">বিষয় <span class="text-rose-500">*</span></label>
                        <input type="text" name="subject" value="{{ old('subject') }}" required
                               placeholder="সংক্ষেপে আপনার সমস্যার বিষয় লিখুন"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-slate-50 focus:ring-2 focus:ring-emerald-500 outline-none">
                        @error('subject') <p class="text-rose-600 text-[11px] mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">বিস্তারিত বার্তা <span class="text-rose-500">*</span></label>
                        <textarea name="message" rows="4" required
                                  placeholder="আপনার সমস্যা বা প্রশ্ন বিস্তারিত লিখুন..."
                                  class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-slate-50 focus:ring-2 focus:ring-emerald-500 outline-none">{{ old('message') }}</textarea>
                        @error('message') <p class="text-rose-600 text-[11px] mt-1">{{ $message }}</p> @enderror
                    </div>

                    <button type="submit"
                            class="w-full py-3 px-5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-sm shadow-md transition flex items-center justify-center gap-2 cursor-pointer">
                        <i class="fa-solid fa-paper-plane"></i>
                        <span>টিকেট জমা দিন</span>
                    </button>
                </form>
            </div>

            <!-- Right: Track Existing Ticket + Direct Helpline -->
            <div class="lg:col-span-5 space-y-5">
                <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-6 space-y-4">
                    <h3 class="text-base font-extrabold text-slate-900 flex items-center gap-2">
                        <i class="fa-solid fa-magnifying-glass text-amber-600"></i>
                        <span>টিকেটের অবস্থা যাচাই করুন</span>
                    </h3>
                    <form method="GET" action="{{ route('support.index') }}" class="space-y-3 text-xs">
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">টিকেট নম্বর</label>
                            <input type="text" name="ticket_number" value="{{ request('ticket_number') }}" required
                                   placeholder="যেমন: SUP-2026-XXXXX"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-slate-50 font-mono uppercase focus:ring-2 focus:ring-emerald-500 outline-none">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">মোবাইল নম্বর (ঐচ্ছিক)</label>
                            <input type="text" name="phone" value="{{ request('phone') }}"
                                   placeholder="017XXXXXXXX"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-slate-50 font-mono focus:ring-2 focus:ring-emerald-500 outline-none">
                        </div>
                        <button type="submit"
                                class="w-full py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs transition cursor-pointer">
                            টিকেট খুঁজুন
                        </button>
                    </form>

                    @if($trackedTicket)
                        <div class="mt-4 pt-4 border-t border-slate-100 space-y-3">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-mono font-black text-xs text-emerald-700">{{ $trackedTicket->ticket_number }}</span>
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">{{ $trackedTicket->status_label }}</span>
                            </div>
                            <div class="font-bold text-sm text-slate-900">{{ $trackedTicket->subject }}</div>
                            <div class="space-y-2 max-h-60 overflow-y-auto">
                                @foreach($trackedTicket->replies as $reply)
                                    <div class="p-3 rounded-xl text-xs {{ $reply->is_admin ? 'bg-emerald-50 border border-emerald-200' : 'bg-slate-50 border border-slate-200' }}">
                                        <div class="font-bold text-[11px] {{ $reply->is_admin ? 'text-emerald-800' : 'text-slate-700' }}">
                                            {{ $reply->is_admin ? 'আমার বাংলা একাডেমি সাপোর্ট' : $trackedTicket->name }}
                                            <span class="text-slate-400 font-normal ml-1">&bull; {{ $reply->created_at->diffForHumans() }}</span>
                                        </div>
                                        <p class="text-slate-700 mt-1 whitespace-pre-line">{{ $reply->message }}</p>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @elseif(request()->filled('ticket_number'))
                        <div class="p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold">
                            প্রদত্ত নম্বর অনুযায়ী কোনো টিকেট পাওয়া যায়নি।
                        </div>
                    @endif
                </div>

                @if(auth()->check() && !auth()->user()->isAdmin())
                    <a href="{{ route('student.support.index') }}"
                       class="block p-4 rounded-2xl bg-emerald-950 text-white text-center font-bold text-xs hover:bg-emerald-900 transition">
                        <i class="fa-solid fa-folder-open mr-1 text-amber-400"></i>
                        আমার সকল সাপোর্ট টিকেট দেখুন (স্টুডেন্ট পোর্টাল)
                    </a>
                @endif
            </div>

        </div>
    </div>
</section>
@endsection
