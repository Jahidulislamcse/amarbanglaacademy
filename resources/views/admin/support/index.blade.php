@extends('layouts.admin')

@section('title', 'সাপোর্ট টিকেট ও হেল্পডেস্ক')

@section('content')
<div class="space-y-6">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <div class="text-xs font-bold text-emerald-600 uppercase tracking-wider flex items-center gap-1.5">
                <i class="fa-solid fa-headset"></i>
                <span>সাপোর্ট সিস্টেম</span>
            </div>
            <h2 class="text-xl sm:text-2xl font-black text-slate-900 mt-0.5">সাপোর্ট টিকেট ও শিক্ষার্থী সহায়তা</h2>
        </div>
        <a href="{{ route('support.index') }}" target="_blank"
           class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold transition self-start">
            <i class="fa-solid fa-arrow-up-right-from-square"></i> পাবলিক সাপোর্ট পেজ
        </a>
    </div>

    <!-- KPI Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
        <div class="p-4 rounded-2xl bg-white border border-slate-200/80 shadow-xs">
            <div class="text-xs font-bold text-slate-500">মোট টিকেট</div>
            <div class="text-2xl font-black text-slate-900 mt-1">{{ $totalTickets }}</div>
        </div>
        <div class="p-4 rounded-2xl bg-amber-50/70 border border-amber-200/80 shadow-xs">
            <div class="text-xs font-bold text-amber-800">খোলা (Open)</div>
            <div class="text-2xl font-black text-amber-900 mt-1">{{ $openTickets }}</div>
        </div>
        <div class="p-4 rounded-2xl bg-blue-50/70 border border-blue-200/80 shadow-xs">
            <div class="text-xs font-bold text-blue-800">চলমান (In Progress)</div>
            <div class="text-2xl font-black text-blue-900 mt-1">{{ $inProgressTickets }}</div>
        </div>
        <div class="p-4 rounded-2xl bg-emerald-50/70 border border-emerald-200/80 shadow-xs">
            <div class="text-xs font-bold text-emerald-800">সমাধানকৃত</div>
            <div class="text-2xl font-black text-emerald-900 mt-1">{{ $resolvedTickets }}</div>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="bg-white border border-slate-200/80 rounded-2xl p-4 shadow-xs">
        <form method="GET" action="{{ route('admin.support.index') }}" class="flex flex-col md:flex-row items-center justify-between gap-3">
            <div class="flex items-center gap-2 w-full md:w-auto">
                <input type="text" name="search" value="{{ $search }}" placeholder="টিকেট নম্বর, নাম, মোবাইল বা বিষয়..."
                       class="w-full md:w-72 px-3.5 py-2 rounded-xl border border-slate-300 text-xs outline-hidden focus:border-emerald-600">
                <input type="hidden" name="status" value="{{ $status }}">
                <button type="submit" class="px-4 py-2 rounded-xl bg-slate-800 text-white text-xs font-bold cursor-pointer">খুঁজুন</button>
            </div>
            <div class="flex items-center gap-1 bg-slate-100 p-1 rounded-xl text-xs font-bold overflow-x-auto w-full md:w-auto">
                @foreach(['all' => 'সকল', 'open' => 'খোলা', 'in_progress' => 'চলমান', 'resolved' => 'সমাধানকৃত', 'closed' => 'বন্ধ'] as $key => $label)
                    <a href="{{ route('admin.support.index', ['status' => $key, 'search' => $search]) }}"
                       class="px-3 py-1.5 rounded-lg whitespace-nowrap {{ $status === $key ? 'bg-white text-slate-900 shadow-xs' : 'text-slate-600 hover:text-slate-900' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>
        </form>
    </div>

    <!-- Tickets Table -->
    <div class="bg-white border border-slate-200/80 rounded-2xl shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs sm:text-sm">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-600 font-bold uppercase text-[11px]">
                        <th class="py-3 px-4">টিকেট আইডি</th>
                        <th class="py-3 px-4">আবেদনকারী</th>
                        <th class="py-3 px-4">বিষয় ও ধরন</th>
                        <th class="py-3 px-4 text-center">স্ট্যাটাস</th>
                        <th class="py-3 px-4 text-right">সময় ও কার্যক্রম</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($tickets as $t)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="py-3 px-4 font-mono font-bold text-emerald-700 whitespace-nowrap">{{ $t->ticket_number }}</td>
                            <td class="py-3 px-4">
                                <div class="font-bold text-slate-900">{{ $t->name }}</div>
                                <div class="text-xs text-slate-500 font-mono">{{ $t->phone }}</div>
                            </td>
                            <td class="py-3 px-4">
                                <div class="font-bold text-slate-900">{{ $t->subject }}</div>
                                <div class="text-[11px] text-slate-500">{{ $t->category_label }} &bull; {{ $t->replies_count }}টি বার্তা</div>
                            </td>
                            <td class="py-3 px-4 text-center whitespace-nowrap">
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold
                                    {{ $t->status === 'resolved' || $t->status === 'closed' ? 'bg-emerald-100 text-emerald-800' : ($t->status === 'in_progress' ? 'bg-blue-100 text-blue-800' : 'bg-amber-100 text-amber-800') }}">
                                    {{ $t->status_label }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-right whitespace-nowrap">
                                <div class="text-[11px] text-slate-400 mb-1">{{ ($t->last_reply_at ?? $t->created_at)?->diffForHumans() }}</div>
                                <a href="{{ route('admin.support.show', $t->id) }}"
                                   class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs transition">
                                    <i class="fa-solid fa-comments"></i> উত্তর দিন
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center text-slate-400">কোনো সাপোর্ট টিকেট পাওয়া যায়নি।</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($tickets->hasPages())
            <div class="px-4 py-3 border-t border-slate-100">{{ $tickets->links() }}</div>
        @endif
    </div>

</div>
@endsection
