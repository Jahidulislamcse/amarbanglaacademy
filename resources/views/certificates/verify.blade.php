<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>সনদপত্র যাচাইকরণ - আমার বাংলা একাডেমি</title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        emerald: {
                            50: '#ecfdf5',
                            100: '#d1fae5',
                            500: '#10b981',
                            600: '#059669',
                            700: '#047857',
                            800: '#065f46',
                            900: '#064e3b',
                            950: '#022c22',
                        },
                        amber: {
                            400: '#fbbf24',
                            500: '#f59e0b',
                            600: '#d97706',
                        }
                    },
                    fontFamily: {
                        sans: ['"Hind Siliguri"', '"Inter"', 'sans-serif'],
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-slate-900 text-slate-100 antialiased font-sans min-h-screen flex flex-col justify-between">

    <!-- Header Navigation -->
    <header class="border-b border-slate-800 bg-slate-950/80 backdrop-blur-md sticky top-0 z-30">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 py-4 flex items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <div class="bg-white rounded-xl p-1.5 shadow-sm shrink-0">
                    <img src="{{ asset('images/AmarBanglaAcademy.png') }}"
                         alt="আমার বাংলা একাডেমি"
                         class="h-8 sm:h-9 w-auto object-contain">
                </div>
                <div class="leading-tight">
                    <div class="text-sm sm:text-base font-extrabold text-white">আমার বাংলা একাডেমি</div>
                    <div class="text-[11px] text-amber-400 font-medium">Journalists Care and Capacity Foundation • No: NC26-7RQ30ZJCBB</div>
                </div>
            </a>

            <div class="flex items-center gap-2">
                @if(auth()->check())
                    <a href="{{ auth()->user()->isAdmin() ? route('admin.certificates.index') : route('student.dashboard') }}"
                       class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 text-xs font-bold transition">
                        <i class="fa-solid fa-gauge-high"></i>
                        <span>{{ auth()->user()->isAdmin() ? 'এডমিন প্যানেল' : 'ড্যাশবোর্ড' }}</span>
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold transition shadow-sm">
                        <i class="fa-solid fa-right-to-bracket"></i>
                        <span>লগইন</span>
                    </a>
                @endif
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-1 max-w-4xl w-full mx-auto px-4 sm:px-6 py-8 sm:py-12">

        <!-- Search Form Card -->
        <div class="bg-slate-950/70 border border-slate-800 rounded-3xl p-6 sm:p-8 shadow-2xl backdrop-blur-md mb-8">
            <div class="text-center max-w-xl mx-auto space-y-2 mb-6">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-bold bg-emerald-950 text-emerald-300 border border-emerald-700/60">
                    <i class="fa-solid fa-shield-halved text-emerald-400"></i>
                    <span>সার্টিফিকেট ভেরিফিকেশন সিস্টেম</span>
                </div>
                <h1 class="text-xl sm:text-2xl lg:text-3xl font-extrabold text-white">
                    সনদপত্রের সত্যতা যাচাই করুন
                </h1>
                <p class="text-xs sm:text-sm text-slate-400">
                    আমার বাংলা একাডেমি কর্তৃক প্রদত্ত অফিসিয়াল সার্টিফিকেটের ইউনিক আইডি দিয়ে সরাসরি যাচাই করুন।
                </p>
            </div>

            <!-- Verification Input Form -->
            <form action="{{ route('certificates.verify') }}" method="GET" class="max-w-xl mx-auto">
                <div class="flex flex-col sm:flex-row items-center gap-2.5">
                    <div class="relative w-full">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-500">
                            <i class="fa-solid fa-qrcode text-base"></i>
                        </div>
                        <input type="text"
                               name="number"
                               value="{{ $searched_number ?? ($certificate->certificate_number ?? '') }}"
                               placeholder="সনদ নম্বর লিখুন (যেমন: ABA-2026-XXXX)"
                               required
                               class="w-full pl-11 pr-4 py-3 bg-slate-900 border border-slate-700 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 rounded-2xl text-white placeholder-slate-500 text-sm font-mono uppercase tracking-wider outline-hidden transition">
                    </div>
                    <button type="submit"
                            class="w-full sm:w-auto px-6 py-3 bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-sm rounded-2xl shadow-lg shadow-emerald-600/30 transition shrink-0 flex items-center justify-center gap-2 cursor-pointer">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <span>যাচাই করুন</span>
                    </button>
                </div>
            </form>
        </div>

        @if($certificate && $certificate->isIssued())
            <!-- ================= VERIFIED SUCCESS RESULT ================= -->
            <div class="bg-gradient-to-b from-slate-950 via-slate-900 to-slate-950 border border-emerald-500/40 rounded-3xl p-6 sm:p-8 shadow-2xl relative overflow-hidden">
                <!-- Verified Decorative Glow -->
                <div class="absolute -right-16 -top-16 w-60 h-60 bg-emerald-500/10 rounded-full blur-3xl pointer-events-none"></div>

                <!-- Verified Badge Banner -->
                <div class="flex flex-col sm:flex-row items-center justify-between gap-4 pb-6 border-b border-slate-800">
                    <div class="flex items-center gap-3.5 text-center sm:text-left">
                        <div class="w-14 h-14 rounded-2xl bg-emerald-500/20 border border-emerald-500/40 text-emerald-400 flex items-center justify-center text-2xl shrink-0 shadow-inner">
                            <i class="fa-solid fa-circle-check"></i>
                        </div>
                        <div>
                            <div class="flex items-center justify-center sm:justify-start gap-2">
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-black uppercase tracking-wider bg-emerald-500 text-slate-950">
                                    VERIFIED & VALID
                                </span>
                                <span class="text-xs text-slate-400 font-mono">{{ $certificate->certificate_number }}</span>
                            </div>
                            <h2 class="text-lg sm:text-xl font-black text-white mt-0.5">
                                অফিসিয়াল সনদপত্র যাচাইকৃত ও বৈধ
                            </h2>
                        </div>
                    </div>

                    <div class="flex items-center gap-2">
                        <a href="{{ route('certificates.show', $certificate->certificate_number) }}" target="_blank"
                           class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs sm:text-sm shadow-md transition">
                            <i class="fa-solid fa-award"></i>
                            <span>সনদপত্র দেখুন</span>
                        </a>
                        <button type="button" onclick="document.getElementById('verifyDownloadWarningModal').classList.remove('hidden')"
                           class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 font-bold text-xs sm:text-sm border border-slate-700 transition cursor-pointer">
                            <i class="fa-solid fa-print"></i>
                            <span>প্রিন্ট / PDF</span>
                        </button>
                    </div>
                </div>

                <!-- Certificate Metadata Details Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 my-6">
                    <!-- Student Name -->
                    <div class="p-4 rounded-2xl bg-slate-900/80 border border-slate-800">
                        <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">শিক্ষার্থীর নাম</div>
                        <div class="text-base sm:text-lg font-extrabold text-white mt-1">{{ $certificate->student_name }}</div>
                        <div class="text-xs text-slate-400 mt-0.5">অফিসিয়ালি নিবন্ধিত শিক্ষার্থী</div>
                    </div>

                    <!-- Course Title -->
                    <div class="p-4 rounded-2xl bg-slate-900/80 border border-slate-800">
                        <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">কোর্স ও ব্যাচ</div>
                        <div class="text-base sm:text-lg font-extrabold text-emerald-300 mt-1">{{ $certificate->course?->bangla_title ?? $certificate->course_title }}</div>
                        <div class="text-xs text-amber-400 mt-0.5 font-medium">
                            ব্যাচ: {{ $certificate->batch?->name ?? $certificate->batch_name ?? '১ম ব্যাচ' }}
                            @if($certificate->batch?->display_code)
                                <span class="ml-1.5 px-2 py-0.5 rounded bg-slate-800 text-emerald-300 font-mono text-[10px] border border-slate-700">{{ $certificate->batch->display_code }}</span>
                            @endif
                        </div>
                    </div>

                    <!-- Issue Date & Certificate ID -->
                    <div class="p-4 rounded-2xl bg-slate-900/80 border border-slate-800">
                        <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">সনদ আইডি ও ইস্যু তারিখ</div>
                        <div class="text-sm sm:text-base font-extrabold font-mono text-amber-400 mt-1">{{ $certificate->certificate_number }}</div>
                        <div class="text-xs text-slate-300 mt-0.5">ইস্যু করা হয়েছে: {{ $certificate->formatted_issue_date_bn }}</div>
                    </div>

                    <!-- Performance & Attendance -->
                    <div class="p-4 rounded-2xl bg-slate-900/80 border border-slate-800">
                        <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">মূল্যায়ন ও উপস্থিতি</div>
                        <div class="text-sm sm:text-base font-extrabold text-white mt-1">{{ $certificate->grade_text ?? 'কৃতিত্বের সাথে উত্তীর্ণ' }}</div>
                        <div class="text-xs text-emerald-400 mt-0.5">
                            @if($certificate->attendance_percentage)
                                ক্লাসে উপস্থিতি: {{ $certificate->attendance_percentage }}% (সন্তোষজনক)
                            @else
                                কোর্স সমাপনী সফল
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Issuing Authorities Endorsement Box -->
                <div class="p-4 rounded-2xl bg-emerald-950/40 border border-emerald-900/60 flex flex-col sm:flex-row items-center justify-between gap-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-white p-1 flex items-center justify-center shrink-0">
                            <img src="{{ asset('images/AmarBanglaAcademy.png') }}" alt="" class="h-6 w-auto object-contain">
                        </div>
                        <div class="text-xs">
                            <div class="font-bold text-white">আমার বাংলা একাডেমি • Journalists Care and Capacity Foundation</div>
                            <div class="text-emerald-300 font-mono text-[11px]">RJSC Reg. / Clearance No: NC26-7RQ30ZJCBB</div>
                        </div>
                    </div>

                    <div class="text-xs text-slate-400 text-center sm:text-right font-medium">
                        স্বাক্ষরিত: সাংবাদিক নাজীর আহম্মেদ খান ও প্রশিক্ষক পরিষদ
                    </div>
                </div>

            </div>

            <!-- Download Warning Modal -->
            <div id="verifyDownloadWarningModal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-xs">
                <div class="w-full max-w-md rounded-2xl bg-slate-900 border border-amber-500/40 shadow-2xl p-6 space-y-4 text-slate-100">
                    <div class="flex items-start gap-3">
                        <div class="w-11 h-11 rounded-xl bg-amber-500/20 text-amber-400 flex items-center justify-center text-xl shrink-0">
                            <i class="fa-solid fa-triangle-exclamation"></i>
                        </div>
                        <div>
                            <h3 class="text-base font-black text-white">সার্টিফিকেট ডাউনলোড সংক্রান্ত পরামর্শ</h3>
                            <p class="text-xs sm:text-sm text-slate-300 mt-1.5 leading-relaxed">
                                Journalists Care and Capacity Foundation (NC26-7RQ30ZJCBB)-এর অনুমোদন সম্পূর্ণরূপে সম্পন্ন হয়ে সনদপত্রে যুক্ত হওয়ার পর সার্টিফিকেটটি ডাউনলোড করার জন্য আমরা পরামর্শ দিচ্ছি।
                            </p>
                        </div>
                    </div>
                    <div class="flex flex-col sm:flex-row items-center justify-end gap-2 pt-2 border-t border-slate-800">
                        <button type="button" onclick="document.getElementById('verifyDownloadWarningModal').classList.add('hidden')"
                                class="w-full sm:w-auto px-4 py-2 rounded-xl border border-slate-700 text-xs font-bold text-slate-300 hover:bg-slate-800 transition cursor-pointer">
                            বাতিল করুন
                        </button>
                        <a href="{{ route('certificates.download', $certificate->certificate_number) }}" target="_blank"
                           onclick="document.getElementById('verifyDownloadWarningModal').classList.add('hidden')"
                           class="w-full sm:w-auto text-center px-4 py-2 rounded-xl bg-amber-500 hover:bg-amber-600 text-slate-950 text-xs font-extrabold shadow transition">
                            <i class="fa-solid fa-print mr-1"></i> তবুও প্রিন্ট / ডাউনলোড করুন
                        </a>
                    </div>
                </div>
            </div>

        @elseif($certificate && $certificate->isRevoked())
            <!-- ================= REVOKED NOTICE ================= -->
            <div class="bg-slate-950/90 border border-amber-600/40 rounded-3xl p-6 sm:p-8 text-center space-y-4">
                <div class="w-16 h-16 rounded-full bg-amber-500/20 text-amber-400 flex items-center justify-center text-3xl mx-auto">
                    <i class="fa-solid fa-circle-exclamation"></i>
                </div>
                <h2 class="text-xl font-bold text-white">সনদপত্রটি বর্তমানে বাতিল (Revoked) রয়েছে</h2>
                <p class="text-sm text-slate-400 max-w-md mx-auto">
                    সনদ আইডি: <strong class="text-amber-400 font-mono">{{ $certificate->certificate_number }}</strong>।
                    প্রশাসনিক কারণে এই সনদপত্রটির সক্রিয়তা প্রত্যাহার করা হয়েছে। বিস্তারিত জানতে একাডেমি কর্তৃপক্ষের সাথে যোগাযোগ করুন।
                </p>
                <div class="pt-2">
                    <a href="https://wa.me/8801332549549" target="_blank"
                       class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-emerald-600 text-white font-bold text-xs">
                        <i class="fa-brands fa-whatsapp text-sm"></i>
                        <span>হেল্পলাইনে যোগাযোগ করুন</span>
                    </a>
                </div>
            </div>

        @elseif(!empty($searched_number))
            <!-- ================= NOT FOUND WARNING ================= -->
            <div class="bg-slate-950/90 border border-rose-600/40 rounded-3xl p-6 sm:p-8 text-center space-y-4">
                <div class="w-16 h-16 rounded-full bg-rose-500/20 text-rose-400 flex items-center justify-center text-3xl mx-auto">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                </div>
                <div>
                    <h2 class="text-xl font-bold text-white">সনদপত্রটি খুঁজে পাওয়া যায়নি</h2>
                    <p class="text-xs text-rose-400 font-mono mt-1">আইডি: {{ $searched_number }}</p>
                </div>
                <p class="text-sm text-slate-400 max-w-lg mx-auto">
                    প্রদত্ত সনদ নম্বরটি আমাদের অফিসিয়াল ডাটাবেজে পাওয়া যায়নি। অনুগ্রহ করে সনদের বানান বা আইডি পুনরায় চেক করে ইনপুট দিন অথবা একাডেমি কর্তৃপক্ষের সহায়তা নিন।
                </p>
                <div class="pt-2 flex items-center justify-center gap-3">
                    <a href="{{ route('certificates.verify') }}"
                       class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 font-bold text-xs transition">
                        <i class="fa-solid fa-rotate-left"></i>
                        <span>পুনরায় চেষ্টা করুন</span>
                    </a>
                    <a href="https://wa.me/8801332549549" target="_blank"
                       class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs transition">
                        <i class="fa-brands fa-whatsapp"></i>
                        <span>সহায়তা নিন</span>
                    </a>
                </div>
            </div>

        @else
            <!-- Default Guidelines when visiting /certificates/verify without parameters -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="p-5 rounded-2xl bg-slate-950/60 border border-slate-800 text-center space-y-2">
                    <div class="w-10 h-10 rounded-xl bg-emerald-500/20 text-emerald-400 flex items-center justify-center mx-auto text-lg">
                        <i class="fa-solid fa-qrcode"></i>
                    </div>
                    <div class="font-bold text-white text-sm">QR কোড স্ক্যানিং</div>
                    <div class="text-xs text-slate-400">সনদপত্রে থাকা কিউআর কোড স্ক্যান করলে সরাসরি এই পাতায় ভেরিফিকেশন ফলাফল প্রদর্শিত হবে।</div>
                </div>

                <div class="p-5 rounded-2xl bg-slate-950/60 border border-slate-800 text-center space-y-2">
                    <div class="w-10 h-10 rounded-xl bg-amber-500/20 text-amber-400 flex items-center justify-center mx-auto text-lg">
                        <i class="fa-solid fa-award"></i>
                    </div>
                    <div class="font-bold text-white text-sm">আমার বাংলা একাডেমি</div>
                    <div class="text-xs text-slate-400">প্রতিটি সার্টিফিকেট আমার বাংলা একাডেমির অফিসিয়াল রেকর্ড দ্বারা স্বীকৃত ও যাচাইযোগ্য।</div>
                </div>

                <div class="p-5 rounded-2xl bg-slate-950/60 border border-slate-800 text-center space-y-2">
                    <div class="w-10 h-10 rounded-xl bg-blue-500/20 text-blue-400 flex items-center justify-center mx-auto text-lg">
                        <i class="fa-solid fa-fingerprint"></i>
                    </div>
                    <div class="font-bold text-white text-sm">ইউনিক সিকিউরিটি কোড</div>
                    <div class="text-xs text-slate-400">কোনো প্রকার নকল বা জালিয়াতি রোধে প্রতিটি সনদে স্বতন্ত্র সিকিউরিটি নম্বর সংরক্ষিত রয়েছে।</div>
                </div>
            </div>
        @endif

    </main>

    <!-- Footer -->
    <footer class="border-t border-slate-800 py-6 text-center text-xs text-slate-500">
        <div class="max-w-5xl mx-auto px-4 space-y-1">
            <div>&copy; {{ date('Y') }} আমার বাংলা একাডেমি • Journalists Care and Capacity Foundation (Reg. No: NC26-7RQ30ZJCBB)। সর্বস্বত্ব সংরক্ষিত।</div>
            <div>ব্যবস্থাপনায়: সাংবাদিক নাজীর আহম্মেদ খান | হটলাইন: ০১৩৩২-৫৪৯৫৪৯</div>
        </div>
    </footer>

</body>
</html>
