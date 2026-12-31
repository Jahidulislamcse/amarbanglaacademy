<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>পাসওয়ার্ড রিসেট (SMS OTP) - আমার বাংলা একাডেমি</title>

    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Hind Siliguri', sans-serif; }
    </style>
</head>
<body class="bg-gradient-to-br from-slate-950 via-emerald-950 to-slate-950 text-white antialiased min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-md">
        <div class="text-center mb-6">
            <a href="{{ route('home') }}" class="inline-flex items-center justify-center bg-white rounded-2xl px-4 py-2 shadow-xl">
                <img src="{{ asset('images/AmarBanglaAcademy.png') }}" alt="আমার বাংলা একাডেমি" class="h-11 w-auto object-contain">
            </a>
            <p class="text-xs text-emerald-300 font-semibold tracking-wide mt-2.5">মোবাইল SMS OTP-এর মাধ্যমে পাসওয়ার্ড রিসেট</p>
        </div>

        <div class="bg-white text-slate-800 rounded-3xl shadow-2xl p-6 sm:p-8 border border-white/20 space-y-5">
            <div>
                <h1 class="text-xl font-black text-slate-900 flex items-center gap-2">
                    <i class="fa-solid fa-comment-sms text-emerald-600"></i>
                    <span>পাসওয়ার্ড ভুলে গেছেন?</span>
                </h1>
                <p class="text-xs text-slate-500 mt-1">
                    আপনার নিবন্ধিত মোবাইল নম্বর লিখুন। আমরা SMS-এ ৬ সংখ্যার একটি OTP কোড পাঠিয়ে দেব।
                </p>
            </div>

            @if(session('error'))
                <div class="bg-rose-50 border border-rose-200 text-rose-700 text-xs rounded-xl p-3 flex items-center gap-2">
                    <i class="fa-solid fa-circle-exclamation shrink-0"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            <form method="POST" action="{{ route('password.send-otp') }}" class="space-y-4">
                @csrf
                <div>
                    <label for="phone" class="block text-xs font-bold text-slate-700 mb-1.5">
                        নিবন্ধিত মোবাইল নম্বর <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <i class="fa-solid fa-mobile-screen-button absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
                        <input type="text" id="phone" name="phone" value="{{ old('phone') }}" required autofocus
                               placeholder="যেমন: 017XXXXXXXX"
                               class="w-full pl-10 pr-4 py-2.5 text-sm bg-slate-50 border @error('phone') border-rose-400 @else border-slate-300 @enderror rounded-xl focus:ring-2 focus:ring-emerald-500 outline-none">
                    </div>
                    @error('phone')
                        <p class="text-rose-600 text-xs mt-1 font-semibold">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit"
                        class="w-full py-3 px-4 rounded-xl font-bold text-white bg-gradient-to-r from-emerald-600 to-emerald-700 hover:from-emerald-700 hover:to-emerald-800 shadow-md shadow-emerald-600/30 transition flex items-center justify-center gap-2 text-sm cursor-pointer">
                    <i class="fa-solid fa-paper-plane"></i>
                    <span>SMS-এ OTP পাঠান</span>
                </button>
            </form>

            <div class="pt-4 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                <a href="{{ route('student.login') }}" class="text-emerald-700 font-bold hover:underline inline-flex items-center gap-1">
                    <i class="fa-solid fa-arrow-left text-[10px]"></i>
                    <span>লগইনে ফিরে যান</span>
                </a>
                <a href="{{ route('support.index') }}" class="text-slate-600 hover:text-emerald-700 font-semibold inline-flex items-center gap-1">
                    <i class="fa-solid fa-headset text-emerald-600"></i>
                    <span>সাপোর্ট ডেস্ক</span>
                </a>
            </div>
        </div>
    </div>

    @include('partials.floating-support', ['posClass' => 'bottom-5 right-5'])
</body>
</html>
