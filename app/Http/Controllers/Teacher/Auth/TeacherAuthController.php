<?php

namespace App\Http\Controllers\Teacher\Auth;

use App\Http\Controllers\Controller;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;

class TeacherAuthController extends Controller
{
    /**
     * Show the teacher login form.
     */
    public function showLoginForm()
    {
        return view('teacher.auth.login');
    }

    /**
     * Handle teacher login.
     */
    public function login(Request $request)
    {
        $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'username.required' => 'اسم المستخدم مطلوب',
            'password.required' => 'الرقم السري مطلوب',
        ]);

        $this->ensureIsNotRateLimited($request);

        // Find teacher by username
        $teacher = Teacher::where('username', $request->username)->first();

        // Check if teacher exists and password is correct
        if (!$teacher || !Hash::check($request->password, $teacher->password)) {
            RateLimiter::hit($this->throttleKey($request));

            throw ValidationException::withMessages([
                'wrong-data' => 'يبدو ان البيانات غير صحيحة. برجاء ادخال البيانات الصحيحة.',
            ]);
        }

        // Check if teacher is archived
        if ($teacher->is_archived) {
            throw ValidationException::withMessages([
                'wrong-data' => 'هذا الحساب غير مفعل.',
            ]);
        }

        RateLimiter::clear($this->throttleKey($request));

        // Login the teacher
        Auth::guard('teacher')->login($teacher, $request->boolean('remember'));

        $request->session()->regenerate();

        return redirect()->intended(route('teacher.dashboard'));
    }

    /**
     * Handle teacher logout.
     */
    public function logout(Request $request)
    {
        Auth::guard('teacher')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('teacher.login');
    }

    /**
     * Ensure the login request is not rate limited.
     */
    protected function ensureIsNotRateLimited(Request $request): void
    {
        $key = $this->throttleKey($request);

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);

            throw ValidationException::withMessages([
                'username' => trans('auth.throttle', [
                    'seconds' => $seconds,
                    'minutes' => ceil($seconds / 60),
                ]),
            ]);
        }
    }

    /**
     * Get the rate limiting throttle key for the request.
     */
    protected function throttleKey(Request $request): string
    {
        return Str::transliterate(Str::lower($request->string('username')) . '|' . $request->ip());
    }
}
