@extends('layouts.app')

@section('title', $material->title . ' - কোর্স ম্যাটেরিয়াল | আমার বাংলা একাডেমি')

@section('content')
<div class="min-h-screen bg-slate-900 text-white py-6 sm:py-10">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 space-y-6">

        <!-- Top Navigation / Back button -->
        <div class="flex items-center justify-between">
            <a href="{{ auth()->user()->isAdmin() ? route('admin.live-meetings') : route('student.dashboard') }}"
               class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 text-xs sm:text-sm font-semibold border border-slate-700 transition">
                <i class="fa-solid fa-arrow-left"></i>
                <span>{{ auth()->user()->isAdmin() ? 'লাইভ মিটিং ড্যাশবোর্ডে ফিরুন' : 'স্টুডেন্ট ড্যাশবোর্ডে ফিরুন' }}</span>
            </a>

            @php
                $downloadRoute = auth()->user()->isAdmin()
                    ? route('admin.materials.download', $material->id)
                    : route('student.materials.download', $material->id);
            @endphp

            <a href="{{ $downloadRoute }}"
               class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs sm:text-sm font-bold shadow-md transition">
                <i class="fa-solid fa-download"></i>
                <span>ডাউনলোড করুন ({{ $material->formatted_file_size }})</span>
            </a>
        </div>

        <!-- Document Header Card -->
        <div class="p-5 sm:p-6 rounded-3xl bg-slate-800/90 border border-slate-700/80 shadow-xl space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 rounded-2xl flex items-center justify-center text-2xl shrink-0 {{ $material->is_pdf ? 'bg-red-500/20 text-red-400 border border-red-500/30' : ($material->is_word ? 'bg-blue-500/20 text-blue-400 border border-blue-500/30' : 'bg-amber-500/20 text-amber-400 border border-amber-500/30') }}">
                        <i class="{{ $material->file_icon }}"></i>
                    </div>
                    <div>
                        <div class="flex items-center gap-2 flex-wrap mb-1">
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider font-mono {{ $material->badge_class }}">
                                {{ $material->file_type }}
                            </span>
                            @if($material->liveMeeting)
                                <span class="text-xs text-emerald-400 font-semibold">
                                    {{ $material->liveMeeting->title }}
                                </span>
                            @endif
                            @if($material->batch)
                                <span class="text-[11px] text-slate-400">
                                    ({{ $material->batch->name }})
                                </span>
                            @endif
                        </div>
                        <h1 class="text-lg sm:text-xl font-black text-white">
                            {{ $material->title }}
                        </h1>
                        <p class="text-xs text-slate-400 mt-1">
                            মূল ফাইল: <span class="font-mono text-slate-300">{{ $material->file_name }}</span> • সাইজ: {{ $material->formatted_file_size }}
                            @if($material->created_at)
                                • আপলোড: {{ $material->created_at->format('d M, Y') }}
                            @endif
                        </p>
                    </div>
                </div>

                <div class="shrink-0 flex items-center gap-2">
                    <a href="{{ $downloadRoute }}"
                       class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 text-white font-bold text-xs sm:text-sm shadow-md transition">
                        <i class="fa-solid fa-download"></i>
                        <span>ফাইলটি ডাউনলোড করুন</span>
                    </a>
                </div>
            </div>

            @if($material->description)
                <div class="pt-3 border-t border-slate-700/60 text-xs text-slate-300">
                    <span class="font-bold text-slate-400">নোট/বিবরণ:</span> {{ $material->description }}
                </div>
            @endif
        </div>

        <!-- Embedded Viewer / Direct View Container -->
        <div class="rounded-3xl bg-slate-800/60 border border-slate-700 overflow-hidden shadow-2xl p-4 sm:p-6 space-y-4">
            <div class="flex items-center justify-between text-xs text-slate-300 pb-3 border-b border-slate-700">
                <span class="font-bold flex items-center gap-2">
                    <i class="fa-regular fa-file-lines text-emerald-400"></i>
                    <span>ডকুমেন্ট প্রিভিউ (Document Preview)</span>
                </span>
                <span class="text-[11px] text-slate-400">
                    Office / Google Docs অনলাইন ভিউয়ার
                </span>
            </div>

            @php
                $filePublicUrl = asset('storage/' . $material->file_path);
                $googleViewerUrl = 'https://docs.google.com/viewer?url=' . urlencode($filePublicUrl) . '&embedded=true';
            @endphp

            <!-- Viewer Iframe -->
            <div class="w-full aspect-[4/3] sm:aspect-[16/10] bg-white rounded-2xl overflow-hidden shadow-inner border border-slate-600 relative">
                <iframe src="{{ $googleViewerUrl }}"
                        class="w-full h-full border-0"
                        title="{{ $material->title }}">
                </iframe>
            </div>

            <!-- Helpful notice under viewer -->
            <div class="p-4 rounded-2xl bg-slate-900/80 border border-slate-700/80 text-xs text-slate-300 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
                <div class="flex items-center gap-2.5">
                    <i class="fa-solid fa-circle-info text-amber-400 text-sm shrink-0"></i>
                    <span>প্রিভিউ লোড না হলে বা সরাসরি অফলাইনে পড়তে চাইলে ফাইলটি ডাউনলোড করে নিন।</span>
                </div>
                <a href="{{ $downloadRoute }}"
                   class="shrink-0 inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-emerald-400 font-bold text-xs border border-slate-700 transition">
                    <i class="fa-solid fa-download"></i>
                    <span>ডাউনলোড করুন</span>
                </a>
            </div>
        </div>

    </div>
</div>
@endsection
