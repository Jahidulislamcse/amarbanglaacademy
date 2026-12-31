@php
    $supportTargetUrl = (auth()->check() && !auth()->user()->isAdmin())
        ? route('student.support.index')
        : route('support.index');
    $floatingPosClass = $posClass ?? 'bottom-20 right-4 sm:bottom-20 sm:right-6';
@endphp

<!-- Floating Support Icon & Quick Help Widget -->
<div id="aba-floating-support" class="fixed {{ $floatingPosClass }} z-40 flex flex-col items-end gap-2.5">
    <!-- Quick Support Popover -->
    <div id="aba-support-popover"
         class="hidden w-72 sm:w-80 bg-white rounded-2xl shadow-2xl border border-slate-200 overflow-hidden transition-all">
        <div class="bg-gradient-to-r from-slate-900 via-emerald-950 to-slate-900 px-4 py-3.5 text-white flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-xl bg-emerald-500/20 border border-emerald-400/30 flex items-center justify-center text-emerald-300">
                    <i class="fa-solid fa-headset text-sm"></i>
                </div>
                <div>
                    <h4 class="text-xs font-extrabold leading-tight">আমার বাংলা একাডেমি সাপোর্ট</h4>
                    <p class="text-[10px] text-emerald-300 font-medium">সকাল ৯:০০ – রাত ১১:০০ টা</p>
                </div>
            </div>
            <button type="button"
                    onclick="document.getElementById('aba-support-popover').classList.add('hidden')"
                    class="text-slate-400 hover:text-white p-1 rounded-lg transition"
                    aria-label="বন্ধ করুন">
                <i class="fa-solid fa-xmark text-sm"></i>
            </button>
        </div>

        <div class="p-3.5 space-y-2 bg-slate-50/70">
            <a href="{{ $supportTargetUrl }}"
               class="flex items-center gap-3 p-2.5 rounded-xl bg-white hover:bg-emerald-50 border border-slate-200 hover:border-emerald-300 transition group">
                <div class="w-9 h-9 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0 group-hover:scale-105 transition-transform">
                    <i class="fa-solid fa-ticket text-sm"></i>
                </div>
                <div class="min-w-0 flex-1">
                    <p class="text-xs font-extrabold text-slate-800">সাপোর্ট টিকেট খুলুন / ট্র্যাক করুন</p>
                    <p class="text-[10px] text-slate-500 truncate">ভর্তি, পেমেন্ট, ক্লাস বা সার্টিফিকেট সহায়তা</p>
                </div>
                <i class="fa-solid fa-chevron-right text-[10px] text-slate-400 group-hover:text-emerald-600"></i>
            </a>

            <a href="https://wa.me/8801332549549" target="_blank"
               class="flex items-center gap-3 p-2.5 rounded-xl bg-white hover:bg-green-50 border border-slate-200 hover:border-green-300 transition group">
                <div class="w-9 h-9 rounded-xl bg-green-100 text-green-700 flex items-center justify-center shrink-0 group-hover:scale-105 transition-transform">
                    <i class="fa-brands fa-whatsapp text-base"></i>
                </div>
                <div class="min-w-0 flex-1">
                    <p class="text-xs font-extrabold text-slate-800">হোয়াটসঅ্যাপ হেল্পলাইন</p>
                    <p class="text-[10px] text-slate-500 font-mono">০১৩৩২-৫৪৯৫৪৯ (সরাসরি মেসেজ)</p>
                </div>
                <i class="fa-solid fa-arrow-up-right-from-square text-[10px] text-slate-400 group-hover:text-green-600"></i>
            </a>

            @guest
                <a href="{{ route('password.request') }}"
                   class="flex items-center gap-3 p-2.5 rounded-xl bg-white hover:bg-amber-50 border border-slate-200 hover:border-amber-300 transition group">
                    <div class="w-9 h-9 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center shrink-0 group-hover:scale-105 transition-transform">
                        <i class="fa-solid fa-key text-sm"></i>
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="text-xs font-extrabold text-slate-800">পাসওয়ার্ড ভুলে গেছেন? (SMS OTP)</p>
                        <p class="text-[10px] text-slate-500 truncate">মোবাইল নম্বরে OTP দিয়ে রিসেট করুন</p>
                    </div>
                    <i class="fa-solid fa-chevron-right text-[10px] text-slate-400 group-hover:text-amber-600"></i>
                </a>
            @endguest
        </div>
    </div>

    <!-- Floating Support Trigger Button -->
    <button type="button"
            onclick="document.getElementById('aba-support-popover').classList.toggle('hidden')"
            class="inline-flex items-center gap-2 px-3.5 py-3 sm:px-4 sm:py-3 rounded-full bg-gradient-to-r from-slate-900 to-emerald-800 hover:from-emerald-800 hover:to-teal-700 text-white font-extrabold text-xs shadow-2xl shadow-slate-900/40 hover:scale-105 transition-all duration-200 border border-emerald-400/40 group"
            title="সাপোর্ট ডেস্ক ও সহায়তা">
        <span class="relative flex h-2.5 w-2.5">
            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-amber-400 opacity-75"></span>
            <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-amber-400"></span>
        </span>
        <i class="fa-solid fa-headset text-base sm:text-lg text-emerald-300 group-hover:scale-110 transition-transform"></i>
        <span class="hidden sm:inline">সাপোর্ট ডেস্ক</span>
    </button>
</div>
