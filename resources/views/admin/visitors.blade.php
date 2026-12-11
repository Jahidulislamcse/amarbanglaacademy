@extends('layouts.admin')

@section('title', 'ওয়েবসাইট ভিজিটর তালিকা ও সময়')

@section('content')
<div class="space-y-6">

    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-1">
        <div>
            <div class="text-xs font-bold text-emerald-600 uppercase tracking-wider flex items-center gap-1.5">
                <i class="fa-solid fa-chart-line"></i>
                <span>লাইভ ওয়েবসাইট অ্যানালিটিক্স</span>
            </div>
            <h2 class="text-xl sm:text-2xl font-black text-slate-900 mt-0.5">
                ওয়েবসাইট ভিজিটর তালিকা ও ভিজিটের সময়
            </h2>
            <p class="text-xs text-slate-500 mt-1">
                কখন, কোন আইপি, কোন ডিভাইস ও ব্রাউজার থেকে কোন পেজ ভিজিট করা হয়েছে তার বিস্তারিত তালিকা।
            </p>
        </div>

        @if($totalVisits > 0)
        <form method="POST" action="{{ route('admin.visitors.clear') }}"
              onsubmit="return confirm('আপনি কি নিশ্চিত যে সকল ভিজিটর লগ মুছে ফেলতে চান?')">
            @csrf
            @method('DELETE')
            <button type="submit"
                    class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 font-bold text-xs transition cursor-pointer">
                <i class="fa-solid fa-trash-can"></i>
                <span>লগ পরিষ্কার করুন</span>
            </button>
        </form>
        @endif
    </div>

    <!-- Summary KPI Stats -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
        <div class="p-4 rounded-2xl bg-white border border-slate-200/80 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-500">মোট ভিজিট (আজ: {{ $todayVisits }})</span>
                <div class="w-8 h-8 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center text-sm">
                    <i class="fa-solid fa-eye"></i>
                </div>
            </div>
            <div class="text-2xl sm:text-3xl font-black text-slate-900 mt-2">
                {{ number_format($totalVisits) }} <span class="text-xs font-normal text-slate-500">বার</span>
            </div>
        </div>

        <div class="p-4 rounded-2xl bg-amber-50/60 border border-amber-200/80 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-amber-800">নতুন ভিজিটর (New)</span>
                <div class="w-8 h-8 rounded-xl bg-amber-500/20 text-amber-700 flex items-center justify-center text-sm">
                    <i class="fa-solid fa-user-plus"></i>
                </div>
            </div>
            <div class="text-2xl sm:text-3xl font-black text-amber-900 mt-2">
                {{ number_format($newVisits) }} <span class="text-xs font-normal text-amber-700">বার</span>
            </div>
        </div>

        <div class="p-4 rounded-2xl bg-emerald-50/60 border border-emerald-200/80 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-emerald-800">নিবন্ধিত ভিজিটর</span>
                <div class="w-8 h-8 rounded-xl bg-emerald-500/20 text-emerald-700 flex items-center justify-center text-sm">
                    <i class="fa-solid fa-user-check"></i>
                </div>
            </div>
            <div class="text-2xl sm:text-3xl font-black text-emerald-900 mt-2">
                {{ number_format($registeredVisits) }} <span class="text-xs font-normal text-emerald-700">বার</span>
            </div>
        </div>

        <div class="p-4 rounded-2xl bg-blue-50/60 border border-blue-200/80 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-blue-800">আজকের ইউনিক IP</span>
                <div class="w-8 h-8 rounded-xl bg-blue-500/20 text-blue-700 flex items-center justify-center text-sm">
                    <i class="fa-solid fa-network-wired"></i>
                </div>
            </div>
            <div class="text-2xl sm:text-3xl font-black text-blue-900 mt-2">
                {{ number_format($uniqueIpsToday) }} <span class="text-xs font-normal text-blue-700">জন</span>
            </div>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="bg-white border border-slate-200/80 rounded-2xl p-4 shadow-xs space-y-3">
        <form method="GET" action="{{ route('admin.visitors.index') }}" class="flex flex-col lg:flex-row items-center justify-between gap-3">
            <div class="flex flex-col sm:flex-row items-center gap-2.5 w-full lg:w-auto flex-wrap">
                <div class="relative w-full sm:w-64">
                    <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                    <input type="text" name="search" value="{{ $search }}"
                           placeholder="নাম, মোবাইল, IP বা পেজ খুঁজুন..."
                           class="w-full pl-9 pr-3 py-2 rounded-xl border border-slate-300 text-xs outline-hidden focus:border-emerald-600 focus:ring-2 focus:ring-emerald-500/20">
                </div>

                <input type="hidden" name="type" value="{{ $type }}">

                <select name="device" onchange="this.form.submit()"
                        class="w-full sm:w-auto px-3.5 py-2 rounded-xl border border-slate-300 text-xs font-bold bg-slate-50 text-slate-800 outline-hidden focus:border-emerald-600">
                    <option value="">সকল ডিভাইস</option>
                    <option value="Mobile" {{ $device === 'Mobile' ? 'selected' : '' }}>Mobile</option>
                    <option value="Desktop" {{ $device === 'Desktop' ? 'selected' : '' }}>Desktop</option>
                    <option value="Tablet" {{ $device === 'Tablet' ? 'selected' : '' }}>Tablet</option>
                    <option value="Bot" {{ $device === 'Bot' ? 'selected' : '' }}>Bot</option>
                </select>

                <input type="date" name="date" value="{{ $date }}" onchange="this.form.submit()"
                       class="w-full sm:w-auto px-3.5 py-2 rounded-xl border border-slate-300 text-xs font-semibold bg-slate-50 text-slate-800 outline-hidden focus:border-emerald-600">

                <button type="submit"
                        class="w-full sm:w-auto px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-white font-bold text-xs transition cursor-pointer">
                    ফিল্টার
                </button>

                @if($search !== '' || $device !== '' || $date !== '' || $type !== 'all')
                    <a href="{{ route('admin.visitors.index') }}" class="text-xs font-bold text-rose-600 hover:text-rose-700 px-2 py-1">
                        রিসেট
                    </a>
                @endif
            </div>

            <!-- Visitor Type Tabs -->
            <div class="flex items-center gap-1 bg-slate-100 p-1 rounded-xl w-full lg:w-auto overflow-x-auto text-xs font-bold">
                <a href="{{ route('admin.visitors.index', ['type' => 'all', 'search' => $search, 'device' => $device, 'date' => $date]) }}"
                   class="px-3 py-1.5 rounded-lg transition whitespace-nowrap {{ $type === 'all' ? 'bg-white text-slate-900 shadow-xs' : 'text-slate-600 hover:text-slate-900' }}">
                    সকল ({{ $totalVisits }})
                </a>
                <a href="{{ route('admin.visitors.index', ['type' => 'new', 'search' => $search, 'device' => $device, 'date' => $date]) }}"
                   class="px-3 py-1.5 rounded-lg transition whitespace-nowrap {{ $type === 'new' ? 'bg-white text-amber-800 shadow-xs' : 'text-slate-600 hover:text-slate-900' }}">
                    নতুন ভিজিটর ({{ $newVisits }})
                </a>
                <a href="{{ route('admin.visitors.index', ['type' => 'registered', 'search' => $search, 'device' => $device, 'date' => $date]) }}"
                   class="px-3 py-1.5 rounded-lg transition whitespace-nowrap {{ $type === 'registered' ? 'bg-white text-emerald-800 shadow-xs' : 'text-slate-600 hover:text-slate-900' }}">
                    নিবন্ধিত ({{ $registeredVisits }})
                </a>
            </div>
        </form>
    </div>

    <!-- Visitors Table -->
    <div class="bg-white border border-slate-200/80 rounded-2xl shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs sm:text-sm">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-600 font-bold uppercase tracking-wider text-[11px]">
                        <th class="py-3 px-4">ভিজিটের তারিখ ও সময়</th>
                        <th class="py-3 px-4">ভিজিটর / IP</th>
                        <th class="py-3 px-4">ভিজিট করা পেজ</th>
                        <th class="py-3 px-4">ডিভাইস ও ব্রাউজার</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($visitors as $v)
                        <tr class="hover:bg-slate-50/80 transition">
                            <!-- Visit Date & Time -->
                            <td class="py-3 px-4 whitespace-nowrap">
                                @php $bdTime = $v->visited_at?->copy()->timezone('Asia/Dhaka'); @endphp
                                <div class="font-extrabold text-slate-900 text-xs sm:text-sm">
                                    {{ $bdTime?->format('d M, Y') }}
                                </div>
                                <div class="text-xs font-mono font-bold text-emerald-700 mt-0.5">
                                    {{ $bdTime?->format('h:i:s A') }}
                                </div>
                                <div class="text-[10px] text-slate-400 mt-0.5">
                                    {{ $bdTime?->diffForHumans() }}
                                </div>
                            </td>

                            <!-- IP & User -->
                            <td class="py-3 px-4">
                                @if($v->user)
                                    <div class="flex items-center gap-1.5 flex-wrap">
                                        <span class="font-extrabold text-slate-900 text-xs sm:text-sm">{{ $v->user->name }}</span>
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                            <i class="fa-solid fa-user-check text-[9px]"></i>
                                            <span>নিবন্ধিত</span>
                                        </span>
                                    </div>
                                    <div class="text-[11px] text-slate-500 font-mono mt-0.5">
                                        {{ $v->user->phone ?? $v->user->email }} &bull; IP: {{ $v->ip_address ?? 'N/A' }}
                                    </div>
                                @else
                                    <div class="flex items-center gap-1.5 flex-wrap">
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800 border border-amber-200">
                                            <i class="fa-solid fa-sparkles text-[9px]"></i>
                                            <span>নতুন ভিজিটর</span>
                                        </span>
                                    </div>
                                    <div class="font-mono font-bold text-slate-700 text-xs mt-0.5">
                                        IP: {{ $v->ip_address ?? 'N/A' }}
                                    </div>
                                @endif
                            </td>

                            <!-- Visited Path / Referer -->
                            <td class="py-3 px-4">
                                <div class="font-mono font-bold text-slate-900 text-xs break-all">
                                    {{ $v->path }}
                                </div>
                                @if($v->referer)
                                    <div class="text-[10px] text-slate-400 truncate max-w-xs mt-0.5" title="{{ $v->referer }}">
                                        সোর্স: {{ $v->referer }}
                                    </div>
                                @endif
                            </td>

                            <!-- Device & Browser -->
                            <td class="py-3 px-4 whitespace-nowrap">
                                <div class="flex items-center gap-1.5 flex-wrap">
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-lg text-[11px] font-bold
                                        {{ $v->device_type === 'Mobile' ? 'bg-amber-50 text-amber-800 border border-amber-200' : ($v->device_type === 'Bot' ? 'bg-rose-50 text-rose-700 border border-rose-200' : 'bg-blue-50 text-blue-800 border border-blue-200') }}">
                                        <i class="fa-solid {{ $v->device_type === 'Mobile' ? 'fa-mobile-screen-button' : ($v->device_type === 'Tablet' ? 'fa-tablet-screen-button' : ($v->device_type === 'Bot' ? 'fa-robot' : 'fa-desktop')) }} text-[10px]"></i>
                                        <span>{{ $v->device_type ?? 'Unknown' }}</span>
                                    </span>
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-lg text-[11px] font-semibold bg-slate-100 text-slate-700">
                                        {{ $v->browser ?? 'Other' }}
                                    </span>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-12 text-center text-slate-400">
                                <i class="fa-solid fa-users-viewfinder text-3xl mb-2 text-slate-300"></i>
                                <div class="font-bold text-sm text-slate-600">এখনো কোনো ভিজিটর রেকর্ড পাওয়া যায়নি</div>
                                <div class="text-xs text-slate-400 mt-1">ওয়েবসাইটের যেকোনো পেজ ভিজিট করলে সময়সহ এখানে স্বয়ংক্রিয়ভাবে যুক্ত হবে।</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($visitors->hasPages())
            <div class="px-4 py-3 border-t border-slate-100 bg-slate-50/50">
                {{ $visitors->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
