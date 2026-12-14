<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>সনদপত্র - {{ $certificate->student_name }} ({{ $certificate->certificate_number }}) - আমার বাংলা একাডেমি</title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700;800;900&family=Great+Vibes&family=Hind+Siliguri:wght@400;500;600;700;800&family=Playfair+Display:ital,wght@0,600;0,700;0,800;1,600&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        @page {
            size: A4 landscape;
            margin: 0;
        }

        body {
            font-family: 'Hind Siliguri', sans-serif;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        .font-english-title {
            font-family: 'Cinzel', serif;
        }

        .font-serif-title {
            font-family: 'Playfair Display', serif;
        }

        .font-signature {
            font-family: 'Great Vibes', cursive;
        }

        /* Landscape A4 exact dimensions: 297mm x 210mm with 5mm safe print frame */
        .cert-container {
            width: 297mm;
            height: 210mm;
            max-width: 297mm;
            max-height: 210mm;
            margin: 0 auto;
            padding: 5mm;
            position: relative;
            background: #ffffff;
            box-sizing: border-box;
            overflow: hidden;
        }

        @media screen {
            body {
                background: #0f172a;
                padding-bottom: 3rem;
            }
            .cert-wrapper {
                box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.45);
            }
        }

        @media print {
            html, body {
                width: 297mm !important;
                height: 210mm !important;
                background: #ffffff !important;
                padding: 0 !important;
                margin: 0 !important;
                overflow: hidden !important;
            }
            .no-print {
                display: none !important;
            }
            main.cert-print-main {
                padding: 0 !important;
                margin: 0 !important;
                width: 297mm !important;
                height: 210mm !important;
                display: block !important;
            }
            .cert-wrapper {
                width: 297mm !important;
                height: 210mm !important;
                margin: 0 !important;
                padding: 0 !important;
                box-shadow: none !important;
                border-radius: 0 !important;
            }
            .cert-container {
                width: 297mm !important;
                height: 210mm !important;
                max-width: 297mm !important;
                max-height: 210mm !important;
                padding: 5mm !important;
                margin: 0 !important;
                page-break-after: avoid;
                page-break-inside: avoid;
            }
        }

        /* Luxury Certificate Border Pattern */
        .cert-outer-border {
            border: 4px solid #b45309; /* amber-700 */
            padding: 8px;
            background: #ffffff;
            width: 100%;
            height: 100%;
            box-sizing: border-box;
        }

        .cert-inner-border {
            border: 2px solid #92400e; /* antique bronze-brown */
            padding: 14px 18px;
            position: relative;
            width: 100%;
            height: 100%;
            box-sizing: border-box;
            background: radial-gradient(ellipse at center, #fffef9 0%, #fdf9ee 55%, #f6eddb 100%);
            overflow: hidden;
        }

        .cert-inner-hairline {
            position: absolute;
            inset: 5px;
            border: 1px dashed rgba(180, 83, 9, 0.35);
            pointer-events: none;
            z-index: 1;
        }

        .corner-ornament {
            position: absolute;
            width: 48px;
            height: 48px;
            border-color: #d97706;
            pointer-events: none;
        }
        .corner-tl { top: 6px; left: 6px; border-top: 3px double #d97706; border-left: 3px double #d97706; }
        .corner-tr { top: 6px; right: 6px; border-top: 3px double #d97706; border-right: 3px double #d97706; }
        .corner-bl { bottom: 6px; left: 6px; border-bottom: 3px double #d97706; border-left: 3px double #d97706; }
        .corner-br { bottom: 6px; right: 6px; border-bottom: 3px double #d97706; border-right: 3px double #d97706; }

        .gold-seal {
            background: radial-gradient(circle at 35% 35%, #fef08a 0%, #eab308 30%, #ca8a04 70%, #854d0e 100%);
            box-shadow: 0 4px 14px rgba(202, 138, 4, 0.4);
        }
    </style>
</head>
<body class="text-slate-800 antialiased">

    <!-- Top Floating Toolbar (Hidden during Print) -->
    <header class="no-print bg-slate-900 border-b border-slate-800 sticky top-0 z-50 px-4 py-3 text-white">
        <div class="max-w-6xl mx-auto flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                @if(auth()->check() && auth()->user()->isAdmin())
                    <a href="{{ route('admin.certificates.index') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-xs font-bold text-slate-200 transition">
                        <i class="fa-solid fa-arrow-left"></i> এডমিন সার্টিফিকেটে ফিরুন
                    </a>
                @elseif(auth()->check())
                    <a href="{{ route('student.dashboard') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-xs font-bold text-slate-200 transition">
                        <i class="fa-solid fa-arrow-left"></i> ড্যাশবোর্ডে ফিরুন
                    </a>
                @else
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-xs font-bold text-slate-200 transition">
                        <i class="fa-solid fa-house"></i> হোমপেজ
                    </a>
                @endif
                <span class="text-xs text-slate-400 font-mono hidden sm:inline">সনদ আইডি: <strong class="text-amber-400">{{ $certificate->certificate_number }}</strong></span>
            </div>

            <div class="flex items-center gap-2">
                <a href="{{ $certificate->verification_url }}" target="_blank"
                   class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-emerald-950 hover:bg-emerald-900 text-emerald-300 border border-emerald-700/60 text-xs font-bold transition">
                    <i class="fa-solid fa-shield-check"></i> অনলাইন যাচাই
                </a>
                <button type="button" onclick="navigator.clipboard.writeText('{{ $certificate->verification_url }}'); alert('ভেরিফিকেশন লিংক কপি করা হয়েছে!');"
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-200 text-xs font-bold transition">
                    <i class="fa-regular fa-copy"></i> লিংক কপি
                </button>
                <button type="button" onclick="openPhotocardModal('certPhotocardModal')"
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-extrabold shadow-sm transition cursor-pointer">
                    <i class="fa-solid fa-camera-retro"></i> ফটোকার্ড তৈরি করুন
                </button>
                <button type="button" onclick="openDownloadWarningModal()"
                        class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-lg bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-600 hover:to-amber-700 text-slate-950 text-xs font-extrabold shadow-md transition cursor-pointer">
                    <i class="fa-solid fa-print"></i> প্রিন্ট / PDF সংরক্ষণ
                </button>
            </div>
        </div>
    </header>

    <!-- Certificate Sheet Canvas (Exact Landscape Layout) -->
    <main class="cert-print-main py-4 sm:py-8 px-2 flex justify-center">
        <div class="cert-wrapper bg-white rounded-lg overflow-hidden">
            <div class="cert-container">
                <div class="cert-outer-border">
                    <div class="cert-inner-border h-full flex flex-col justify-between relative">

                    <!-- Premium Vector Guilloche & Warm Golden Parchment Texture -->
                    <svg class="absolute inset-0 w-full h-full pointer-events-none z-0" xmlns="http://www.w3.org/2000/svg" width="100%" height="100%">
                        <defs>
                            <pattern id="certGuilloche" width="64" height="64" patternUnits="userSpaceOnUse">
                                <circle cx="32" cy="32" r="28" fill="none" stroke="#b45309" stroke-width="0.4" stroke-opacity="0.08"/>
                                <circle cx="32" cy="32" r="20" fill="none" stroke="#78350f" stroke-width="0.35" stroke-opacity="0.07"/>
                                <circle cx="0" cy="0" r="28" fill="none" stroke="#b45309" stroke-width="0.35" stroke-opacity="0.06"/>
                                <circle cx="64" cy="0" r="28" fill="none" stroke="#b45309" stroke-width="0.35" stroke-opacity="0.06"/>
                                <circle cx="0" cy="64" r="28" fill="none" stroke="#b45309" stroke-width="0.35" stroke-opacity="0.06"/>
                                <circle cx="64" cy="64" r="28" fill="none" stroke="#b45309" stroke-width="0.35" stroke-opacity="0.06"/>
                                <path d="M32 0 L64 32 L32 64 L0 32 Z" fill="none" stroke="#d97706" stroke-width="0.35" stroke-opacity="0.075"/>
                            </pattern>
                            <radialGradient id="certVignette" cx="50%" cy="50%" r="65%">
                                <stop offset="0%" stop-color="#ffffff" stop-opacity="0.4"/>
                                <stop offset="70%" stop-color="#fef3c7" stop-opacity="0.1"/>
                                <stop offset="100%" stop-color="#b45309" stop-opacity="0.07"/>
                            </radialGradient>
                        </defs>
                        <rect width="100%" height="100%" fill="url(#certGuilloche)"/>
                        <rect width="100%" height="100%" fill="url(#certVignette)"/>
                    </svg>
                    <div class="cert-inner-hairline"></div>

                    <!-- Corner Ornaments -->
                    <div class="corner-ornament corner-tl"></div>
                    <div class="corner-ornament corner-tr"></div>
                    <div class="corner-ornament corner-bl"></div>
                    <div class="corner-ornament corner-br"></div>

                    <!-- Watermark Logo Overlay in Center Background -->
                    <div class="absolute inset-0 flex items-center justify-center opacity-[0.09] pointer-events-none z-0">
                        <img src="{{ asset('images/AmarBanglaAcademy.png') }}" alt="" class="w-[620px] h-auto">
                    </div>

                    <!-- ================= HEADER SECTION ================= -->
                    <div class="relative z-10 pt-2 px-6">
                        <div class="flex items-center justify-between gap-4">
                            <!-- Left Academy Logo -->
                            <div class="w-40 flex items-center gap-2">
                                <img src="{{ asset('images/AmarBanglaAcademy.png') }}"
                                     alt="আমার বাংলা একাডেমি"
                                     class="h-12 w-auto object-contain">
                            </div>

                            <!-- Center Academy & Organization Title -->
                            <div class="text-center flex-1">
                                <div class="text-[10px] uppercase tracking-[0.18em] font-extrabold text-amber-800">
                                    Journalists Care and Capacity Foundation
                                </div>
                                <h1 class="text-2xl sm:text-3xl font-black text-emerald-900 tracking-tight mt-0.5">
                                    আমার বাংলা একাডেমি
                                </h1>
                                <div class="flex items-center justify-center gap-2 mt-1">
                                    <span class="h-px w-8 bg-amber-600"></span>
                                    <p class="text-[11px] font-bold text-slate-700">
                                        RJSC Reg. / Clearance No: <span class="font-mono text-emerald-900 font-extrabold">NC26-7RQ30ZJCBB</span>
                                    </p>
                                    <span class="h-px w-8 bg-amber-600"></span>
                                </div>
                            </div>

                            <!-- Right QR Code & Certificate ID -->
                            <div class="w-40 flex flex-col items-end">
                                <div class="bg-white p-1 rounded-md border border-slate-300 shadow-2xs">
                                    <img src="{{ $certificate->qr_code_url }}"
                                         alt="QR Verification"
                                         class="w-16 h-16 object-contain">
                                </div>
                                <span class="text-[10px] font-mono font-bold text-slate-600 mt-1 tracking-wider">
                                    {{ $certificate->certificate_number }}
                                </span>
                            </div>
                        </div>

                        <!-- Certificate Main Title Ribbon -->
                        <div class="text-center mt-3">
                            <div class="inline-block relative">
                                <div class="font-english-title text-xl sm:text-2xl font-black text-amber-700 tracking-[0.2em] uppercase">
                                    Certificate of Completion
                                </div>
                                <div class="text-xs font-bold text-emerald-800 tracking-[0.3em] uppercase -mt-0.5">
                                    কোর্স সমাপনী সনদপত্র
                                </div>
                                <div class="w-48 h-0.5 bg-gradient-to-r from-transparent via-amber-600 to-transparent mx-auto mt-1"></div>
                            </div>
                        </div>
                    </div>

                    <!-- ================= BODY / RECIPIENT SECTION ================= -->
                    <div class="relative z-10 text-center px-12 sm:px-16 my-auto py-2">
                        <p class="text-xs font-medium text-slate-600 italic">
                            এই মর্মে প্রত্যয়ন করা যাচ্ছে যে / This is to certify that
                        </p>

                        <!-- Student Name -->
                        <div class="my-2.5">
                            <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-900 font-serif-title tracking-wide inline-block border-b-2 border-amber-600/60 pb-1 px-6">
                                {{ $certificate->student_name }}
                            </h2>
                        </div>

                        @php
                            $certBatchName = $certificate->batch?->name ?? $certificate->batch_name ?? '১ম ব্যাচ';
                            $certBatchCode = $certificate->batch?->display_code;
                        @endphp
                        <!-- Course Completion Statement -->
                        <p class="text-xs sm:text-sm text-slate-700 max-w-3xl mx-auto leading-relaxed mt-2">
                            সফলতার সাথে <strong>Journalists Care and Capacity Foundation</strong> (রেজি./ছাড়পত্র নং: <span class="font-mono font-bold text-slate-800">NC26-7RQ30ZJCBB</span>)-এর অধীনে <strong>আমার বাংলা একাডেমি</strong> কর্তৃক পরিচালিত ১ মাস মেয়াদী
                            <strong class="text-emerald-900 font-extrabold">"{{ $certificate->course?->bangla_title ?? $certificate->course_title }}"</strong>
                            কোর্সের তাত্ত্বিক ও ব্যবহারিক প্রশিক্ষণ (ব্যাচ: {{ $certBatchName }}@if($certBatchCode) &bull; <span class="font-mono text-emerald-800 font-bold">{{ $certBatchCode }}</span>@endif) সাফল্যের সাথে সম্পন্ন করেছেন।
                        </p>

                        <!-- Performance & Issue Date Pill -->
                        <div class="mt-3.5 flex items-center justify-center gap-4 flex-wrap text-xs">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-100/80 text-emerald-900 border border-emerald-300 font-bold">
                                <i class="fa-solid fa-award text-amber-600"></i>
                                <span>মূল্যায়ন: {{ $certificate->grade_text ?? 'কৃতিত্বের সাথে উত্তীর্ণ' }}</span>
                            </span>
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-slate-100 text-slate-700 border border-slate-300 font-bold">
                                <i class="fa-regular fa-calendar text-slate-600"></i>
                                <span>ইস্যুর তারিখ: {{ $certificate->formatted_issue_date_bn }}</span>
                            </span>
                        </div>
                    </div>

                    <!-- ================= FOOTER / SIGNATURES SECTION ================= -->
                    <div class="relative z-10 px-10 pb-1 mt-8 pt-4 space-y-1.5">
                        <!-- 3 Instructor Signatures -->
                        <div class="grid grid-cols-3 items-end gap-4 text-center">

                            <!-- Signatory 1: Lead Manager & Senior Crime Reporter -->
                            <div class="space-y-0.5">
                                <div class="h-6 flex items-end justify-center font-signature text-base text-slate-800">
                                    Nazir Ahmed Khan
                                </div>
                                <div class="w-28 h-px bg-slate-400 mx-auto"></div>
                                <div class="font-bold text-[11px] text-slate-900 leading-tight">
                                    সাংবাদিক নাজীর আহম্মেদ খান
                                </div>
                                <div class="text-[9px] text-slate-600 leading-tight">
                                    ব্যবস্থাপক ও প্রধান প্রশিক্ষক<br>
                                    আমার বাংলা একাডেমি &bull; JCCF
                                </div>
                            </div>

                            <!-- Signatory 2: Supreme Court Advocate & Trainer -->
                            <div class="space-y-0.5">
                                <div class="h-6 flex items-end justify-center font-signature text-base text-slate-800">
                                    Mehedi Hasan
                                </div>
                                <div class="w-28 h-px bg-slate-400 mx-auto"></div>
                                <div class="font-bold text-[11px] text-slate-900 leading-tight">
                                    ব্যারিস্টার মেহেদী হাসান
                                </div>
                                <div class="text-[9px] text-slate-600 leading-tight">
                                    প্রশিক্ষক ও অ্যাডভোকেট<br>
                                    বাংলাদেশ সুপ্রিম কোর্ট
                                </div>
                            </div>

                            <!-- Signatory 3: TV News Presenter & Trainer -->
                            <div class="space-y-0.5">
                                <div class="h-6 flex items-end justify-center font-signature text-base text-slate-800">
                                    Ariful Haq Sorkar
                                </div>
                                <div class="w-28 h-px bg-slate-400 mx-auto"></div>
                                <div class="font-bold text-[11px] text-slate-900 leading-tight">
                                    আরিফুল হক সরকার
                                </div>
                                <div class="text-[9px] text-slate-600 leading-tight">
                                    প্রশিক্ষক ও সংবাদ উপস্থাপক<br>
                                    আমার বাংলা একাডেমি
                                </div>
                            </div>

                        </div>

                        <!-- Bottom Seal & Online Verification Strip -->
                        <div class="flex items-center justify-center gap-2 pt-0.5">
                            <div class="gold-seal w-9 h-9 rounded-full flex items-center justify-center border border-amber-300 p-0.5 relative shadow-inner shrink-0">
                                <div class="w-full h-full rounded-full border border-dashed border-amber-900/60 flex flex-col items-center justify-center text-center text-amber-950">
                                    <i class="fa-solid fa-award text-[10px] text-amber-950"></i>
                                    <span class="text-[4px] font-black uppercase tracking-tighter leading-none">
                                        JCCF • VERIFIED
                                    </span>
                                </div>
                            </div>
                            <div class="text-[8.5px] font-medium text-slate-500">
                                অনলাইন ভেরিফিকেশন: <span class="font-mono text-emerald-800 font-bold">{{ route('certificates.verify', $certificate->certificate_number) }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Download / Print Authorization Warning Modal -->
    <div id="downloadWarningModal" class="no-print hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-xs">
        <div class="w-full max-w-md rounded-2xl bg-white border border-amber-300 shadow-2xl p-6 space-y-4 text-slate-800">
            <div class="flex items-start gap-3">
                <div class="w-11 h-11 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center text-xl shrink-0">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                </div>
                <div>
                    <h3 class="text-base font-black text-slate-900">সার্টিফিকেট ডাউনলোড সংক্রান্ত পরামর্শ</h3>
                    <p class="text-xs sm:text-sm text-slate-600 mt-1.5 leading-relaxed">
                        ন্যাশনাল জার্নালিস্ট ক্লাব-এর অনুমোদন সম্পূর্ণরূপে সম্পন্ন হয়ে সনদপত্রে যুক্ত হওয়ার পর সার্টিফিকেটটি ডাউনলোড করার জন্য আমরা পরামর্শ দিচ্ছি।
                    </p>
                </div>
            </div>
            <div class="flex flex-col sm:flex-row items-center justify-end gap-2 pt-2 border-t border-slate-100">
                <button type="button" onclick="closeDownloadWarningModal()"
                        class="w-full sm:w-auto px-4 py-2 rounded-xl border border-slate-300 text-xs font-bold text-slate-700 hover:bg-slate-50 transition cursor-pointer">
                    বাতিল করুন
                </button>
                <button type="button" onclick="proceedCertificatePrint()"
                        class="w-full sm:w-auto px-4 py-2 rounded-xl bg-amber-500 hover:bg-amber-600 text-slate-950 text-xs font-extrabold shadow transition cursor-pointer">
                    <i class="fa-solid fa-print mr-1"></i> তবুও প্রিন্ট / ডাউনলোড করুন
                </button>
            </div>
        </div>
    </div>

    <script>
        function openDownloadWarningModal() {
            document.getElementById('downloadWarningModal').classList.remove('hidden');
        }
        function closeDownloadWarningModal() {
            document.getElementById('downloadWarningModal').classList.add('hidden');
        }
        function proceedCertificatePrint() {
            closeDownloadWarningModal();
            window.print();
        }
    </script>

    <x-photocard-generator
        modalId="certPhotocardModal"
        :studentName="$certificate->student_name"
        :courseTitle="$certificate->course?->bangla_title ?? $certificate->course_title"
        :batchName="$certificate->batch?->name ?? $certificate->batch_name ?? '১ম ব্যাচ'"
        :certificateNumber="$certificate->certificate_number"
    />

    @if($autoPrint ?? false)
    <script>
        window.addEventListener('load', function() {
            setTimeout(function() {
                window.print();
            }, 600);
        });
    </script>
    @endif

</body>
</html>
