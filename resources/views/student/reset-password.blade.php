<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>নতুন পাসওয়ার্ড সেট করুন - আমার বাংলা একাডেমি</title>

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
            <p class="text-xs text-emerald-300 font-semibold tracking-wide mt-2.5">OTP যাচাই ও নতুন পাসওয়ার্ড সেট</p>
        </div>

        <div class="bg-white text-slate-800 rounded-3xl shadow-2xl p-6 sm:p-8 border border-white/20 space-y-5">
            <div>
                <h1 class="text-xl font-black text-slate-900 flex items-center gap-2">
                    <i class="fa-solid fa-key text-emerald-600"></i>
                    <span>নতুন পাসওয়ার্ড সেট করুন</span>
                </h1>
                <p class="text-xs text-slate-500 mt-1">
                    আপনার মোবাইলে প্রাপ্ত ৬ সংখ্যার OTP কোড ও নতুন পাসওয়ার্ড লিখুন।
                </p>
            </div>

            @if(session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs rounded-xl p-3 flex items-center gap-2">
                    <i class="fa-solid fa-circle-check shrink-0"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="phone" class="block text-xs font-bold text-slate-700 mb-1">মোবাইল নম্বর</label>
                    <input type="text" id="phone" name="phone" value="{{ old('phone', $phone) }}" required
                           class="w-full px-3.5 py-2.5 text-sm bg-slate-50 border @error('phone') border-rose-400 @else border-slate-300 @enderror rounded-xl focus:ring-2 focus:ring-emerald-500 outline-none font-mono">
                    @error('phone')
                        <p class="text-rose-600 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="otp" class="block text-xs font-bold text-slate-700 mb-1">৬ সংখ্যার OTP কোড <span class="text-rose-500">*</span></label>
                    <input type="text" id="otp" name="otp" value="{{ old('otp') }}" maxlength="6" required autofocus
                           placeholder="যেমন: 123456"
                           class="w-full px-3.5 py-2.5 text-sm bg-slate-50 border @error('otp') border-rose-400 @else border-slate-300 @enderror rounded-xl focus:ring-2 focus:ring-emerald-500 outline-none font-mono tracking-widest text-center font-bold">
                    @error('otp')
                        <p class="text-rose-600 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-xs font-bold text-slate-700 mb-1">নতুন পাসওয়ার্ড <span class="text-rose-500">*</span></label>
                    <input type="password" id="password" name="password" required
                           placeholder="কমপক্ষে ৬ অক্ষর"
                           class="w-full px-3.5 py-2.5 text-sm bg-slate-50 border @error('password') border-rose-400 @else border-slate-300 @enderror rounded-xl focus:ring-2 focus:ring-emerald-500 outline-none">
                    @error('password')
                        <p class="text-rose-600 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-xs font-bold text-slate-700 mb-1">পাসওয়ার্ড নিশ্চিত করুন <span class="text-rose-500">*</span></label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required
                           placeholder="পুনরায় নতুন পাসওয়ার্ড লিখুন"
                           class="w-full px-3.5 py-2.5 text-sm bg-slate-50 border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500 outline-none">
                </div>

                <button type="submit"
                        class="w-full py-3 px-4 rounded-xl font-bold text-white bg-gradient-to-r from-emerald-600 to-emerald-700 hover:from-emerald-700 hover:to-emerald-800 shadow-md shadow-emerald-600/30 transition flex items-center justify-center gap-2 text-sm cursor-pointer">
                    <i class="fa-solid fa-check-double"></i>
                    <span>পাসওয়ার্ড পরিবর্তন করুন</span>
                </button>
            </form>

            <div class="pt-4 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                <a href="{{ route('password.request') }}" class="text-amber-700 font-bold hover:underline">
                    পুনরায় OTP পাঠান
                </a>
                <a href="{{ route('student.login') }}" class="text-emerald-700 font-bold hover:underline">
                    লগইনে ফিরে যান
                </a>
            </div>
        </div>
    </div>

    @include('partials.floating-support', ['posClass' => 'bottom-5 right-5'])
</body>
</html>
