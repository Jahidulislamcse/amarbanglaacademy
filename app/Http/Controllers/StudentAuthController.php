<?php

namespace App\Http\Controllers;

use App\Models\PasswordOtp;
use App\Models\User;
use App\Services\AdibartaSmsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class StudentAuthController extends Controller
{
    /**
     * Show Student Login Form
     */
    public function showLoginForm()
    {
        if (Auth::check()) {
            if (Auth::user()->isAdmin()) {
                return redirect()->route('admin.students');
            }
            return redirect()->route('student.dashboard');
        }

        return view('student.login');
    }

    /**
     * Handle Student / General User Login
     */
    public function login(Request $request)
    {
        $validated = $request->validate([
            'login_id' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'login_id.required' => 'ইউজার আইডি, মোবাইল নম্বর বা ইমেইল লিখুন।',
            'password.required' => 'পাসওয়ার্ড প্রদান করুন।',
        ]);

        $loginId = trim($validated['login_id']);
        $password = $validated['password'];
        $remember = $request->boolean('remember');

        // Look up by username, phone, or email
        $user = User::where(function ($q) use ($loginId) {
            $q->where('email', $loginId)
              ->orWhere('phone', $loginId)
              ->orWhere('username', $loginId);
        })->first();

        // Also handle phone with/without country code 880
        if (!$user && (str_starts_with($loginId, '01') || str_starts_with($loginId, '8801'))) {
            $cleanPhone = preg_replace('/[^0-9]/', '', $loginId);
            $localPhone = str_starts_with($cleanPhone, '880') ? substr($cleanPhone, 2) : $cleanPhone;
            $intlPhone = '880' . ltrim($localPhone, '0');

            $user = User::where(function ($q) use ($localPhone, $intlPhone) {
                $q->where('phone', $localPhone)
                  ->orWhere('phone', $intlPhone)
                  ->orWhere('username', $localPhone)
                  ->orWhere('username', $intlPhone);
            })->first();
        }

        if ($user && Hash::check($password, $user->password)) {
            Auth::login($user, $remember);
            $request->session()->regenerate();

            if ($user->isAdmin()) {
                return redirect()->intended(route('admin.students'))
                    ->with('success', 'স্বাগতম এডমিন! আপনি এডমিন প্যানেলে প্রবেশ করেছেন।');
            }

            return redirect()->intended(route('student.dashboard'))
                ->with('success', 'স্বাগতম ' . $user->name . '! আপনি সফলভাবে স্টুডেন্ট পোর্টালে প্রবেশ করেছেন।');
        }

        return back()
            ->withInput($request->only('login_id', 'remember'))
            ->withErrors([
                'login_id' => 'প্রদত্ত ইউজার আইডি বা পাসওয়ার্ড সঠিক নয়। অনুগ্রহ করে পুনরায় যাচাই করুন।',
            ]);
    }

    /**
     * Handle Student Logout
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('student.login')
            ->with('success', 'আপনি সফলভাবে লগআউট হয়েছেন।');
    }

    /**
     * Show Forgot Password (Phone OTP) Form
     */
    public function showForgotPasswordForm()
    {
        return view('student.forgot-password');
    }

    /**
     * Send 6-digit Password Reset OTP via voice.adibarta.com SMS Gateway
     */
    public function sendPasswordOtp(Request $request, AdibartaSmsService $sms)
    {
        $validated = $request->validate([
            'phone' => ['required', 'string', 'min:10', 'max:20'],
        ], [
            'phone.required' => 'আপনার নিবন্ধিত মোবাইল নম্বর লিখুন।',
        ]);

        $inputPhone = trim($validated['phone']);
        $user = $this->findUserByPhone($inputPhone);

        if (!$user) {
            return back()
                ->withInput()
                ->withErrors(['phone' => 'এই মোবাইল নম্বরে কোনো নিবন্ধিত অ্যাকাউন্ট পাওয়া যায়নি।']);
        }

        $normalizedPhone = $sms->normalizePhone($user->phone ?: $inputPhone);
        $otp = (string) random_int(100000, 999999);

        // Invalidate previous unused OTPs for this user
        PasswordOtp::where('user_id', $user->id)
            ->whereNull('used_at')
            ->delete();

        PasswordOtp::create([
            'user_id' => $user->id,
            'phone' => $normalizedPhone,
            'otp_hash' => Hash::make($otp),
            'expires_at' => now()->addMinutes(10),
        ]);

        $message = "Amar Bangla Academy: Apnar password reset OTP holo {$otp}. Meyad 10 minute.";
        $result = $sms->sendSms($normalizedPhone, $message);

        if (!$result['success']) {
            return back()
                ->withInput()
                ->with('error', 'এই মুহূর্তে SMS পাঠাতে সমস্যা হচ্ছে। অনুগ্রহ করে কিছুক্ষণ পর চেষ্টা করুন অথবা সাপোর্টে যোগাযোগ করুন।');
        }

        return redirect()->route('password.reset', ['phone' => $inputPhone])
            ->with('success', 'আপনার মোবাইল নম্বরে ৬ সংখ্যার OTP পাঠানো হয়েছে।');
    }

    /**
     * Show Reset Password Form
     */
    public function showResetPasswordForm(Request $request)
    {
        return view('student.reset-password', [
            'phone' => (string) $request->query('phone', ''),
        ]);
    }

    /**
     * Verify OTP and Update Password
     */
    public function resetPasswordWithOtp(Request $request, AdibartaSmsService $sms)
    {
        $validated = $request->validate([
            'phone' => ['required', 'string', 'min:10', 'max:20'],
            'otp' => ['required', 'string', 'size:6'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'phone.required' => 'মোবাইল নম্বর প্রদান করুন।',
            'otp.required' => '৬ সংখ্যার OTP কোডটি লিখুন।',
            'otp.size' => 'OTP কোডটি অবশ্যই ৬ সংখ্যার হতে হবে।',
            'password.required' => 'নতুন পাসওয়ার্ড লিখুন।',
            'password.min' => 'পাসওয়ার্ড কমপক্ষে ৬ অক্ষরের হতে হবে।',
            'password.confirmed' => 'পাসওয়ার্ড এবং কনফার্ম পাসওয়ার্ড মেলেনি।',
        ]);

        $user = $this->findUserByPhone(trim($validated['phone']));
        if (!$user) {
            return back()->withInput()->withErrors(['phone' => 'অ্যাকাউন্ট খুঁজে পাওয়া যায়নি।']);
        }

        $otpRecord = PasswordOtp::where('user_id', $user->id)
            ->whereNull('used_at')
            ->latest('id')
            ->first();

        if (!$otpRecord || !$otpRecord->isValid()) {
            return back()->withInput()->withErrors(['otp' => 'OTP কোডের মেয়াদ শেষ হয়ে গেছে অথবা ব্যবহৃত হয়েছে। অনুগ্রহ করে নতুন OTP নিন।']);
        }

        if (!Hash::check(trim($validated['otp']), $otpRecord->otp_hash)) {
            $otpRecord->increment('attempts');
            return back()->withInput()->withErrors(['otp' => 'প্রদত্ত OTP কোডটি সঠিক নয়।']);
        }

        $user->update([
            'password' => Hash::make($validated['password']),
            'plain_password' => $validated['password'],
        ]);

        $otpRecord->update(['used_at' => now()]);

        return redirect()->route('student.login')
            ->with('success', 'আপনার পাসওয়ার্ড সফলভাবে পরিবর্তন করা হয়েছে! এখন নতুন পাসওয়ার্ড দিয়ে লগইন করুন।');
    }

    protected function findUserByPhone(string $input): ?User
    {
        $clean = preg_replace('/[^0-9]/', '', $input) ?? '';
        $local = str_starts_with($clean, '880') ? substr($clean, 2) : $clean;
        $intl = str_starts_with($local, '0') ? '88' . $local : '880' . $local;

        return User::where(function ($q) use ($input, $local, $intl) {
            $q->where('phone', $input)
              ->orWhere('phone', $local)
              ->orWhere('phone', $intl)
              ->orWhere('username', $input)
              ->orWhere('username', $local)
              ->orWhere('username', $intl);
        })->first();
    }
}
