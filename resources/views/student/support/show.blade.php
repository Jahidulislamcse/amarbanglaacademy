@extends('layouts.student')

@section('title', $ticket->ticket_number . ' - সাপোর্ট টিকেট')

@section('content')
<div class="max-w-4xl mx-auto space-y-5">

    <div class="flex items-center justify-between gap-3 flex-wrap">
        <a href="{{ route('student.support.index') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-xs font-bold text-slate-700 hover:bg-slate-50 transition">
            <i class="fa-solid fa-arrow-left"></i> সকল টিকেটে ফিরুন
        </a>
        <span class="px-3 py-1 rounded-full text-xs font-bold {{ $ticket->status === 'resolved' || $ticket->status === 'closed' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
            {{ $ticket->status_label }}
        </span>
    </div>

    <div class="bg-white rounded-2xl sm:rounded-3xl border border-slate-200 shadow-sm p-5 sm:p-6 space-y-5">
        <div class="pb-4 border-b border-slate-100">
            <div class="flex items-center gap-2 text-xs text-slate-500">
                <span class="font-mono font-black text-emerald-700">{{ $ticket->ticket_number }}</span>
                <span>&bull;</span>
                <span>{{ $ticket->category_label }}</span>
                <span>&bull;</span>
                <span>{{ $ticket->created_at->format('d M, Y h:i A') }}</span>
            </div>
            <h1 class="text-lg sm:text-xl font-black text-slate-900 mt-1">{{ $ticket->subject }}</h1>
        </div>

        <!-- Replies Thread -->
        <div class="space-y-3">
            @foreach($ticket->replies as $reply)
                <div class="p-4 rounded-2xl {{ $reply->is_admin ? 'bg-emerald-50/80 border border-emerald-200 ml-0 sm:ml-6' : 'bg-slate-50 border border-slate-200 mr-0 sm:mr-6' }}">
                    <div class="flex items-center justify-between gap-2 text-xs mb-1.5">
                        <span class="font-extrabold {{ $reply->is_admin ? 'text-emerald-800' : 'text-slate-800' }}">
                            <i class="fa-solid {{ $reply->is_admin ? 'fa-shield-halved text-emerald-600' : 'fa-user text-slate-500' }} mr-1"></i>
                            {{ $reply->is_admin ? 'আমার বাংলা একাডেমি সাপোর্ট' : $ticket->name }}
                        </span>
                        <span class="text-[11px] text-slate-400">{{ $reply->created_at->format('d M, h:i A') }}</span>
                    </div>
                    <p class="text-xs sm:text-sm text-slate-700 whitespace-pre-line leading-relaxed">{{ $reply->message }}</p>
                </div>
            @endforeach
        </div>

        <!-- Reply Form -->
        <form method="POST" action="{{ route('student.support.reply', $ticket->id) }}" class="pt-4 border-t border-slate-100 space-y-3">
            @csrf
            <label class="block text-xs font-bold text-slate-700">নতুন বার্তা লিখুন</label>
            <textarea name="message" rows="3" required placeholder="আপনার উত্তর বা অতিরিক্ত তথ্য লিখুন..."
                      class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-slate-50 text-xs sm:text-sm outline-none focus:ring-2 focus:ring-emerald-500"></textarea>
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-sm transition cursor-pointer">
                <i class="fa-solid fa-reply mr-1"></i> উত্তর পাঠান
            </button>
        </form>
    </div>

</div>
@endsection
