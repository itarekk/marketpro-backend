<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rules\Password;
use App\Mail\OtpMail;


class AuthController extends Controller
{
    function register()
    {
        return view('auth.register');
    }

    function login()
    {
        return view('auth.login');
    }

    function login_user(Request $request)
    {
        // Allow 'Admin' as a valid email for the special admin user
        if ($request->email === 'Admin') {
            $validate = $request->validate([
                'email' => 'required',
                'password' => 'required',
            ]);
        } else {
            $validate = $request->validate([
                'email' => 'required|string|email',
                'password' => 'required',
            ]);
        }

        if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            if (Auth::user()->type === 'admin') {
                return redirect()->route('admin.dashboard');
            }
            return redirect('/dashboard');
        } else {
            return back()->withErrors('بيانات دخول خاطئة');
        }
    }

    function save(Request $request)
    {
        $validate = $request->validate(
            [
                'name' => 'required|string|max:255',
                'email' => 'required|string|email|max:255|unique:users',
                'phone' => 'required|string|unique:users',
                'password' => ['required', 'string', 'confirmed', Password::min(8)->letters()->numbers()],
            ],
            [
                'email.unique' => 'This account already exists.',
            ]
        );

        $user = User::create([
            'name' => $validate['name'],
            'email' => $validate['email'],
            'password' => Hash::make($validate['password']),
            'type' => $request->input('type'),
            'phone' => $request->phone,
            'is_active' => false
        ]);

        // Generate 6-digit OTP
        $otpCode = sprintf('%06d', random_int(100000, 999999));

        // Store registration OTP
        DB::table('otps')->insert([
            'email' => $validate['email'],
            'code' => $otpCode,
            'type' => 'registration',
            'created_at' => now()
        ]);

        // Send registration OTP via email
        try {
            Mail::to($validate['email'])->send(new OtpMail($otpCode, 'Verification Code'));
        } catch (\Exception $e) {
            dd('Mail Error: ' . $e->getMessage());
            Log::error('Failed to send registration OTP email: ' . $e->getMessage());
        }

        // Return a response or JSON so frontend/tester can proceed
        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'OTP sent successfully',
                'email' => $validate['email']
            ]);
        }

        return redirect()->route('otp.verify.view', ['email' => $validate['email']])->with('success', 'Please verify your email.');
    }

    public function verifyRegistrationOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp' => 'required|string|size:6',
        ]);

        $otpRecord = DB::table('otps')
            ->where('email', $request->email)
            ->where('code', $request->otp)
            ->where('type', 'registration')
            ->where('created_at', '>=', now()->subMinutes(15))
            ->first();

        if ($otpRecord) {
            $user = User::where('email', $request->email)->first();
            if ($user) {
                $user->update(['is_active' => true]);
                
                DB::table('otps')
                    ->where('id', $otpRecord->id)
                    ->delete();

                Auth::login($user);
                
                if ($request->wantsJson()) {
                    return response()->json(['success' => true, 'message' => 'Account verified successfully.']);
                }

                return redirect('/dashboard')->with('success', 'Account activated successfully!');
            }
        }

        if ($request->wantsJson()) {
            return response()->json(['success' => false, 'message' => 'The provided OTP is invalid or has expired.'], 422);
        }

        return back()->withErrors(['otp' => 'The provided OTP is invalid or has expired.']);
    }

    public function sendResetOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ]);

        // Delete any existing reset OTPs for this email
        DB::table('otps')
            ->where('email', $request->email)
            ->where('type', 'reset')
            ->delete();

        // Generate 6-digit OTP
        $otpCode = sprintf('%06d', random_int(100000, 999999));

        DB::table('otps')->insert([
            'email' => $request->email,
            'code' => $otpCode,
            'type' => 'reset',
            'created_at' => now()
        ]);

        try {
            Mail::to($request->email)->send(new OtpMail($otpCode, 'Password Reset'));
        } catch (\Exception $e) {
            dd('Mail Error: ' . $e->getMessage());
            Log::error('Failed to send password reset OTP email: ' . $e->getMessage());
        }

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Password reset OTP sent.']);
        }

        return redirect()->route('password.verify', ['email' => $request->email])->with('success', 'Password reset OTP sent.');
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'otp' => 'required|string|size:6',
            'password' => ['required', 'string', 'confirmed', Password::min(8)->letters()->numbers()],
        ]);

        $otpRecord = DB::table('otps')
            ->where('email', $request->email)
            ->where('code', $request->otp)
            ->where('type', 'reset')
            ->where('created_at', '>=', now()->subMinutes(15))
            ->first();

        if ($otpRecord) {
            $user = User::where('email', $request->email)->first();
            if ($user) {
                $user->update(['password' => Hash::make($request->password)]);

                DB::table('otps')
                    ->where('id', $otpRecord->id)
                    ->delete();

                if ($request->wantsJson()) {
                    return response()->json(['success' => true, 'message' => 'Password reset successfully.']);
                }

                return redirect()->route('login')->with('success', 'Password reset successfully. Please login.');
            }
        }

        if ($request->wantsJson()) {
            return response()->json(['success' => false, 'message' => 'The provided OTP is invalid or has expired.'], 422);
        }

        return back()->withErrors(['otp' => 'The provided OTP is invalid or has expired.']);
    }

    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    public function showVerifyResetOtp(Request $request)
    {
        return view('auth.verify-reset-otp', ['email' => $request->email]);
    }

    public function verifyResetOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'otp' => 'required|string|size:6',
        ]);

        $otpRecord = DB::table('otps')
            ->where('email', $request->email)
            ->where('code', $request->otp)
            ->where('type', 'reset')
            ->where('created_at', '>=', now()->subMinutes(15))
            ->first();

        if ($otpRecord) {
            return view('auth.reset-password', [
                'email' => $request->email,
                'otp' => $request->otp
            ]);
        }

        return back()->withErrors(['otp' => 'The provided OTP is invalid or has expired.']);
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'otp' => 'required|string|size:6',
            'password' => ['required', 'string', 'confirmed', Password::min(8)->letters()->numbers()],
        ]);

        $otpRecord = DB::table('otps')
            ->where('email', $request->email)
            ->where('code', $request->otp)
            ->where('type', 'reset')
            ->where('created_at', '>=', now()->subMinutes(15))
            ->first();

        if (!$otpRecord) {
            return back()->withErrors(['otp' => 'The provided OTP is invalid or has expired.']);
        }

        $user = User::where('email', $request->email)->first();
        if ($user) {
            $user->update(['password' => Hash::make($request->password)]);

            DB::table('otps')
                ->where('id', $otpRecord->id)
                ->delete();

            return redirect()->route('login')->with('success', 'Password reset successfully. Please login.');
        }

        return back()->withErrors(['email' => 'User not found.']);
    }

    function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
