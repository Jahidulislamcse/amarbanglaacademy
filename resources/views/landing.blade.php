@extends('layouts.app')

@section('title', 'সাংবাদিকতা, আইন ও উপস্থাপনা - আমার বাংলা একাডেমি ও Journalists Care and Capacity Foundation')

@section('meta_description', 'আমার বাংলা একাডেমী নিয়ে এসেছে ১ মাসের ব্যবহারিক অনলাইন প্রশিক্ষণ কোর্স: সাংবাদিকতা, আইন ও উপস্থাপনা। প্রশিক্ষক: সাংবাদিক নাজীর আহম্মেদ খান, ব্যারিস্টার মেহেদী হাসান ও আরিফুল হক সরকার।')

@section('content')

@php
    $heroBatch = $activeBatch ?? $displayBatch;
    $heroIsOpen = isset($isEnrollmentOpen) ? (bool) $isEnrollmentOpen : (!is_null($activeBatch));
    $heroBatchName = $heroBatch?->name ?? '১ম ব্যাচ';
    $heroStartDate = $heroBatch?->formatted_start_date ?? '৫ নভেম্বর ২০২৬';
    $heroSchedule = $heroBatch?->formatted_schedule ?? 'বৃহস্পতি, শুক্র ও শনি রাত ৯টায়';
    $heroPrice = (int) ($heroBatch?->effective_price ?? $flagshipCourse?->effective_price ?? 1499);
    $heroRegularPrice = (int) ($heroBatch?->effective_regular_price ?? $flagshipCourse?->regular_price ?? 3000);
    $heroDiscountPct = (int) ($heroBatch?->discount_percentage ?? $flagshipCourse?->discount_percentage ?? 0);
    $heroPriceBn = \App\Models\Batch::toBanglaNumber(number_format($heroPrice));
    $heroRegularPriceBn = \App\Models\Batch::toBanglaNumber(number_format($heroRegularPrice));
    $heroDiscountPctBn = \App\Models\Batch::toBanglaNumber($heroDiscountPct);
    $heroSeatLimit = (int) ($heroBatch?->seat_limit ?? 50);
    $heroSeatsRemaining = (int) ($heroBatch?->seats_remaining ?? 0);
    $heroSeatsBooked = (int) ($heroBatch?->seats_booked ?? $heroSeatLimit);
    $heroSeatLimitBn = \App\Models\Batch::toBanglaNumber($heroSeatLimit);
    $heroSeatsRemainingBn = \App\Models\Batch::toBanglaNumber($heroSeatsRemaining);
    $heroSeatsBookedBn = \App\Models\Batch::toBanglaNumber($heroSeatsBooked);
    $heroOfferLabel = $heroBatch?->offer_label ?: ($heroBatchName . '-এর প্রথম ' . $heroSeatLimitBn . ' জনের জন্য:');
    $heroBadgeText = $heroBatch?->discount_badge_text ?: ($heroDiscountPct > 0 ? "{$heroBatchName}-এ {$heroDiscountPctBn}% স্পেশাল ছাড়" : "{$heroBatchName} বিশেষ অফার");

    $countdownTargetIso = $heroBatch?->enrollment_target_iso ?? now()->addDays(3)->setTime(23, 59, 59)->toIso8601String();
    $targetCarbon = \Carbon\Carbon::parse($countdownTargetIso);
    $diff = now()->diff($targetCarbon);
    $isDiffPositive = !$diff->invert && now()->lt($targetCarbon);
    $totalDays = $isDiffPositive ? ($diff->days ?? $diff->d) : 0;
    $initDaysBn = \App\Models\Batch::toBanglaNumber(str_pad((string)$totalDays, 2, '0', STR_PAD_LEFT));
    $initHoursBn = \App\Models\Batch::toBanglaNumber(str_pad((string)($isDiffPositive ? $diff->h : 0), 2, '0', STR_PAD_LEFT));
    $initMinutesBn = \App\Models\Batch::toBanglaNumber(str_pad((string)($isDiffPositive ? $diff->i : 0), 2, '0', STR_PAD_LEFT));
    $initSecondsBn = \App\Models\Batch::toBanglaNumber(str_pad((string)($isDiffPositive ? $diff->s : 0), 2, '0', STR_PAD_LEFT));
@endphp

<!-- Facebook SDK Script for Embedded Reel -->
<div id="fb-root"></div>
<script async defer crossorigin="anonymous" src="https://connect.facebook.net/bn_IN/sdk.js#xfbml=1&version=v20.0"></script>

<!-- ==================== 1. HERO SECTION (MOBILE-FIRST OPTIMIZED) ==================== -->
<section class="relative overflow-hidden bg-gradient-to-b from-slate-950 via-emerald-950 to-slate-950 text-white pt-6 pb-16 sm:pt-14 sm:pb-24">
    <!-- Ambient Glow / Mesh background -->
    <div class="absolute inset-0 opacity-20 pointer-events-none">
        <div class="absolute -top-20 -left-20 w-72 h-72 sm:w-96 sm:h-96 bg-emerald-500 rounded-full blur-3xl"></div>
        <div class="absolute top-1/2 -right-20 w-72 h-72 sm:w-96 sm:h-96 bg-amber-500 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-10 left-1/3 w-64 h-64 bg-teal-400 rounded-full blur-3xl"></div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        
        <!-- Patronage & Management Top Badge (Clean & Responsive) -->
        <div class="text-center mb-5 sm:mb-8">
            <div class="inline-flex flex-col sm:flex-row items-center justify-center gap-1.5 sm:gap-3 px-3.5 sm:px-5 py-2 rounded-2xl sm:rounded-full bg-slate-900/90 border border-emerald-500/40 text-emerald-300 text-xs sm:text-sm font-semibold shadow-md">
                <span class="flex items-center gap-1.5 text-amber-400 font-bold">
                    <i class="fa-solid fa-award"></i> Journalists Care and Capacity Foundation (No: NC26-7RQ30ZJCBB)
                </span>
                <span class="text-slate-600 hidden sm:inline">•</span>
                <span class="flex items-center gap-1.5 text-emerald-300 text-[11px] sm:text-xs">
                    <i class="fa-solid fa-user-tie text-emerald-400"></i> ব্যবস্থাপনায়: সাংবাদিক নাজীর আহম্মেদ খান
                </span>
            </div>
        </div>

        <!-- Hero Content Grid: Balanced for Desktop, Streamlined for Mobile -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">
            
            <!-- Left Info Column -->
            <div class="lg:col-span-7 space-y-4 sm:space-y-6 text-center lg:text-left">
                
                <!-- Pill Badge -->
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-rose-950/90 border border-rose-500/40 text-rose-300 text-xs sm:text-sm font-bold">
                    <span class="w-2 h-2 rounded-full bg-rose-500 animate-pulse"></span>
                    <span>১ মাসের ব্যবহারিক অনলাইন প্রশিক্ষণ কোর্স</span>
                </div>

                <!-- Main Course Heading -->
                <h1 class="text-3xl sm:text-5xl lg:text-6xl font-black tracking-tight leading-tight sm:leading-[1.15] text-white">
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-amber-400 via-emerald-300 to-teal-300">সাংবাদিকতা, আইন</span><br>
                    ও উপস্থাপনা
                </h1>

                <!-- Subtitle / Value proposition -->
                <p class="text-base sm:text-lg lg:text-xl text-slate-200 max-w-2xl mx-auto lg:mx-0 leading-relaxed font-normal">
                    একটি কোর্সেই সাংবাদিকতার তিনটি গুরুত্বপূর্ণ ক্ষেত্র শেখার সুযোগ: <strong class="text-amber-300 font-bold">সাংবাদিকতা</strong>, <strong class="text-emerald-300 font-bold">আইন</strong> এবং ক্যামেরার সামনে <strong class="text-teal-300 font-bold">উপস্থাপনা</strong>। সরাসরি গণমাধ্যম ও সুপ্রিম কোর্টের শীর্ষ বিশেষজ্ঞদের সাথে ৮টি ইন্টারঅ্যাক্টিভ লাইভ ক্লাস।
                </p>

                <!-- MOBILE ONLY: Video appears right here on mobile with EXACT 16:9 width and zero black bars -->
                <div class="block lg:hidden my-5">
                    <div class="w-full max-w-lg mx-auto rounded-2xl bg-slate-900 border border-emerald-500/50 shadow-2xl p-2.5 sm:p-3 ring-1 ring-emerald-500/20">
                        <div class="flex items-center justify-between px-2 pb-2 text-xs">
                            <span class="flex items-center gap-1.5 text-white font-bold text-xs">
                                <span class="w-2 h-2 rounded-full bg-rose-500 animate-ping"></span>
                                <span>কোর্সের ভিডিও বার্তা</span>
                            </span>
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-blue-600/30 text-blue-300 border border-blue-500/40 flex items-center gap-1">
                                <i class="fa-brands fa-facebook"></i> Facebook Reel
                            </span>
                        </div>
                        
                        <!-- Exact Width 16:9 Video Frame (Matches Facebook native 56.2% padding) -->
                        <div class="relative w-full aspect-video rounded-xl overflow-hidden bg-black shadow-inner border border-slate-800">
                            <iframe 
                                src="https://www.facebook.com/plugins/video.php?href=https%3A%2F%2Fwww.facebook.com%2Freel%2F1401194435417527%2F&show_text=false" 
                                class="w-full h-full border-0 absolute inset-0" 
                                scrolling="no" 
                                frameborder="0" 
                                allowfullscreen="true" 
                                allow="autoplay; clipboard-write; encrypted-media; picture-in-picture; web-share">
                            </iframe>
                        </div>

                        <!-- Direct Facebook Reel Button -->
                        <div class="mt-2.5">
                            <a href="https://www.facebook.com/reel/1401194435417527" target="_blank" rel="noopener noreferrer" 
                               class="w-full py-2.5 px-3 rounded-xl bg-blue-600 hover:bg-blue-500 text-white text-xs font-bold flex items-center justify-center gap-2 shadow transition">
                                <i class="fa-brands fa-facebook text-sm"></i>
                                <span>ফেসবুকে রিল ভিডিওটি দেখুন</span>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Key Specs Grid -->
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-2 sm:gap-3 text-left pt-1">
                    <div class="p-3 rounded-xl bg-slate-900/80 border border-slate-800">
                        <span class="text-[11px] text-slate-400 block"><i class="fa-solid fa-calendar-day text-amber-400 mr-1"></i> {{ $heroBatchName }} শুরু:</span>
                        <strong class="text-xs sm:text-sm text-white">{{ $heroStartDate }}</strong>
                    </div>
                    <div class="p-3 rounded-xl bg-slate-900/80 border border-slate-800">
                        <span class="text-[11px] text-slate-400 block"><i class="fa-solid fa-clock text-emerald-400 mr-1"></i> ক্লাসের সময়:</span>
                        <strong class="text-xs sm:text-sm text-white">{{ $heroSchedule }}</strong>
                    </div>
                    <div class="p-3 rounded-xl bg-slate-900/80 border border-slate-800 col-span-2 sm:col-span-1">
                        <span class="text-[11px] text-slate-400 block"><i class="fa-solid fa-layer-group text-teal-400 mr-1"></i> মোট ক্লাস:</span>
                        <strong class="text-xs sm:text-sm text-white">৮টি মডিউল (১ মাস)</strong>
                    </div>
                </div>

                <!-- Special Discount Banner OR Enrollment Closed Notice -->
                @if($heroIsOpen)
                    <div class="p-4 sm:p-6 rounded-2xl bg-gradient-to-br from-amber-950 via-slate-900 to-emerald-950 border-2 border-amber-400/80 shadow-2xl shadow-amber-500/15 ring-1 ring-amber-400/30 relative overflow-hidden">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-center sm:text-left">
                            <div class="space-y-1.5">
                                <div class="flex items-center justify-center sm:justify-start gap-2 flex-wrap">
                                    <span class="px-3 py-1 rounded-full text-xs font-black bg-gradient-to-r from-rose-600 to-amber-500 text-white uppercase tracking-wider shadow-md">
                                        <i class="fa-solid fa-fire mr-1"></i> {{ $heroBadgeText }}
                                    </span>
                                    @if($heroDiscountPct > 0)
                                        <span class="text-xs font-extrabold text-emerald-300 bg-emerald-900/90 border border-emerald-500/40 px-2.5 py-0.5 rounded-full">মোট {{ $heroDiscountPctBn }}% ছাড়</span>
                                    @endif
                                </div>

                                <div class="flex items-baseline justify-center sm:justify-start gap-3 pt-1 flex-wrap">
                                    <span class="text-3xl sm:text-5xl font-black text-amber-400 drop-shadow">মাত্র ৳{{ $heroPriceBn }}</span>
                                    @if($heroRegularPrice > $heroPrice)
                                        <span class="text-sm sm:text-base text-slate-300 line-through">নিয়মিত ফি: ৳{{ $heroRegularPriceBn }}</span>
                                    @endif
                                </div>

                                <p class="text-xs sm:text-sm text-amber-200 font-semibold">
                                    <i class="fa-solid fa-bolt text-amber-400 mr-1"></i>
                                    {{ $heroOfferLabel }} — বিশেষ ডিসকাউন্টে কোর্স ফি মাত্র ৳{{ $heroPriceBn }} টাকা!
                                </p>
                            </div>
                        </div>

                        <!-- Live Enrollment Countdown Timer -->
                        <div x-data="batchCountdown('{{ $countdownTargetIso }}')" 
                             class="mt-3.5 pt-3.5 border-t border-amber-500/25 flex flex-col sm:flex-row items-center justify-between gap-2.5 sm:gap-4">
                            <div class="flex items-center gap-2 text-xs font-bold text-amber-300 text-center sm:text-left">
                                <span class="relative flex h-2 w-2">
                                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-rose-400 opacity-75"></span>
                                    <span class="relative inline-flex rounded-full h-2 w-2 bg-rose-500"></span>
                                </span>
                                <span>{{ $heroBatchName }} ভর্তি শেষ হতে বাকি:</span>
                            </div>
                            <div class="flex items-center gap-1.5 sm:gap-2">
                                <div class="flex flex-col items-center justify-center min-w-[46px] sm:min-w-[52px] py-1 px-1 bg-slate-950/80 border border-amber-500/30 rounded-xl shadow-inner text-center">
                                    <span class="text-sm sm:text-base font-black text-white font-mono leading-tight tracking-wider" x-text="days">{{ $initDaysBn }}</span>
                                    <span class="text-[9px] sm:text-[10px] text-amber-300/80 font-medium">দিন</span>
                                </div>
                                <span class="text-amber-400 font-bold text-xs">:</span>
                                <div class="flex flex-col items-center justify-center min-w-[46px] sm:min-w-[52px] py-1 px-1 bg-slate-950/80 border border-amber-500/30 rounded-xl shadow-inner text-center">
                                    <span class="text-sm sm:text-base font-black text-white font-mono leading-tight tracking-wider" x-text="hours">{{ $initHoursBn }}</span>
                                    <span class="text-[9px] sm:text-[10px] text-amber-300/80 font-medium">ঘণ্টা</span>
                                </div>
                                <span class="text-amber-400 font-bold text-xs">:</span>
                                <div class="flex flex-col items-center justify-center min-w-[46px] sm:min-w-[52px] py-1 px-1 bg-slate-950/80 border border-amber-500/30 rounded-xl shadow-inner text-center">
                                    <span class="text-sm sm:text-base font-black text-white font-mono leading-tight tracking-wider" x-text="minutes">{{ $initMinutesBn }}</span>
                                    <span class="text-[9px] sm:text-[10px] text-amber-300/80 font-medium">মিনিট</span>
                                </div>
                                <span class="text-amber-400 font-bold text-xs">:</span>
                                <div class="flex flex-col items-center justify-center min-w-[46px] sm:min-w-[52px] py-1 px-1 bg-slate-950/80 border border-amber-500/30 rounded-xl shadow-inner text-center">
                                    <span class="text-sm sm:text-base font-black text-amber-400 font-mono leading-tight tracking-wider" x-text="seconds">{{ $initSecondsBn }}</span>
                                    <span class="text-[9px] sm:text-[10px] text-amber-300/80 font-medium">সেকেন্ড</span>
                                </div>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="p-4 sm:p-5 rounded-2xl bg-gradient-to-r from-rose-950/90 via-slate-900 to-slate-950 border-2 border-rose-500/50 shadow-xl flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-center sm:text-left">
                        <div>
                            <div class="flex items-center justify-center sm:justify-start gap-2 flex-wrap">
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded text-[11px] font-black bg-rose-600 text-white uppercase tracking-wider">
                                    <i class="fa-solid fa-lock text-[10px]"></i> ভর্তি বন্ধ
                                </span>
                                <span class="text-xs text-rose-200 font-semibold">{{ $heroBatchName }} — অনলাইন ভর্তি সম্পন্ন</span>
                            </div>
                            <div class="text-lg sm:text-xl font-black text-white mt-1.5">
                                বর্তমানে {{ $heroBatchName }}-এর অনলাইন ভর্তি বন্ধ রয়েছে
                            </div>
                            <p class="text-xs text-slate-300 mt-1">
                                পরবর্তী ব্যাচের সময়সূচি ও আসন বুকিংয়ের তথ্যের জন্য আমাদের WhatsApp-এ যোগাযোগ করুন।
                            </p>
                        </div>
                        <div class="flex-shrink-0">
                            <span class="inline-flex items-center gap-1.5 text-[11px] text-amber-300 font-semibold bg-slate-800/90 px-3 py-1.5 rounded-xl border border-slate-700">
                                <i class="fa-regular fa-clock"></i> নির্ধারিত ফি: ৳{{ $heroPriceBn }}
                            </span>
                        </div>
                    </div>
                @endif

                <!-- Primary Action CTA Buttons -->
                <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-3 pt-2">
                    @if($heroIsOpen)
                        <a href="{{ route('courses.checkout', $flagshipCourse->slug) }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-2.5 px-7 py-3.5 sm:py-4 rounded-xl bg-gradient-to-r from-emerald-500 via-teal-500 to-emerald-600 hover:from-emerald-600 hover:to-teal-700 text-white font-extrabold text-sm sm:text-base shadow-xl shadow-emerald-600/30 hover:scale-[1.02] transition-all duration-200">
                            <i class="fa-solid fa-credit-card"></i>
                            <span>ভর্তি নিশ্চিত করুন (মাত্র ৳{{ $heroPriceBn }} টাকা)</span>
                        </a>
                    @else
                        <a href="https://wa.me/8801332549549?text={{ urlencode('আসসালামু আলাইকুম, আমি আমার বাংলা একাডেমীর পরবর্তী ব্যাচে ভর্তি হতে আগ্রহী।') }}" target="_blank" class="w-full sm:w-auto inline-flex items-center justify-center gap-2.5 px-7 py-3.5 sm:py-4 rounded-xl bg-gradient-to-r from-emerald-600 to-teal-700 hover:from-emerald-700 hover:to-teal-800 text-white font-extrabold text-sm sm:text-base shadow-xl shadow-emerald-600/20 transition-all duration-200">
                            <i class="fa-brands fa-whatsapp text-lg"></i>
                            <span>পরবর্তী ব্যাচের তথ্য নিন (WhatsApp)</span>
                        </a>
                    @endif
                    <a href="#course-curriculum" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3.5 sm:py-4 rounded-xl bg-slate-900 hover:bg-slate-800 border border-slate-700 text-slate-200 font-bold text-sm transition duration-200">
                        <i class="fa-solid fa-list-check text-amber-400"></i>
                        <span>৮টি মডিউল কারিকুলাম</span>
                    </a>
                </div>

                <!-- 3 Trainers Mini Preview -->
                <div class="pt-3 border-t border-slate-800/80 flex flex-wrap items-center justify-center lg:justify-start gap-3 text-xs text-slate-300">
                    <span class="font-bold text-amber-400 uppercase text-[11px]">প্রশিক্ষকবৃন্দ:</span>
                    <span class="flex items-center gap-1.5">
                        <img src="{{ asset('images/instructors/nazir-ahmed-khan.jpg') }}" alt="নাজীর আহম্মেদ খান" class="w-5 h-5 rounded-full object-cover border border-emerald-400">
                        <span>সাংবাদিক নাজীর আহম্মেদ খান</span>
                    </span>
                    <span class="flex items-center gap-1.5">
                        <img src="{{ asset('images/instructors/mehedi-hasan.jpg') }}" alt="ব্যারিস্টার মেহেদী হাসান" class="w-5 h-5 rounded-full object-cover border border-teal-400">
                        <span>ব্যারিস্টার মেহেদী হাসান</span>
                    </span>
                    <span class="flex items-center gap-1.5">
                        <img src="{{ asset('images/instructors/arif-sarkar.jpg') }}" alt="আরিফুল হক সরকার" class="w-5 h-5 rounded-full object-cover border border-rose-400">
                        <span>আরিফুল হক সরকার</span>
                    </span>
                </div>

            </div>

            <!-- Right Column: DESKTOP VIDEO SHOWCASE & COMPLEMENTARY HIGHLIGHTS (Perfect Vertical Alignment) -->
            <div class="hidden lg:block lg:col-span-5 space-y-3">
                
                <!-- Upper Portion: Batch Seat Counter & Live Urgency -->
                @if($heroIsOpen)
                    <div class="p-3.5 rounded-2xl bg-slate-900/90 border border-amber-500/50 shadow-lg space-y-2 text-xs" x-data="batchCountdown('{{ $countdownTargetIso }}')">
                        <div class="flex items-center justify-between gap-3">
                            <div class="flex items-center gap-2">
                                <span class="relative flex h-2.5 w-2.5">
                                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-rose-400 opacity-75"></span>
                                    <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-rose-500"></span>
                                </span>
                                <span class="text-amber-300 font-bold">{{ $heroBatchName }}-এ অনলাইন ভর্তি চলছে!</span>
                            </div>
                        </div>
                        <div class="flex items-center justify-between pt-2 border-t border-slate-800 text-[11px] text-slate-300">
                            <span class="text-amber-400 font-medium flex items-center gap-1.5">
                                <i class="fa-regular fa-clock"></i> ভর্তি বন্ধ হতে বাকি:
                            </span>
                            <div class="flex items-center gap-1 font-mono text-white font-bold text-xs bg-slate-950/80 px-2 py-0.5 rounded-md border border-amber-500/20">
                                <span x-text="days">{{ $initDaysBn }}</span><span class="text-slate-500 text-[10px]">d</span>
                                <span class="text-amber-400">:</span>
                                <span x-text="hours">{{ $initHoursBn }}</span><span class="text-slate-500 text-[10px]">h</span>
                                <span class="text-amber-400">:</span>
                                <span x-text="minutes">{{ $initMinutesBn }}</span><span class="text-slate-500 text-[10px]">m</span>
                                <span class="text-amber-400">:</span>
                                <span class="text-amber-400" x-text="seconds">{{ $initSecondsBn }}</span><span class="text-slate-500 text-[10px]">s</span>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="p-3.5 rounded-2xl bg-slate-900/90 border border-rose-500/50 shadow-lg flex items-center justify-between gap-3 text-xs">
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-rose-500"></span>
                            <span class="text-rose-300 font-bold">{{ $heroBatchName }} — অনলাইন ভর্তি বন্ধ রয়েছে</span>
                        </div>
                        <span class="px-2 py-0.5 rounded-md bg-rose-950/90 text-rose-300 text-[11px] font-bold border border-rose-800">
                            ভর্তি বন্ধ
                        </span>
                    </div>
                @endif

                <!-- Middle Portion: Video Player Card (Exact 16:9 Aspect Ratio) -->
                <div class="relative w-full rounded-2xl bg-slate-900 border-2 border-emerald-500/50 p-3 shadow-2xl ring-1 ring-emerald-500/30 space-y-2.5">
                    
                    <!-- Header Bar inside Video Frame -->
                    <div class="flex items-center justify-between px-1 text-xs">
                        <div class="flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-rose-500"></span>
                            <span class="text-xs font-bold text-white tracking-wide">কোর্সের অফিশিয়াল ভিডিও বার্তা</span>
                        </div>
                        <span class="text-[10px] text-amber-400 font-mono bg-amber-950/80 px-2 py-0.5 rounded border border-amber-800 flex items-center gap-1">
                            <i class="fa-brands fa-facebook"></i> Reel
                        </span>
                    </div>

                    <!-- Embedded Facebook Reel / Video Player (Exact 16:9 Aspect Ratio) -->
                    <div class="relative w-full aspect-video rounded-xl overflow-hidden bg-black shadow-inner border border-slate-800">
                        <iframe 
                            src="https://www.facebook.com/plugins/video.php?href=https%3A%2F%2Fwww.facebook.com%2Freel%2F1401194435417527%2F&show_text=false" 
                            class="w-full h-full border-0 absolute inset-0" 
                            scrolling="no" 
                            frameborder="0" 
                            allowfullscreen="true" 
                            allow="autoplay; clipboard-write; encrypted-media; picture-in-picture; web-share">
                        </iframe>
                    </div>

                    <!-- Action Bar below video -->
                    <div>
                        <a href="https://www.facebook.com/reel/1401194435417527" target="_blank" rel="noopener noreferrer" 
                           class="w-full py-2.5 px-3 rounded-xl bg-blue-600 hover:bg-blue-500 text-white text-xs font-bold flex items-center justify-center gap-2 shadow transition">
                            <i class="fa-brands fa-facebook text-base"></i>
                            <span>ফেসবুকে রিল ভিডিওটি দেখুন</span>
                        </a>
                    </div>

                </div>

                <!-- Lower Portion: Key Course Highlights & Quick Enroll -->
                <div class="p-4 rounded-2xl bg-slate-900/90 border border-slate-800 shadow-xl space-y-3 text-xs">
                    <div class="grid grid-cols-2 gap-2 text-slate-300 text-[11px]">
                        <div class="flex items-center gap-2 p-2 rounded-xl bg-slate-800/80 border border-slate-700/60">
                            <i class="fa-solid fa-video text-rose-400 text-xs"></i>
                            <span class="font-medium">৮টি লাইভ ক্লাস</span>
                        </div>
                        <div class="flex items-center gap-2 p-2 rounded-xl bg-slate-800/80 border border-slate-700/60">
                            <i class="fa-solid fa-award text-amber-400 text-xs"></i>
                            <span class="font-medium">অফিশিয়াল সার্টিফিকেট</span>
                        </div>
                        <div class="flex items-center gap-2 p-2 rounded-xl bg-slate-800/80 border border-slate-700/60">
                            <i class="fa-solid fa-headset text-emerald-400 text-xs"></i>
                            <span class="font-medium">২৪/৭ সাপোর্ট গ্রুপ</span>
                        </div>
                        <div class="flex items-center gap-2 p-2 rounded-xl bg-slate-800/80 border border-slate-700/60">
                            <i class="fa-solid fa-play-circle text-teal-400 text-xs"></i>
                            <span class="font-medium">ক্লাস রেকর্ডিং প্রদান</span>
                        </div>
                    </div>

                    <div class="pt-2 flex items-center justify-between border-t border-slate-800 text-[11px]">
                        <span class="text-slate-400">পেমেন্ট মেথড:</span>
                        <span class="font-bold text-amber-300 flex items-center gap-1.5">
                            <span class="text-pink-400">বিকাশ</span> • <span class="text-orange-400">নগদ</span> • <span class="text-purple-400">রকেট</span>
                        </span>
                    </div>

                    @if($heroIsOpen)
                        <a href="{{ route('courses.checkout', $flagshipCourse->slug) }}" 
                           class="w-full py-3 rounded-xl bg-gradient-to-r from-emerald-500 to-teal-600 hover:from-emerald-600 hover:to-teal-700 text-white font-extrabold text-xs sm:text-sm flex items-center justify-center gap-2 shadow-lg shadow-emerald-600/30 transition hover:scale-[1.01]">
                            <i class="fa-solid fa-lock text-xs"></i>
                            <span>অনলাইনে ভর্তি নিশ্চিত করুন (৳{{ $heroPriceBn }})</span>
                            <i class="fa-solid fa-arrow-right text-xs"></i>
                        </a>
                    @else
                        <div class="w-full py-3 px-4 rounded-xl bg-slate-800/90 border border-rose-500/40 text-rose-200 font-bold text-xs sm:text-sm flex items-center justify-center gap-2">
                            <i class="fa-solid fa-lock text-rose-400 text-xs"></i>
                            <span>বর্তমানে অনলাইন ভর্তি বন্ধ রয়েছে</span>
                        </div>
                    @endif
                </div>

            </div>

        </div>
    </div>
</section>

@if(isset($publicRecordings) && $publicRecordings->isNotEmpty())
<!-- ==================== PUBLIC DEMO CLASS RECORDINGS (FIRST BELOW HERO BANNER) ==================== -->
@php
    $publicRecItems = $publicRecordings->map(function ($rec) {
        $embed = $rec->embed_info;
        return [
            'id' => $rec->id,
            'title' => $rec->title,
            'batch_name' => $rec->batch?->name ?? 'অফিশিয়াল ব্যাচ',
            'duration' => $rec->recording_duration ?? '',
            'notes' => $rec->recording_notes ?? '',
            'date' => $rec->starts_at ? $rec->starts_at->format('d M, Y') : '',
            'type' => $embed['type'],
            'embed_url' => $embed['embed_url'],
            'raw_url' => $embed['type'] === 'link' ? $rec->recording_url : null,
        ];
    })->values();
@endphp
<section id="public-class-recordings" class="py-10 sm:py-14 bg-slate-950 text-white border-y border-slate-800"
         x-data='publicDemoPlayer({!! json_encode($publicRecItems, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_APOS | JSON_HEX_QUOT) !!})'>
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-6 sm:mb-8 space-y-2">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-extrabold bg-emerald-500/15 text-emerald-300 border border-emerald-500/30">
                <i class="fa-solid fa-circle-play"></i> ফ্রি ডেমো ক্লাস রেকর্ডিং
            </span>
            <h2 class="text-2xl sm:text-3xl font-black text-white">
                আমাদের লাইভ ক্লাস কেমন হয়? সরাসরি দেখুন
            </h2>
            <p class="text-sm sm:text-base text-slate-300">
                ভর্তির আগেই আমাদের আসল ক্লাস রেকর্ডিং দেখে প্রশিক্ষণ মান ও উপস্থাপনা সম্পর্কে নিশ্চিত হোন।
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <!-- Active Video Player (100% Privacy-shielded: zero channel name, zero copy-link, zero YouTube logo) -->
            <div class="lg:col-span-8 bg-slate-900 rounded-2xl border border-slate-800 p-3 sm:p-4 shadow-2xl space-y-3">
                <div x-ref="playerWrapper"
                     class="relative w-full rounded-xl overflow-hidden bg-black border border-slate-800 select-none flex flex-col"
                     oncontextmenu="return false;">

                    <!-- Branded Top Bar (always hides any top iframe title/channel overlay) -->
                    <div class="bg-slate-950 px-3.5 py-2 flex items-center justify-between border-b border-slate-800/80 z-20">
                        <div class="flex items-center gap-2 min-w-0">
                            <span class="w-2 h-2 rounded-full bg-emerald-400 shrink-0"></span>
                            <span class="text-xs font-extrabold text-white truncate" x-text="current ? current.title : ''"></span>
                        </div>
                        <span class="text-[10px] font-bold text-emerald-300 bg-emerald-950 border border-emerald-700/60 px-2 py-0.5 rounded-full shrink-0">
                            আমার বাংলা একাডেমি
                        </span>
                    </div>

                    <!-- 16:9 Stage -->
                    <div class="relative w-full aspect-video bg-black overflow-hidden">
                        <template x-if="current && current.type === 'youtube'">
                            <div class="relative w-full h-full overflow-hidden bg-black">
                                <!-- Fixed 66px top & bottom crop hides YouTube channel bar & logo even on small mobile screens -->
                                <iframe x-ref="ytIframe"
                                        id="aba-public-yt-player"
                                        :src="current.embed_url"
                                        class="w-full h-[calc(100%+132px)] -top-[66px] left-0 border-0 absolute pointer-events-none"
                                        referrerpolicy="strict-origin-when-cross-origin"
                                        allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture"></iframe>

                                <!-- Full-frame Click-to-Play/Pause Shield (fully opaque when paused/idle so zero YouTube UI shows on mobile) -->
                                <div @click="togglePlay()"
                                     class="absolute inset-0 z-10 cursor-pointer flex items-center justify-center transition-colors"
                                     :class="!isPlaying ? 'bg-slate-950' : 'bg-transparent'">

                                    <!-- Shown before play or when paused (completely hides YouTube 'More videos' & logos) -->
                                    <div x-show="!isPlaying" x-transition.opacity
                                         class="text-center space-y-3 px-4">
                                        <div class="w-16 h-16 sm:w-20 sm:h-20 mx-auto rounded-full bg-emerald-600/95 hover:bg-emerald-500 text-white flex items-center justify-center shadow-2xl shadow-emerald-600/40 border-4 border-white/20 transition transform hover:scale-105">
                                            <i class="fa-solid fa-play text-xl sm:text-2xl ml-1"></i>
                                        </div>
                                        <div>
                                            <span class="inline-block px-3 py-1 rounded-full bg-slate-900/90 border border-slate-700 text-[11px] font-bold text-amber-300">
                                                <span x-text="hasStarted ? 'ক্লাস পজ করা আছে — চালিয়ে যেতে ক্লিক করুন' : 'ফ্রি ডেমো ক্লাস দেখতে প্লে করুন'"></span>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </template>

                        <template x-if="current && current.type === 'iframe'">
                            <iframe :src="current.embed_url"
                                    class="w-full h-full border-0 absolute inset-0"
                                    allow="autoplay; encrypted-media; picture-in-picture"
                                    allowfullscreen></iframe>
                        </template>

                        <template x-if="current && current.type === 'video'">
                            <video :src="current.embed_url" controls controlsList="nodownload" class="w-full h-full absolute inset-0 bg-black"></video>
                        </template>

                        <template x-if="current && current.type === 'link'">
                            <div class="w-full h-full flex flex-col items-center justify-center p-6 text-center space-y-3">
                                <i class="fa-solid fa-circle-play text-4xl text-emerald-400"></i>
                                <p class="text-sm font-bold text-white" x-text="current.title"></p>
                                <a :href="current.raw_url" target="_blank" rel="noopener noreferrer"
                                   class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-extrabold transition">
                                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                    <span>ক্লাস রেকর্ডিং দেখুন</span>
                                </a>
                            </div>
                        </template>
                    </div>

                    <!-- Custom Privacy Control Bar (for YouTube) -->
                    <template x-if="current && current.type === 'youtube'">
                        <div class="bg-slate-950 px-3 sm:px-4 py-2.5 border-t border-slate-800 flex items-center gap-2.5 sm:gap-3 z-20">
                            <button type="button" @click="togglePlay()"
                                    class="w-8 h-8 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white flex items-center justify-center shrink-0 transition cursor-pointer"
                                    :title="isPlaying ? 'পজ করুন' : 'চালান'">
                                <i class="fa-solid text-xs" :class="isPlaying ? 'fa-pause' : 'fa-play ml-0.5'"></i>
                            </button>

                            <span class="text-[11px] font-mono text-slate-300 shrink-0 w-24 sm:w-28 text-center"
                                  x-text="formatTime(currentTime) + ' / ' + formatTime(duration)">00:00 / 00:00</span>

                            <input type="range" min="0" :max="duration || 100" step="1"
                                   :value="currentTime"
                                   @input="seekTo($event.target.value)"
                                   class="flex-1 h-1.5 bg-slate-700 rounded-lg appearance-none cursor-pointer accent-emerald-500">

                            <button type="button" @click="toggleMute()"
                                    class="w-8 h-8 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-200 flex items-center justify-center shrink-0 transition cursor-pointer"
                                    :title="isMuted ? 'আনমিউট করুন' : 'মিউট করুন'">
                                <i class="fa-solid text-xs" :class="isMuted ? 'fa-volume-xmark text-rose-400' : 'fa-volume-high'"></i>
                            </button>

                            <button type="button" @click="toggleFullscreen()"
                                    class="w-8 h-8 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-200 flex items-center justify-center shrink-0 transition cursor-pointer"
                                    title="ফুলস্ক্রিন">
                                <i class="fa-solid fa-expand text-xs"></i>
                            </button>
                        </div>
                    </template>
                </div>

                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 px-1">
                    <div>
                        <h3 class="text-base sm:text-lg font-extrabold text-white" x-text="current ? current.title : ''"></h3>
                        <div class="flex flex-wrap items-center gap-2 mt-1 text-xs text-slate-400">
                            <span class="px-2 py-0.5 rounded bg-emerald-950 text-emerald-300 border border-emerald-800/60 font-semibold" x-text="current ? current.batch_name : ''"></span>
                            <template x-if="current && current.duration">
                                <span class="inline-flex items-center gap-1"><i class="fa-regular fa-clock text-amber-400"></i> <span x-text="current.duration"></span></span>
                            </template>
                            <template x-if="current && current.date">
                                <span class="inline-flex items-center gap-1"><i class="fa-regular fa-calendar text-slate-400"></i> <span x-text="current.date"></span></span>
                            </template>
                        </div>
                        <template x-if="current && current.notes">
                            <p class="text-xs text-slate-300 mt-2 leading-relaxed" x-text="current.notes"></p>
                        </template>
                    </div>
                </div>
            </div>

            <!-- Playlist / CTA Card -->
            <div class="lg:col-span-4 space-y-4">
                <template x-if="recordings.length > 1">
                    <div class="bg-slate-900 rounded-2xl border border-slate-800 p-4 space-y-2.5">
                        <div class="text-xs font-bold text-slate-300 uppercase tracking-wider flex items-center gap-2">
                            <i class="fa-solid fa-list-ul text-emerald-400"></i>
                            <span>আরও ডেমো ক্লাস (<span x-text="recordings.length"></span>টি)</span>
                        </div>
                        <div class="space-y-2 max-h-72 overflow-y-auto pr-1">
                            <template x-for="(rec, idx) in recordings" :key="rec.id">
                                <button type="button"
                                        @click="selectRecording(idx)"
                                        :class="activeIdx === idx ? 'bg-emerald-600/20 border-emerald-500 text-white' : 'bg-slate-800/60 border-slate-700/70 text-slate-300 hover:bg-slate-800'"
                                        class="w-full text-left p-3 rounded-xl border transition flex items-start gap-2.5 cursor-pointer">
                                    <i class="fa-solid fa-circle-play mt-0.5 shrink-0" :class="activeIdx === idx ? 'text-emerald-400' : 'text-slate-500'"></i>
                                    <div class="min-w-0 flex-1">
                                        <div class="text-xs font-bold truncate" x-text="rec.title"></div>
                                        <div class="text-[11px] text-slate-400 mt-0.5" x-text="rec.batch_name + (rec.duration ? ' • ' + rec.duration : '')"></div>
                                    </div>
                                </button>
                            </template>
                        </div>
                    </div>
                </template>

                <div class="bg-gradient-to-br from-emerald-900/70 to-slate-900 rounded-2xl border border-emerald-500/30 p-5 space-y-3">
                    <h4 class="text-base font-black text-white">সম্পূর্ণ কোর্সের সব লাইভ ক্লাস ও রেকর্ডিং পেতে চান?</h4>
                    <p class="text-xs text-slate-300 leading-relaxed">
                        ভর্তি হলেই পাচ্ছেন ৮টি লাইভ ক্লাস, প্রতিটি ক্লাসের পূর্ণাঙ্গ রেকর্ডিং, স্টাডি ম্যাটেরিয়াল এবং অফিশিয়াল সার্টিফিকেট।
                    </p>
                    @if($heroIsOpen && $flagshipCourse)
                        <a href="{{ route('courses.checkout', $flagshipCourse->slug) }}"
                           class="w-full inline-flex items-center justify-center gap-2 px-4 py-3 rounded-xl bg-amber-400 hover:bg-amber-500 text-slate-950 font-black text-xs sm:text-sm shadow-lg transition">
                            <span>এখনই ভর্তি হোন (৳{{ $heroPriceBn }})</span>
                            <i class="fa-solid fa-arrow-right text-xs"></i>
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
<script>
    function publicDemoPlayer(items) {
        return {
            recordings: items || [],
            activeIdx: 0,
            ytPlayer: null,
            ytReady: false,
            isPlaying: false,
            hasStarted: false,
            isMuted: false,
            currentTime: 0,
            duration: 0,
            ticker: null,
            get current() {
                return this.recordings[this.activeIdx] || this.recordings[0] || null;
            },
            init() {
                if (this.current && this.current.type === 'youtube') {
                    this.loadYoutubeApi();
                }
            },
            loadYoutubeApi() {
                const initPlayer = () => {
                    const el = document.getElementById('aba-public-yt-player');
                    if (!el || !window.YT || !window.YT.Player) return;
                    if (this.ytPlayer) return;
                    this.ytPlayer = new window.YT.Player(el, {
                        events: {
                            onReady: () => {
                                this.ytReady = true;
                                this.duration = Math.floor(this.ytPlayer.getDuration() || 0);
                            },
                            onStateChange: (e) => {
                                if (e.data === window.YT.PlayerState.PLAYING) {
                                    this.isPlaying = true;
                                    this.hasStarted = true;
                                    this.duration = Math.floor(this.ytPlayer.getDuration() || this.duration || 0);
                                    this.startTicker();
                                } else {
                                    this.isPlaying = false;
                                    this.stopTicker();
                                }
                            }
                        }
                    });
                };

                if (window.YT && window.YT.Player) {
                    this.$nextTick(initPlayer);
                } else {
                    const prev = window.onYouTubeIframeAPIReady;
                    window.onYouTubeIframeAPIReady = () => {
                        if (typeof prev === 'function') prev();
                        initPlayer();
                    };
                    if (!document.querySelector('script[src*="youtube.com/iframe_api"]')) {
                        const s = document.createElement('script');
                        s.src = 'https://www.youtube.com/iframe_api';
                        document.head.appendChild(s);
                    }
                }
            },
            startTicker() {
                this.stopTicker();
                this.ticker = setInterval(() => {
                    if (this.ytPlayer && typeof this.ytPlayer.getCurrentTime === 'function') {
                        this.currentTime = Math.floor(this.ytPlayer.getCurrentTime() || 0);
                        const d = Math.floor(this.ytPlayer.getDuration() || 0);
                        if (d > 0) this.duration = d;
                    }
                }, 500);
            },
            stopTicker() {
                if (this.ticker) {
                    clearInterval(this.ticker);
                    this.ticker = null;
                }
            },
            togglePlay() {
                if (!this.ytPlayer || !this.ytReady) return;
                if (this.isPlaying) {
                    this.ytPlayer.pauseVideo();
                } else {
                    this.ytPlayer.playVideo();
                }
            },
            seekTo(sec) {
                const val = Number(sec) || 0;
                this.currentTime = val;
                if (this.ytPlayer && this.ytReady) {
                    this.ytPlayer.seekTo(val, true);
                }
            },
            toggleMute() {
                if (!this.ytPlayer || !this.ytReady) return;
                if (this.isMuted) {
                    this.ytPlayer.unMute();
                    this.isMuted = false;
                } else {
                    this.ytPlayer.mute();
                    this.isMuted = true;
                }
            },
            toggleFullscreen() {
                const wrap = this.$refs.playerWrapper;
                if (!wrap) return;
                if (!document.fullscreenElement) {
                    wrap.requestFullscreen?.();
                } else {
                    document.exitFullscreen?.();
                }
            },
            selectRecording(idx) {
                this.activeIdx = idx;
                this.isPlaying = false;
                this.hasStarted = false;
                this.currentTime = 0;
                this.duration = 0;
                this.stopTicker();
                if (this.ytPlayer && typeof this.ytPlayer.destroy === 'function') {
                    this.ytPlayer.destroy();
                    this.ytPlayer = null;
                    this.ytReady = false;
                }
                this.$nextTick(() => {
                    if (this.current && this.current.type === 'youtube') {
                        this.loadYoutubeApi();
                    }
                });
            },
            formatTime(sec) {
                sec = Math.max(0, Math.floor(sec || 0));
                const h = Math.floor(sec / 3600);
                const m = Math.floor((sec % 3600) / 60);
                const s = sec % 60;
                if (h > 0) {
                    return h + ':' + String(m).padStart(2, '0') + ':' + String(s).padStart(2, '0');
                }
                return String(m).padStart(2, '0') + ':' + String(s).padStart(2, '0');
            }
        };
    }
</script>

<!-- Bumped Floating Chip for Free Demo Class Recording (Bottom-Left, mobile & desktop safe) -->
<a id="aba-demo-floating-chip"
   href="#public-class-recordings"
   onclick="event.preventDefault(); document.getElementById('public-class-recordings')?.scrollIntoView({ behavior: 'smooth', block: 'start' });"
   class="fixed bottom-20 left-3.5 sm:bottom-6 sm:left-6 z-40 inline-flex items-center gap-2 sm:gap-2.5 px-3.5 py-2.5 sm:px-4 sm:py-3 rounded-full bg-gradient-to-r from-amber-400 via-yellow-300 to-amber-400 hover:from-amber-300 hover:to-yellow-300 text-slate-950 font-black text-xs sm:text-sm shadow-2xl shadow-amber-500/40 ring-2 ring-white/90 hover:scale-105 active:scale-95 transition-all duration-200 animate-bounce group"
   style="animation-duration: 2.2s;"
   title="ফ্রি ডেমো ক্লাস রেকর্ডিং দেখুন">
    <span class="relative flex h-2.5 w-2.5 shrink-0">
        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-rose-600 opacity-80"></span>
        <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-rose-600"></span>
    </span>
    <span class="w-6 h-6 sm:w-7 sm:h-7 rounded-full bg-slate-950 text-amber-300 flex items-center justify-center shrink-0 group-hover:scale-110 transition-transform shadow-sm">
        <i class="fa-solid fa-play text-[10px] sm:text-xs ml-0.5"></i>
    </span>
    <span class="leading-none tracking-tight">ফ্রি ডেমো ক্লাস দেখুন</span>
    <span class="hidden sm:inline-flex items-center px-1.5 py-0.5 rounded-full bg-rose-600 text-white text-[10px] font-extrabold uppercase">
        ফ্রি
    </span>
</a>
@endif


<!-- ==================== 2. TARGET AUDIENCE (কাদের জন্য এই কোর্স) ==================== -->
<section class="py-12 sm:py-20 bg-white border-y border-slate-200">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="text-center max-w-2xl mx-auto mb-8 sm:mb-12">
            <span class="text-xs font-bold text-emerald-800 uppercase tracking-widest bg-emerald-100 px-3 py-1 rounded-full">
                সেলফ-অ্যাসেসমেন্ট
            </span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-2">
                এই কোর্সটি কি আপনার জন্য?
            </h2>
            <p class="text-slate-600 text-sm sm:text-base mt-2">
                নিজের সাথে মিলিয়ে নিন নিচের প্রশ্নগুলোর উত্তর:
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-3 sm:gap-4">
            
            <div class="p-4 sm:p-5 rounded-2xl bg-slate-50 border border-slate-200 hover:border-emerald-400 transition space-y-1.5 sm:space-y-2">
                <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-lg bg-emerald-600 text-white flex items-center justify-center text-xs sm:text-sm font-bold">
                    ১
                </div>
                <h3 class="font-bold text-base sm:text-lg text-slate-900">আপনি কি সাংবাদিকতা করছেন?</h3>
                <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
                    পেশাগত ক্যারিয়ারে আরও শক্ত অবস্থান তৈরি করতে চান, ক্রাইম রিপোর্টিং ও তথ্য যাচাইয়ের আধুনিক কৌশল শিখতে চান।
                </p>
            </div>

            <div class="p-4 sm:p-5 rounded-2xl bg-slate-50 border border-slate-200 hover:border-emerald-400 transition space-y-1.5 sm:space-y-2">
                <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-lg bg-emerald-600 text-white flex items-center justify-center text-xs sm:text-sm font-bold">
                    ২
                </div>
                <h3 class="font-bold text-base sm:text-lg text-slate-900">নাকি সাংবাদিকতা পেশায় নতুন আসতে চান?</h3>
                <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
                    কোনো পূর্ব অভিজ্ঞতা ছাড়াই প্রিন্ট, অনলাইন বা টেলিভিশন মিডিয়ায় পেশাদার সাংবাদিক হিসেবে আত্মপ্রকাশ করতে চান।
                </p>
            </div>

            <div class="p-4 sm:p-5 rounded-2xl bg-slate-50 border border-slate-200 hover:border-emerald-400 transition space-y-1.5 sm:space-y-2">
                <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-lg bg-emerald-600 text-white flex items-center justify-center text-xs sm:text-sm font-bold">
                    ৩
                </div>
                <h3 class="font-bold text-base sm:text-lg text-slate-900">সঠিকভাবে সংবাদ তৈরি ও সোর্স ম্যানেজমেন্ট করতে চান?</h3>
                <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
                    সংবাদ সংগ্রহ করতে চান, কিন্তু জানেন না কীভাবে একটি সংবাদ সঠিকভাবে তৈরি ও তথ্য যাচাই (Fact Checking) করতে হয়।
                </p>
            </div>

            <div class="p-4 sm:p-5 rounded-2xl bg-slate-50 border border-slate-200 hover:border-emerald-400 transition space-y-1.5 sm:space-y-2">
                <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-lg bg-emerald-600 text-white flex items-center justify-center text-xs sm:text-sm font-bold">
                    ৪
                </div>
                <h3 class="font-bold text-base sm:text-lg text-slate-900">সাংবাদিকতার আইন ও সুরক্ষা জানতে চান?</h3>
                <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
                    সাংবিধানিক অধিকার, মানহানি মামলা থেকে বাঁচার উপায়, সাইবার আইন এবং আদালতবিষয়ক রিপোর্টিংয়ের সতর্কতা আয়ত্ত করতে চান।
                </p>
            </div>

            <div class="p-4 sm:p-5 rounded-2xl bg-slate-50 border border-slate-200 hover:border-emerald-400 transition space-y-1.5 sm:space-y-2 md:col-span-2">
                <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-lg bg-emerald-600 text-white flex items-center justify-center text-xs sm:text-sm font-bold">
                    ৫
                </div>
                <h3 class="font-bold text-base sm:text-lg text-slate-900">ক্যামেরার সামনে আত্মবিশ্বাসের সঙ্গে সংবাদ উপস্থাপনা করতে চান?</h3>
                <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
                    শুদ্ধ বাংলা উচ্চারণ, ভয়েস মড্যুলেশন, টেলিপ্রম্পটার পাঠ এবং লাইভ ব্রডকাস্টিংয়ে জড়তা কাটিয়ে পেশাদার উপস্থাপক হতে চান।
                </p>
            </div>

        </div>

        <div class="mt-6 sm:mt-8 p-4 sm:p-5 rounded-2xl bg-emerald-50 border border-emerald-200 text-center text-emerald-900 text-sm sm:text-base font-semibold">
            ✨ আপনার উত্তর যদি ‘হ্যাঁ’ হয়ে থাকে, তবে “সাংবাদিকতা, আইন ও উপস্থাপনা” কোর্সটি আপনার দক্ষতা ও ক্যারিয়ার গড়ার সেরা সুযোগ!
        </div>

    </div>
</section>


<!-- ==================== 3. WHAT YOU WILL LEARN (কোর্সে যা শিখবেন) ==================== -->
<section class="py-12 sm:py-20 bg-slate-50">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="text-center max-w-2xl mx-auto mb-8 sm:mb-12">
            <span class="text-xs font-bold text-emerald-800 uppercase tracking-widest bg-emerald-100 px-3 py-1 rounded-full">
                ব্যবহারিক আউটকাম
            </span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-2">
                কোর্সে যা যা শিখবেন
            </h2>
            <p class="text-slate-600 text-sm sm:text-base mt-2">
                তাত্ত্বিক নয়, সম্পূর্ণ বাস্তবধর্মী ও প্রায়োগিক প্রশিক্ষণ
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
            
            <div class="bg-white p-5 sm:p-6 rounded-2xl border border-slate-200/80 shadow-xs space-y-2.5 hover:border-emerald-500 hover:shadow-md transition">
                <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center text-lg sm:text-xl">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </div>
                <h3 class="font-bold text-base sm:text-lg text-slate-900">সংবাদ সংগ্রহ ও তথ্য যাচাই</h3>
                <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
                    নির্ভরযোগ্য তথ্য সংগ্রহ, সোর্স তৈরির আধুনিক কৌশল, ফ্যাক্ট চেকিং ও ডিজিটাল টুলস দিয়ে ভুয়া তথ্য ফিল্টারিং।
                </p>
            </div>

            <div class="bg-white p-5 sm:p-6 rounded-2xl border border-slate-200/80 shadow-xs space-y-2.5 hover:border-emerald-500 hover:shadow-md transition">
                <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl bg-blue-100 text-blue-700 flex items-center justify-center text-lg sm:text-xl">
                    <i class="fa-solid fa-newspaper"></i>
                </div>
                <h3 class="font-bold text-base sm:text-lg text-slate-900">রিপোর্ট লেখা ও ক্রাইম রিপোর্টিং</h3>
                <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
                    ইনভার্টেড পিরামিড পদ্ধতি, আকর্ষণীয় শিরোনাম তৈরি, ক্রাইম সিন কভার ও গভীর অনুসন্ধানী প্রতিবেদন লেখার কৌশল।
                </p>
            </div>

            <div class="bg-white p-5 sm:p-6 rounded-2xl border border-slate-200/80 shadow-xs space-y-2.5 hover:border-emerald-500 hover:shadow-md transition">
                <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center text-lg sm:text-xl">
                    <i class="fa-solid fa-user-secret"></i>
                </div>
                <h3 class="font-bold text-base sm:text-lg text-slate-900">অনুসন্ধানী সাংবাদিকতার কৌশল</h3>
                <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
                    গোপনীয় নথিপত্র অনুসন্ধান, দুর্নীতির প্রমাণ সংগ্রহ এবং সাংবাদিকের ব্যক্তিগত সুরক্ষার গুরুত্বপূর্ণ গাইডলাইন।
                </p>
            </div>

            <div class="bg-white p-5 sm:p-6 rounded-2xl border border-slate-200/80 shadow-xs space-y-2.5 hover:border-emerald-500 hover:shadow-md transition">
                <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl bg-purple-100 text-purple-700 flex items-center justify-center text-lg sm:text-xl">
                    <i class="fa-solid fa-scale-balanced"></i>
                </div>
                <h3 class="font-bold text-base sm:text-lg text-slate-900">সংবিধান ও সাংবাদিকতার আইন</h3>
                <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
                    সাংবাদিকের সাংবিধানিক অধিকার, গণমাধ্যমের স্বাধীনতা, মানহানি মামলা থেকে বাঁচার কৌশল ও আদালত রিপোর্টিং।
                </p>
            </div>

            <div class="bg-white p-5 sm:p-6 rounded-2xl border border-slate-200/80 shadow-xs space-y-2.5 hover:border-emerald-500 hover:shadow-md transition">
                <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl bg-rose-100 text-rose-700 flex items-center justify-center text-lg sm:text-xl">
                    <i class="fa-solid fa-tv"></i>
                </div>
                <h3 class="font-bold text-base sm:text-lg text-slate-900">নিউজ প্রেজেন্টেশন ও টেলিপ্রম্পটার</h3>
                <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
                    টেলিভিশন ও ডিজিটাল স্টুডিওতে টেলিপ্রম্পটার ব্যবহার, ক্যামেরা ফেসিং এবং লাইভ ব্রডকাস্টিংয়ে সাবলীল কথা বলা।
                </p>
            </div>

            <div class="bg-white p-5 sm:p-6 rounded-2xl border border-slate-200/80 shadow-xs space-y-2.5 hover:border-emerald-500 hover:shadow-md transition">
                <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl bg-teal-100 text-teal-700 flex items-center justify-center text-lg sm:text-xl">
                    <i class="fa-solid fa-microphone"></i>
                </div>
                <h3 class="font-bold text-base sm:text-lg text-slate-900">সাক্ষাৎকার ও লাইভ ক্যামেরা ট্রেনিং</h3>
                <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
                    গুরুত্বপূর্ণ ব্যক্তিদের মুখোমুখি সাক্ষাৎকার গ্রহণ, ক্রস-কোশ্চেনিং এবং ব্রেকিং নিউজে স্পট রিপোর্টিং কলাকৌশল।
                </p>
            </div>

        </div>

    </div>
</section>


<!-- ==================== 4. INSTRUCTORS SHOWCASE (প্রশিক্ষকবৃন্দ) ==================== -->
<section id="instructors" class="py-12 sm:py-20 bg-white border-t border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="text-center max-w-2xl mx-auto mb-10 sm:mb-16">
            <span class="text-xs font-bold text-emerald-800 uppercase tracking-widest bg-emerald-100 px-3 py-1 rounded-full">
                ফ্যাকাল্টি প্যানেল
            </span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-2">
                কোর্সের সম্মানিত প্রশিক্ষকবৃন্দ
            </h2>
            <p class="text-slate-600 text-sm sm:text-base mt-2">
                দেশবরেণ্য ক্রাইম রিপোর্টার, সুপ্রিম কোর্টের আইনজীবী ও টিভি উপস্থাপকের সরাসরি দিকনির্দেশনা
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 sm:gap-8">
            
            <!-- Instructor 1: Nazir Ahmed Khan -->
            <div class="bg-slate-50 rounded-2xl p-5 sm:p-6 border border-slate-200 hover:border-emerald-400 hover:shadow-lg transition-all duration-300 flex flex-col justify-between space-y-4">
                <div class="space-y-3">
                    <div class="flex items-center gap-3.5">
                        <img src="{{ asset('images/instructors/nazir-ahmed-khan.jpg') }}" 
                             alt="সাংবাদিক নাজীর আহম্মেদ খান" 
                             class="w-16 h-16 sm:w-20 sm:h-20 rounded-full object-cover object-top border-2 border-emerald-500 shadow-md flex-shrink-0">
                        <div>
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-amber-100 text-amber-800 uppercase">সাংবাদিকতা ও ক্রাইম</span>
                            <h3 class="text-base sm:text-lg font-bold text-slate-900 mt-0.5">সাংবাদিক নাজীর আহম্মেদ খান</h3>
                            <p class="text-xs sm:text-sm text-emerald-700 font-semibold">সিনিয়র ক্রাইম রিপোর্টার</p>
                        </div>
                    </div>

                    <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
                        ২০০৮ সাল থেকে বিভিন্ন গণমাধ্যমে কাজের অভিজ্ঞতা এবং দীর্ঘদিনের ক্রাইম রিপোর্টিংয়ের বাস্তব অভিজ্ঞতা থেকে তিনি শেখাবেন সংবাদ সংগ্রহ, তথ্য যাচাই, সোর্স ম্যানেজমেন্ট, ক্রাইম রিপোর্টিং ও সংবাদ প্রতিবেদন তৈরির কৌশল।
                    </p>
                </div>

                <div class="pt-3 border-t border-slate-200 flex items-center justify-between text-xs sm:text-sm text-slate-500">
                    <span class="font-semibold text-slate-700"><i class="fa-solid fa-clock mr-1 text-emerald-600"></i> ২০০৮ সাল থেকে অভিজ্ঞ</span>
                    <span class="text-emerald-700 font-bold">কোর্স ব্যবস্থাপক</span>
                </div>
            </div>

            <!-- Instructor 2: Barrister Mehedi Hasan -->
            <div class="bg-slate-50 rounded-2xl p-5 sm:p-6 border border-slate-200 hover:border-emerald-400 hover:shadow-lg transition-all duration-300 flex flex-col justify-between space-y-4">
                <div class="space-y-3">
                    <div class="flex items-center gap-3.5">
                        <img src="{{ asset('images/instructors/mehedi-hasan.jpg') }}" 
                             alt="ব্যারিস্টার মেহেদী হাসান" 
                             class="w-16 h-16 sm:w-20 sm:h-20 rounded-full object-cover object-top border-2 border-teal-500 shadow-md flex-shrink-0">
                        <div>
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-teal-100 text-teal-800 uppercase">আইন ও সংবিধান</span>
                            <h3 class="text-base sm:text-lg font-bold text-slate-900 mt-0.5">ব্যারিস্টার মেহেদী হাসান</h3>
                            <p class="text-xs sm:text-sm text-teal-700 font-semibold">আইনজীবী, বাংলাদেশ সুপ্রিম কোর্ট</p>
                        </div>
                    </div>

                    <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
                        তাঁর কাছ থেকে জানতে পারবেন সাংবাদিকের আইনগত অধিকার ও দায়িত্ব, সংবিধান, মানহানি, ব্যক্তিগত গোপনীয়তা, আদালতবিষয়ক রিপোর্টিং এবং সংবাদ প্রকাশের ক্ষেত্রে প্রয়োজনীয় আইনগত সতর্কতা।
                    </p>
                </div>

                <div class="pt-3 border-t border-slate-200 flex items-center justify-between text-xs sm:text-sm text-slate-500">
                    <span class="font-semibold text-slate-700"><i class="fa-solid fa-scale-balanced mr-1 text-teal-600"></i> সুপ্রিম কোর্ট আইনজীবী</span>
                    <span class="text-teal-700 font-bold">আইন বিশেষজ্ঞ</span>
                </div>
            </div>

            <!-- Instructor 3: Arif Sarker -->
            <div class="bg-slate-50 rounded-2xl p-5 sm:p-6 border border-slate-200 hover:border-emerald-400 hover:shadow-lg transition-all duration-300 flex flex-col justify-between space-y-4">
                <div class="space-y-3">
                    <div class="flex items-center gap-3.5">
                        <img src="{{ asset('images/instructors/arif-sarkar.jpg') }}" 
                             alt="আরিফুল হক সরকার" 
                             class="w-16 h-16 sm:w-20 sm:h-20 rounded-full object-cover object-top border-2 border-rose-500 shadow-md flex-shrink-0">
                        <div>
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-rose-100 text-rose-800 uppercase">উপস্থাপনা ও ভয়েস</span>
                            <h3 class="text-base sm:text-lg font-bold text-slate-900 mt-0.5">আরিফুল হক সরকার</h3>
                            <p class="text-xs sm:text-sm text-rose-700 font-semibold">সংবাদ উপস্থাপক (জি টিভিসহ বিভিন্ন চ্যানেল)</p>
                        </div>
                    </div>

                    <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
                        জি টিভিসহ বিভিন্ন টেলিভিশন চ্যানেলের উপস্থাপক হিসেবে রয়েছে দীর্ঘদিনের বাস্তব অভিজ্ঞতা। তিনি শেখাবেন সংবাদ উপস্থাপনা, শুদ্ধ উচ্চারণ, কণ্ঠস্বর নিয়ন্ত্রণ, টেলিপ্রম্পটার ব্যবহার, সাক্ষাৎকার পরিচালনা ও ক্যামেরার সামনে সাবলীল কথা বলার কৌশল।
                    </p>
                </div>

                <div class="pt-3 border-t border-slate-200 flex items-center justify-between text-xs text-slate-500">
                    <span class="font-semibold text-slate-700"><i class="fa-solid fa-tv mr-1 text-rose-600"></i> টিভি নিউজ প্রেজেন্টার</span>
                    <span class="text-rose-700 font-bold">উপস্থাপনা ট্রেইনার</span>
                </div>
            </div>

        </div>

    </div>
</section>


<!-- ==================== 5. COMPLETE 12 MODULES CURRICULUM ==================== -->
<section id="course-curriculum" class="py-12 sm:py-20 bg-slate-50" x-data="{ openMod: 1 }">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="text-center max-w-2xl mx-auto mb-8 sm:mb-12">
            <span class="text-xs font-bold text-emerald-800 uppercase tracking-widest bg-emerald-100 px-3 py-1 rounded-full">
                সম্পূর্ণ সিলেবাস
            </span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-2">
                কোর্স কারিকুলাম ও ৮টি বিশেষায়িত মডিউল
            </h2>
            <p class="text-slate-600 text-sm sm:text-base mt-2">
                সাংবাদিকতা, আইন এবং সংবাদ উপস্থাপনার সমন্বিত পূর্ণাঙ্গ প্রশিক্ষণ রূপরেখা
            </p>
            <div class="flex items-center justify-center gap-2 mt-4 text-xs">
                <button @click="openMod = 'all'" class="px-3 py-1.5 rounded-lg bg-white border border-slate-200 text-slate-700 font-semibold hover:bg-slate-100 transition">সব মডিউল খুলুন</button>
                <button @click="openMod = null" class="px-3 py-1.5 rounded-lg bg-white border border-slate-200 text-slate-700 font-semibold hover:bg-slate-100 transition">সব বন্ধ করুন</button>
            </div>
        </div>

        <div class="space-y-3">
            @foreach($flagshipCourse->modules as $mod)
                <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-xs transition duration-150">
                    
                    <button @click="openMod = (openMod === {{ $mod->order }} ? null : (openMod === 'all' ? null : {{ $mod->order }}))" 
                            type="button" 
                            class="w-full p-4 sm:p-5 flex items-center justify-between text-left hover:bg-emerald-50/50 transition duration-150">
                        <div class="flex items-center gap-3 sm:gap-4 pr-2">
                            <span class="w-8 h-8 sm:w-9 sm:h-9 rounded-xl bg-gradient-to-tr from-emerald-700 to-teal-600 text-white font-bold text-xs sm:text-sm flex items-center justify-center flex-shrink-0 shadow-xs">
                                {{ $mod->order }}
                            </span>
                            <div>
                                <h3 class="text-sm sm:text-base font-bold text-slate-900">
                                    {{ $mod->title }}
                                </h3>
                                <div class="flex items-center gap-2 sm:gap-3 text-xs text-slate-500 mt-0.5 sm:mt-1">
                                    <span><i class="fa-regular fa-clock mr-1 text-slate-400"></i>{{ $mod->duration_text }}</span>
                                    <span>•</span>
                                    <span class="text-emerald-700 font-semibold"><i class="fa-solid fa-video mr-1"></i>লাইভ ক্লাস</span>
                                </div>
                            </div>
                        </div>
                        <i class="fa-solid fa-chevron-down text-slate-400 text-xs transition-transform duration-200" 
                           :class="(openMod === {{ $mod->order }} || openMod === 'all') ? 'rotate-180 text-emerald-600' : ''"></i>
                    </button>

                    <div x-show="openMod === {{ $mod->order }} || openMod === 'all'" 
                         x-transition 
                         class="p-4 sm:p-5 bg-slate-50/70 border-t border-slate-100 text-sm sm:text-base text-slate-700 space-y-2.5">
                        <p class="leading-relaxed text-slate-700">{{ $mod->description }}</p>
                        
                        <div class="pt-2 flex flex-wrap items-center justify-between gap-2 border-t border-slate-200/60">
                            <span class="text-[11px] text-slate-500 font-medium">
                                <i class="fa-solid fa-circle-check text-emerald-600 mr-1"></i> লাইভ প্রশ্নোত্তর ও হ্যান্ডস-অন প্র্যাকটিস সেশন
                            </span>
                            <span class="px-2.5 py-0.5 rounded bg-emerald-100 text-emerald-800 font-bold text-[10px] uppercase">
                                ক্লাস রেকর্ডিং দেওয়া হবে
                            </span>
                        </div>
                    </div>

                </div>
            @endforeach
        </div>

    </div>
</section>


<!-- ==================== 6. FEE BREAKDOWN & PAYMENT GATEWAY ==================== -->
<section id="fees-payment" class="py-12 sm:py-20 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="text-center max-w-2xl mx-auto mb-8 sm:mb-12">
            <span class="text-xs font-bold text-emerald-800 uppercase tracking-widest bg-emerald-100 px-3 py-1 rounded-full">
                ভর্তি প্রক্রিয়া ও ফি
            </span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-2">
                কোর্স ফি ও বিশেষ ছাড়ের সুবিধা
            </h2>
            <p class="text-slate-600 text-sm sm:text-base mt-2">
                @if($heroIsOpen)
                    ঘরে বসেই বিকাশ, নগদ বা রকেটের মাধ্যমে মাত্র ৳{{ $heroPriceBn }} টাকায় ভর্তি নিশ্চিত করুন
                @else
                    বিকাশ, নগদ ও রকেট পেমেন্ট সাপোর্টেড — বর্তমানে {{ $heroBatchName }}-এর অনলাইন ভর্তি বন্ধ রয়েছে
                @endif
            </p>
        </div>

        <div class="bg-gradient-to-br from-slate-900 via-emerald-950 to-slate-900 text-white rounded-3xl p-5 sm:p-10 shadow-2xl border-2 border-amber-400/50 space-y-6 sm:space-y-8">
            
            <div class="flex flex-col sm:flex-row items-center justify-between pb-6 border-b border-slate-800 gap-4 text-center sm:text-left">
                <div>
                    @if($heroIsOpen)
                        <span class="px-3.5 py-1 rounded-full text-xs font-black bg-gradient-to-r from-amber-400 to-amber-500 text-slate-950 shadow">
                            <i class="fa-solid fa-fire text-rose-600 mr-1"></i> {{ $heroBadgeText }}
                        </span>
                    @else
                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-rose-600 text-white">
                            <i class="fa-solid fa-lock text-[10px] mr-1"></i> {{ $heroBatchName }} — ভর্তি বন্ধ
                        </span>
                    @endif
                    <h3 class="text-xl sm:text-2xl font-bold mt-2.5 text-white">{{ $flagshipCourse->bangla_title ?? 'সাংবাদিকতা, আইন ও উপস্থাপনা' }}</h3>
                    <p class="text-sm text-slate-300 mt-1">১ মাসের প্রশিক্ষণ কোর্স • মোট ৮টি অনলাইন লাইভ ক্লাস</p>
                </div>
                <div class="text-center sm:text-right">
                    <div class="flex items-baseline justify-center sm:justify-end gap-2.5 flex-wrap">
                        <span class="text-4xl sm:text-5xl font-black text-amber-400">৳{{ $heroPriceBn }}</span>
                        @if($heroRegularPrice > $heroPrice)
                            <span class="text-base text-slate-400 line-through">আসল ফি: ৳{{ $heroRegularPriceBn }}</span>
                        @endif
                    </div>
                    @if($heroIsOpen)
                        <span class="text-xs sm:text-sm text-amber-300 font-bold block mt-1.5">{{ $heroOfferLabel }}</span>
                        <div x-data="batchCountdown('{{ $countdownTargetIso }}')" class="mt-2.5 inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-amber-500/10 border border-amber-500/30 text-amber-300 text-xs shadow-inner">
                            <i class="fa-regular fa-clock text-rose-400 animate-pulse"></i>
                            <span class="text-[11px] font-semibold">ভর্তি বাকি:</span>
                            <span class="font-mono font-bold text-white tracking-wide">
                                <span x-text="days">{{ $initDaysBn }}</span> দিন <span x-text="hours">{{ $initHoursBn }}</span> ঘ. <span x-text="minutes">{{ $initMinutesBn }}</span> মি. <span x-text="seconds" class="text-amber-400">{{ $initSecondsBn }}</span> সে.
                            </span>
                        </div>
                    @else
                        <span class="text-xs text-amber-300 font-semibold block mt-1">পরবর্তী ব্যাচের ভর্তি শীঘ্রই ঘোষণা করা হবে</span>
                    @endif
                </div>
            </div>

            <!-- Features Included -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm sm:text-base text-slate-200">
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-circle-check text-emerald-400"></i>
                    <span>৮টি পূর্ণাঙ্গ লাইভ ক্লাস (Zoom & Google Meet)</span>
                </div>
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-circle-check text-emerald-400"></i>
                    <span>৩ জন শীর্ষ এক্সপার্ট ট্রেইনারের দিকনির্দেশনা</span>
                </div>
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-circle-check text-emerald-400"></i>
                    <span>প্রতিটি ক্লাসের ফুল এইচডি রেকর্ডিং ও লেকচার শিট</span>
                </div>
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-circle-check text-emerald-400"></i>
                    <span>Journalists Care and Capacity Foundation অনুমোদিত সার্টিফিকেট</span>
                </div>
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-circle-check text-emerald-400"></i>
                    <span>ব্যবহারিক ক্রাইম রিপোর্ট তৈরি ও মূল্যায়ন</span>
                </div>
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-circle-check text-emerald-400"></i>
                    <span>প্রাইভেট সাপোর্ট গ্রুপ ও নেটওয়ার্কিং সুযোগ</span>
                </div>
            </div>

            <!-- Payment Badges & Action -->
            <div class="pt-4 border-t border-slate-800 space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-2.5 text-xs text-slate-400">
                    <span class="font-semibold text-slate-200">গৃহীত পেমেন্ট মাধ্যম:</span>
                    <div class="flex items-center gap-1.5 sm:gap-2">
                        <span class="px-2 sm:px-2.5 py-1 rounded bg-pink-600 text-white font-bold text-xs">বিকাশ</span>
                        <span class="px-2 sm:px-2.5 py-1 rounded bg-orange-600 text-white font-bold text-xs">নগদ</span>
                        <span class="px-2 sm:px-2.5 py-1 rounded bg-purple-600 text-white font-bold text-xs">রকেট</span>
                        <span class="px-2 sm:px-2.5 py-1 rounded bg-blue-600 text-white font-bold text-xs">কার্ড</span>
                    </div>
                </div>

                @if($heroIsOpen)
                    <a href="{{ route('courses.checkout', $flagshipCourse->slug) }}" 
                       class="w-full py-3.5 sm:py-4 rounded-2xl bg-gradient-to-r from-emerald-500 via-teal-500 to-emerald-600 hover:from-emerald-600 hover:to-teal-700 text-white font-black text-sm sm:text-base shadow-lg shadow-emerald-500/30 flex items-center justify-center gap-2 transition duration-200 hover:scale-[1.01]">
                        <i class="fa-solid fa-lock text-sm"></i>
                        <span>অনলাইনে এখনই ভর্তি নিশ্চিত করুন (৳{{ $heroPriceBn }})</span>
                    </a>
                @else
                    <div class="space-y-3">
                        <div class="w-full py-3.5 sm:py-4 px-4 rounded-2xl bg-slate-800/90 border border-rose-500/50 text-rose-200 font-bold text-sm sm:text-base flex items-center justify-center gap-2 text-center">
                            <i class="fa-solid fa-lock text-rose-400"></i>
                            <span>{{ $heroBatchName }}-এর অনলাইন ভর্তি সাময়িকভাবে বন্ধ রয়েছে</span>
                        </div>
                        <a href="https://wa.me/8801332549549?text={{ urlencode('আসসালামু আলাইকুম, আমি আমার বাংলা একাডেমীর পরবর্তী ব্যাচে ভর্তি হতে আগ্রহী।') }}" target="_blank"
                           class="w-full py-3 rounded-2xl bg-emerald-600 hover:bg-emerald-500 text-white font-extrabold text-xs sm:text-sm shadow-lg flex items-center justify-center gap-2 transition">
                            <i class="fa-brands fa-whatsapp text-base"></i>
                            <span>পরবর্তী ব্যাচের আসন ও তথ্য জানতে WhatsApp করুন</span>
                        </a>
                    </div>
                @endif

                <p class="text-center text-[11px] text-slate-400">
                    <i class="fa-solid fa-headset mr-1 text-emerald-400"></i> যেকোনো প্রয়োজনে হোয়াটসঅ্যাপ / কল করুন: <strong>০১৩৩২-৫৪৯৫৪৯</strong> (সকাল ৯টা - রাত ১১টা)
                </p>
            </div>

        </div>

    </div>
</section>


<!-- ==================== 7. FAQ SECTION ==================== -->
<section class="py-12 sm:py-16 bg-slate-50" x-data="{ openFaq: 1 }">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="text-center mb-8">
            <span class="text-xs font-bold text-emerald-800 uppercase tracking-widest bg-emerald-100 px-3 py-1 rounded-full">
                সচরাচর জিজ্ঞাসা
            </span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-2">
                কোর্স সম্পর্কে প্রয়োজনীয় তথ্যাবলি
            </h2>
        </div>

        <div class="space-y-3 text-sm sm:text-base">
            
            <div class="bg-white border border-slate-200 rounded-xl overflow-hidden">
                <button @click="openFaq = (openFaq === 1 ? null : 1)" class="w-full p-4 sm:p-5 text-left flex items-center justify-between font-bold text-slate-900 hover:bg-emerald-50/40 transition">
                    <span>কোর্সের ক্লাসগুলো কীভাবে অনুষ্ঠিত হবে?</span>
                    <i class="fa-solid fa-chevron-down text-slate-400 text-xs transition-transform" :class="openFaq === 1 ? 'rotate-180 text-emerald-600' : ''"></i>
                </button>
                <div x-show="openFaq === 1" class="p-4 sm:p-5 pt-0 text-slate-600 leading-relaxed border-t border-slate-100">
                    প্রতিটি ক্লাস Zoom এবং Google Meet এর মাধ্যমে সরাসরি লাইভ অনুষ্ঠিত হবে। আপনি ঘরে বসেই কম্পিউটার বা স্মার্টফোন দিয়ে সরাসরি ক্লাসে অংশ নিতে পারবেন এবং প্রশিক্ষকদের সাথে সরাসরি প্রশ্নোত্তর করতে পারবেন।
                </div>
            </div>

            <div class="bg-white border border-slate-200 rounded-xl overflow-hidden">
                <button @click="openFaq = (openFaq === 2 ? null : 2)" class="w-full p-4 sm:p-5 text-left flex items-center justify-between font-bold text-slate-900 hover:bg-emerald-50/40 transition">
                    <span>কোন কারণে ক্লাস মিস হলে কি রেকর্ডিং পাওয়া যাবে?</span>
                    <i class="fa-solid fa-chevron-down text-slate-400 text-xs transition-transform" :class="openFaq === 2 ? 'rotate-180 text-emerald-600' : ''"></i>
                </button>
                <div x-show="openFaq === 2" class="p-4 sm:p-5 pt-0 text-slate-600 leading-relaxed border-t border-slate-100">
                    হ্যাঁ! প্রতিটি লাইভ ক্লাস শেষে সম্পূর্ণ ক্লাসের ফুল এইচডি ভিডিও রেকর্ডিং এবং লেকচার শিট আপনার স্টুডেন্ট পোর্টালে যুক্ত হবে, যা আপনি সুবিধাজনক সময়ে যতবার খুশি দেখতে পারবেন।
                </div>
            </div>

            <div class="bg-white border border-slate-200 rounded-xl overflow-hidden">
                <button @click="openFaq = (openFaq === 3 ? null : 3)" class="w-full p-4 sm:p-5 text-left flex items-center justify-between font-bold text-slate-900 hover:bg-emerald-50/40 transition">
                    <span>কোর্স শেষে কি সার্টিফিকেট প্রদান করা হবে?</span>
                    <i class="fa-solid fa-chevron-down text-slate-400 text-xs transition-transform" :class="openFaq === 3 ? 'rotate-180 text-emerald-600' : ''"></i>
                </button>
                <div x-show="openFaq === 3" class="p-4 sm:p-5 pt-0 text-slate-600 leading-relaxed border-t border-slate-100">
                    হ্যাঁ, সফলভাবে ৮টি মডিউল সম্পন্ন করার পর Journalists Care and Capacity Foundation এবং আমার বাংলা একাডেমির পক্ষ থেকে অফিসিয়াল ভেরিফায়েবল কোর্স কমপ্লিশন সার্টিফিকেট প্রদান করা হবে।
                </div>
            </div>

            <div class="bg-white border border-slate-200 rounded-xl overflow-hidden">
                <button @click="openFaq = (openFaq === 4 ? null : 4)" class="w-full p-4 sm:p-5 text-left flex items-center justify-between font-bold text-slate-900 hover:bg-emerald-50/40 transition">
                    <span>কীভাবে ভর্তি নিশ্চিত করব?</span>
                    <i class="fa-solid fa-chevron-down text-slate-400 text-xs transition-transform" :class="openFaq === 4 ? 'rotate-180 text-emerald-600' : ''"></i>
                </button>
                <div x-show="openFaq === 4" class="p-4 sm:p-5 pt-0 text-slate-600 leading-relaxed border-t border-slate-100">
                    ভর্তি চালু থাকাকালীন ‘ভর্তি নিশ্চিত করুন’ বোতামে ক্লিক করে আপনার নাম, মোবাইল নম্বর ও ইমেইল দিয়ে বিকাশ, নগদ বা রকেটের মাধ্যমে নির্ধারিত কোর্স ফি (৳{{ $heroPriceBn }}) পরিশোধ করুন। পেমেন্ট সম্পূর্ণ হওয়ামাত্রই লাইভ ক্লাসের লিংক ও প্রাইভেট গ্রুপের ইনভাইটেশন পেয়ে যাবেন।
                </div>
            </div>

        </div>

    </div>
</section>


<!-- ==================== 8. FINAL CTA (BOTTOM PADDING FOR STICKY BAR) ==================== -->
<section class="py-12 sm:py-16 bg-gradient-to-r from-emerald-900 via-teal-900 to-slate-950 text-white text-center pb-24 sm:pb-16">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">
        @if($heroIsOpen)
            <div class="inline-flex flex-col sm:flex-row items-center gap-2 px-4 py-1.5 rounded-2xl sm:rounded-full bg-amber-400 text-slate-950 font-bold text-xs uppercase shadow" x-data="batchCountdown('{{ $countdownTargetIso }}')">
                <span>{{ $heroBatchName }} শুরু: {{ $heroStartDate }}</span>
                <span class="hidden sm:inline">•</span>
                <span class="font-mono text-slate-900 font-extrabold flex items-center gap-1">
                    <i class="fa-regular fa-clock text-rose-700"></i>
                    <span>ভর্তি বাকি: <span x-text="days">{{ $initDaysBn }}</span> দিন <span x-text="hours">{{ $initHoursBn }}</span> ঘ. <span x-text="minutes">{{ $initMinutesBn }}</span> মি. <span x-text="seconds" class="text-rose-700">{{ $initSecondsBn }}</span> সে.</span>
                </span>
            </div>
        @else
            <span class="inline-block px-3 py-1 rounded-full text-xs font-bold bg-rose-600 text-white uppercase">
                <i class="fa-solid fa-lock text-[10px] mr-1"></i> {{ $heroBatchName }} — অনলাইন ভর্তি বন্ধ
            </span>
        @endif
        <h2 class="text-2xl sm:text-4xl font-black">
            সাংবাদিকতা ও উপস্থাপনায় নিজেকে একধাপ এগিয়ে রাখুন
        </h2>
        <p class="text-emerald-100 text-sm sm:text-base max-w-xl mx-auto leading-relaxed">
            @if($heroIsOpen)
                {{ $heroBatchName }}-এ আপনার ভর্তি নিশ্চিত করতে আজই রেজিস্ট্রেশন সম্পন্ন করুন।
            @else
                বর্তমানে {{ $heroBatchName }}-এর অনলাইন ভর্তি বন্ধ রয়েছে। পরবর্তী ব্যাচের ভর্তি শুরু হওয়ার সাথে সাথে জানতে আমাদের WhatsApp হেল্পলাইনে যোগাযোগ করুন।
            @endif
        </p>
        <div class="flex flex-col sm:flex-row items-center justify-center gap-3 pt-2">
            @if($heroIsOpen)
                <a href="{{ route('courses.checkout', $flagshipCourse->slug) }}" class="w-full sm:w-auto px-7 py-3.5 rounded-xl bg-amber-400 hover:bg-amber-500 text-slate-950 font-black text-sm shadow-xl transition">
                    ভর্তি নিশ্চিত করুন (৳{{ $heroPriceBn }})
                </a>
            @else
                <span class="w-full sm:w-auto px-7 py-3.5 rounded-xl bg-slate-800/90 border border-rose-500/40 text-rose-200 font-black text-sm shadow-md inline-flex items-center justify-center gap-2">
                    <i class="fa-solid fa-lock text-rose-400"></i>
                    <span>বর্তমানে ভর্তি বন্ধ রয়েছে</span>
                </span>
            @endif
            <a href="https://wa.me/8801332549549" target="_blank" class="w-full sm:w-auto px-6 py-3.5 rounded-xl bg-slate-800/80 hover:bg-slate-800 border border-slate-700 text-white font-bold text-xs sm:text-sm transition flex items-center justify-center gap-2">
                <i class="fa-brands fa-whatsapp text-emerald-400 text-base"></i>
                <span>হোয়াটসঅ্যাপে কাউন্সেলিং নিন (০১৩৩২-৫৪৯৫৪৯)</span>
            </a>
        </div>
    </div>
</section>

<!-- Guest & Student Support Desk Section -->
<section id="support-desk" class="py-12 sm:py-16 bg-slate-50 border-t border-slate-200">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-3xl border border-slate-200 shadow-lg p-6 sm:p-10 flex flex-col lg:flex-row items-start lg:items-center justify-between gap-6">
            <div class="space-y-2.5 max-w-2xl">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-extrabold bg-emerald-100 text-emerald-800">
                    <i class="fa-solid fa-headset"></i> সাপোর্ট ও হেল্প ডেস্ক (Guest &amp; Student Support)
                </span>
                <h2 class="text-xl sm:text-2xl lg:text-3xl font-black text-slate-900">
                    ভর্তি, পেমেন্ট বা কোর্স নিয়ে কোনো প্রশ্ন আছে?
                </h2>
                <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
                    অতিথি (Guest) বা নিবন্ধিত শিক্ষার্থী—যেকোনো প্রয়োজনে সরাসরি সাপোর্ট টিকেট খুলুন অথবা আপনার টিকেট নম্বর দিয়ে বর্তমান অবস্থা ট্র্যাক করুন। আমাদের টিম দ্রুত সমাধান দিতে প্রস্তুত।
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-3 w-full lg:w-auto shrink-0">
                <a href="{{ route('support.index') }}"
                   class="flex-1 sm:flex-none inline-flex items-center justify-center gap-2 px-5 py-3.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-extrabold text-sm shadow-md shadow-emerald-700/20 transition">
                    <i class="fa-solid fa-ticket"></i>
                    <span>সাপোর্ট টিকেট খুলুন</span>
                </a>
                <a href="{{ route('support.index') }}#track-ticket"
                   class="flex-1 sm:flex-none inline-flex items-center justify-center gap-2 px-5 py-3.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 font-bold text-sm border border-slate-300 transition">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <span>টিকেট ট্র্যাক করুন</span>
                </a>
            </div>
        </div>
    </div>
</section>

@if($heroIsOpen)
<script>
    function batchCountdown(targetIso) {
        return {
            target: new Date(targetIso).getTime(),
            days: '{{ $initDaysBn }}',
            hours: '{{ $initHoursBn }}',
            minutes: '{{ $initMinutesBn }}',
            seconds: '{{ $initSecondsBn }}',
            isExpired: false,
            timer: null,
            bnDigits: ['০','১','২','৩','৪','৫','৬','৭','৮','৯'],
            toBn(num) {
                const str = String(Math.max(0, num)).padStart(2, '0');
                return str.replace(/[0-9]/g, d => this.bnDigits[parseInt(d, 10)]);
            },
            init() {
                this.update();
                this.timer = setInterval(() => {
                    this.update();
                }, 1000);
            },
            update() {
                const now = new Date().getTime();
                const distance = this.target - now;
                if (distance <= 0) {
                    this.days = '০০';
                    this.hours = '০০';
                    this.minutes = '০০';
                    this.seconds = '০০';
                    this.isExpired = true;
                    if (this.timer) {
                        clearInterval(this.timer);
                        this.timer = null;
                    }
                    return;
                }
                const d = Math.floor(distance / (1000 * 60 * 60 * 24));
                const h = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                const m = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                const s = Math.floor((distance % (1000 * 60)) / 1000);
                this.days = this.toBn(d);
                this.hours = this.toBn(h);
                this.minutes = this.toBn(m);
                this.seconds = this.toBn(s);
            }
        };
    }
</script>

<!-- Bumped Floating Chip for Free Demo Class Recording (Bottom-Left, mobile & desktop safe) -->
<a id="aba-demo-floating-chip"
   href="#public-class-recordings"
   onclick="event.preventDefault(); document.getElementById('public-class-recordings')?.scrollIntoView({ behavior: 'smooth', block: 'start' });"
   class="fixed bottom-20 left-3.5 sm:bottom-6 sm:left-6 z-40 inline-flex items-center gap-2 sm:gap-2.5 px-3.5 py-2.5 sm:px-4 sm:py-3 rounded-full bg-gradient-to-r from-amber-400 via-yellow-300 to-amber-400 hover:from-amber-300 hover:to-yellow-300 text-slate-950 font-black text-xs sm:text-sm shadow-2xl shadow-amber-500/40 ring-2 ring-white/90 hover:scale-105 active:scale-95 transition-all duration-200 animate-bounce group"
   style="animation-duration: 2.2s;"
   title="ফ্রি ডেমো ক্লাস রেকর্ডিং দেখুন">
    <span class="relative flex h-2.5 w-2.5 shrink-0">
        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-rose-600 opacity-80"></span>
        <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-rose-600"></span>
    </span>
    <span class="w-6 h-6 sm:w-7 sm:h-7 rounded-full bg-slate-950 text-amber-300 flex items-center justify-center shrink-0 group-hover:scale-110 transition-transform shadow-sm">
        <i class="fa-solid fa-play text-[10px] sm:text-xs ml-0.5"></i>
    </span>
    <span class="leading-none tracking-tight">ফ্রি ডেমো ক্লাস দেখুন</span>
    <span class="hidden sm:inline-flex items-center px-1.5 py-0.5 rounded-full bg-rose-600 text-white text-[10px] font-extrabold uppercase">
        ফ্রি
    </span>
</a>
@endif

@endsection
