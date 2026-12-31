@extends('layouts.admin')

@section('title', $ticket->ticket_number . ' - সাপোর্ট টিকেট')

@section('content')
<div class="max-w-4xl mx-auto space-y-5">

    <div class="flex items-center justify-between gap-3 flex-wrap">
        <a href="{{ route('admin.support.index') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-xs font-bold text-slate-700 hover:bg-slate-50 transition">
            <i class="fa-solid fa-arrow-left"></i> সকল টিকেটে ফিরুন
        </a>

        <form method="POST" action="{{ route('admin.support.status', $ticket->id) }}" class="flex items-center gap-2">
            @csrf
            @method('PATCH')
            <select name="status" onchange="this.form.submit()" class="px-3 py-2 rounded-xl border border-slate-300 bg-white text-xs font-bold">
                <option value="open" {{ $ticket->status === 'open' ? 'selected' : '' }}>খোলা (Open)</option>
                <option value="in_progress" {{ $ticket->status === 'in_progress' ? 'selected' : '' }}>চলমান (In Progress)</option>
                <option value="resolved" {{ $ticket->status === 'resolved' ? 'selected' : '' }}>সমাধানকৃত (Resolved)</option>
                <option value="closed" {{ $ticket->status === 'closed' ? 'selected' : '' }}>বন্ধ (Closed)</option>
            </select>
        </form>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-5">
        <div class="pb-4 border-b border-slate-100">
            <div class="flex items-center gap-2 text-xs text-slate-500 flex-wrap">
                <span class="font-mono font-black text-emerald-700">{{ $ticket->ticket_number }}</span>
                <span>&bull;</span>
                <span class="font-bold text-slate-800">{{ $ticket->name }} ({{ $ticket->phone }})</span>
                <span>&bull;</span>
                <span>{{ $ticket->category_label }}</span>
            </div>
            <h2 class="text-lg sm:text-xl font-black text-slate-900 mt-1">{{ $ticket->subject }}</h2>
        </div>

        <div class="space-y-3">
            @foreach($ticket->replies as $reply)
                <div class="p-4 rounded-2xl {{ $reply->is_admin ? 'bg-emerald-50/80 border border-emerald-200 ml-0 sm:ml-6' : 'bg-slate-50 border border-slate-200 mr-0 sm:mr-6' }}">
                    <div class="flex items-center justify-between gap-2 text-xs mb-1.5">
                        <span class="font-extrabold {{ $reply->is_admin ? 'text-emerald-800' : 'text-slate-800' }}">
                            {{ $reply->is_admin ? 'এডমিন সাপোর্ট' : $ticket->name }}
                        </span>
                        <span class="text-[11px] text-slate-400">{{ $reply->created_at->format('d M, Y h:i A') }}</span>
                    </div>
                    <p class="text-xs sm:text-sm text-slate-700 whitespace-pre-line leading-relaxed">{{ $reply->message }}</p>
                </div>
            @endforeach
        </div>

        <form method="POST" action="{{ route('admin.support.reply', $ticket->id) }}" class="pt-4 border-t border-slate-100 space-y-3">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">এডমিনের উত্তর লিখুন</label>
                <textarea name="message" rows="3" required placeholder="শিক্ষার্থীকে উত্তর লিখুন..."
                          class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-slate-50 text-xs sm:text-sm outline-none focus:ring-2 focus:ring-emerald-500"></textarea>
            </div>
            <div class="flex items-center justify-between gap-3 flex-wrap">
                <select name="status" class="px-3 py-2 rounded-xl border border-slate-300 bg-slate-50 text-xs font-bold">
                    <option value="in_progress" selected>স্ট্যাটাস: চলমান (In Progress)</option>
                    <option value="resolved">স্ট্যাটাস: সমাধানকৃত (Resolved)</option>
                    <option value="closed">স্ট্যাটাস: বন্ধ (Closed)</option>
                </select>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-sm transition cursor-pointer">
                    <i class="fa-solid fa-paper-plane mr-1"></i> উত্তর পাঠান
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
