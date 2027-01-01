@extends('layouts.app')

@section('title', 'ফ্রি ডেমো ক্লাস রেকর্ডিং - আমার বাংলা একাডেমি')

@section('meta_description', 'আমার বাংলা একাডেমির সাংবাদিকতা, আইন ও উপস্থাপনা কোর্সের আসল লাইভ ক্লাস রেকর্ডিং দেখুন।')

@section('content')

@if(isset($publicRecordings) && $publicRecordings->isNotEmpty())
    @include('partials.public-demo-player', ['showFloatingChip' => false])
@else
    <section class="py-16 sm:py-24 bg-slate-950 text-white min-h-[65vh] flex items-center">
        <div class="max-w-xl mx-auto px-4 text-center space-y-4">
            <div class="w-16 h-16 mx-auto rounded-2xl bg-emerald-500/15 border border-emerald-500/30 flex items-center justify-center text-emerald-300 text-2xl">
                <i class="fa-solid fa-circle-play"></i>
            </div>
            <h1 class="text-2xl sm:text-3xl font-black">ফ্রি ডেমো ক্লাস রেকর্ডিং</h1>
            <p class="text-sm sm:text-base text-slate-300 leading-relaxed">
                এই মুহূর্তে কোনো পাবলিক ডেমো ক্লাস রেকর্ডিং প্রকাশিত নেই। খুব শীঘ্রই নতুন ক্লাস রেকর্ডিং যুক্ত করা হবে।
            </p>
            <div class="pt-2 flex flex-wrap items-center justify-center gap-3">
                <a href="{{ route('home') }}"
                   class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-sm transition">
                    <i class="fa-solid fa-home"></i>
                    <span>হোম পেজে ফিরে যান</span>
                </a>
                <a href="{{ route('support.index') }}"
                   class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 font-bold text-sm border border-slate-700 transition">
                    <i class="fa-solid fa-headset"></i>
                    <span>সাপোর্ট ডেস্ক</span>
                </a>
            </div>
        </div>
    </section>
@endif

@endsection
