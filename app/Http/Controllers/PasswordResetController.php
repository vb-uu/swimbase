<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\Club;
use App\Models\Admin;
use App\Models\Institution;
use App\Models\SuperAdmin;
use Illuminate\Support\Facades\Log;
use App\Mail\PasswordResetMail;

class PasswordResetController extends Controller
{
    /**
     * Show forgot password form
     */
    public function showForgotForm()
    {
        return view('auth.forgot-password');
    }

    /**
     * Show simple password edit form (tanpa email)
     */
    public function showSimpleResetForm()
    {
        return view('auth.simple-reset-password');
    }

    /**
     * Send password reset link
     */
    public function sendResetLink(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'user_type' => 'required|in:user,club,admin,institution,super_admin'
        ]);

        $email = $request->email;
        $userType = $request->user_type;

        // Verify user exists based on type
        $user = $this->getUserByType($userType, $email);

        if (!$user) {
            return back()->with('error', 'Email tidak ditemukan di sistem kami');
        }

        // Generate token
        $token = Str::random(64);

        // Store token in database
        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $email],
            [
                'token' => hash('sha256', $token),
                'created_at' => now(),
                'user_type' => $userType
            ]
        );

        // Send email with reset link
        $this->sendResetEmail($email, $token, $userType);

        return back()->with('success', 'Link reset password telah dikirim ke email Anda');
    }

    /**
     * Get user by type
     */
    private function getUserByType($userType, $email)
    {
        return match ($userType) {
            'user' => User::where('email', $email)->first(),
            'club' => Club::where('email', $email)->first(),
            'admin' => Admin::where('email', $email)->first(),
            'institution' => Institution::where('email', $email)->first(),
            'super_admin' => SuperAdmin::where('email', $email)->first(),
            default => null
        };
    }

    /**
     * Send reset email
     */
    private function sendResetEmail($email, $token, $userType)
    {
        $resetUrl = url("password/reset/{$token}?email=" . urlencode($email) . "&type=" . $userType);

        try {
            Mail::send(new PasswordResetMail($resetUrl, $email, $userType));
            Log::info("Password reset email sent successfully to {$email}");
        } catch (\Exception $e) {
            Log::error("Failed to send password reset email to {$email}: " . $e->getMessage());
            // Email sending failed, but we still show success to user for security
            // In production, you might want to handle this differently
        }
    }

    /**
     * Show reset password form
     */
    public function showResetForm($token)
    {
        $tokenRecord = DB::table('password_reset_tokens')
            ->where('token', hash('sha256', $token))
            ->first();

        if (!$tokenRecord) {
            return redirect('/login')->with('error', 'Token reset password tidak valid');
        }

        if (now()->diffInMinutes($tokenRecord->created_at) > 60) {
            DB::table('password_reset_tokens')->delete();
            return redirect('/login')->with('error', 'Token reset password telah kadaluarsa');
        }

        return view('auth.reset-password', [
            'token' => $token,
            'email' => $tokenRecord->email,
            'userType' => $tokenRecord->user_type ?? 'user'
        ]);
    }

    /**
     * Reset password
     */
    public function resetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'token' => 'required',
            'password' => 'required|confirmed|min:8',
            'user_type' => 'required|in:user,club,admin,institution,super_admin'
        ]);

        $tokenRecord = DB::table('password_reset_tokens')
            ->where('token', hash('sha256', $request->token))
            ->where('email', $request->email)
            ->first();

        if (!$tokenRecord) {
            return back()->with('error', 'Token tidak valid');
        }

        // Update password based on user type
        $user = $this->getUserByType($request->user_type, $request->email);

        if (!$user) {
            return back()->with('error', 'User tidak ditemukan');
        }

        $user->update(['password' => bcrypt($request->password)]);

        // Delete token after successful reset
        DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->delete();

        return redirect('/login')->with('success', 'Password telah berhasil direset. Silakan login dengan password baru Anda');
    }

    /**
     * Simple reset password - tanpa verifikasi password lama
     */
    public function simpleResetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|confirmed|min:8',
            'user_type' => 'required|in:user,club,admin,institution,super_admin'
        ]);

        $email = $request->email;
        $userType = $request->user_type;

        // Get user
        $user = $this->getUserByType($userType, $email);

        if (!$user) {
            return back()->with('error', 'Email tidak ditemukan di sistem kami')->withInput();
        }

        // Update password
        $user->update(['password' => bcrypt($request->password)]);

        return redirect('/login')->with('success', 'Password telah berhasil direset. Silakan login dengan password baru Anda');
    }
}
