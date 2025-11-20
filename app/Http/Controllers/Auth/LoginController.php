<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class LoginController extends Controller
{
    /**
     * Show the login form.
     */
    public function showLoginForm(): View
    {
        return view('auth.login');
    }

    /**
     * Handle login attempt with security checks.
     */
    public function login(LoginRequest $request): RedirectResponse
    {
        $user = User::where('email', $request->email)->first();

        // Check if user exists
        if (! $user) {
            $this->logFailedAttempt($request->email, 'User not found');

            return back()->withErrors([
                'email' => 'These credentials do not match our records.',
            ])->withInput($request->except('password'));
        }

        // Check if account is locked
        if ($this->isAccountLocked($user)) {
            $this->logFailedAttempt($request->email, 'Account locked');

            $remainingTime = $user->locked_until->diffForHumans(['parts' => 2, 'short' => true]);

            return back()->withErrors([
                'email' => "Your account has been locked due to too many failed login attempts. Please try again {$remainingTime}.",
            ])->withInput($request->except('password'));
        }

        // Check if account is soft deleted
        if ($user->trashed()) {
            $this->logFailedAttempt($request->email, 'Account deleted');

            return back()->withErrors([
                'email' => 'This account has been deactivated.',
            ])->withInput($request->except('password'));
        }

        // Attempt login
        if (! Hash::check($request->password, $user->password)) {
            $remainingAttempts = $this->handleFailedLogin($user, $request->email);

            if ($remainingAttempts === 0) {
                $lockoutDuration = $this->calculateLockoutDuration($user);
                $timeText = $lockoutDuration >= 60 ? ($lockoutDuration / 60).' hour(s)' : $lockoutDuration.' minute(s)';

                return back()->withErrors([
                    'email' => "Too many failed login attempts. Your account has been locked for {$timeText}.",
                ])->withInput($request->except('password'));
            }

            return back()->withErrors([
                'email' => "Invalid credentials. You have {$remainingAttempts} attempt(s) remaining before your account is locked.",
            ])->withInput($request->except('password'));
        }

        // Successful login - reset failed attempts
        $this->handleSuccessfulLogin($user, $request);

        // Redirect based on role
        return $this->redirectBasedOnRole($user);
    }

    /**
     * Check if account is locked due to failed attempts.
     */
    protected function isAccountLocked(User $user): bool
    {
        if ($user->locked_until && $user->locked_until->isFuture()) {
            return true;
        }

        // Clear lock if time has passed
        if ($user->locked_until && $user->locked_until->isPast()) {
            $user->update([
                'locked_until' => null,
                'failed_login_attempts' => 0,
            ]);
        }

        return false;
    }

    /**
     * Handle failed login attempt.
     *
     * @return int Remaining attempts before lockout (0 if locked)
     */
    protected function handleFailedLogin(User $user, string $email): int
    {
        $attempts = $user->failed_login_attempts + 1;
        $maxAttempts = 5;

        if ($attempts >= $maxAttempts) {
            // Progressive lockout based on how many times user has been locked
            $lockoutDuration = $this->calculateLockoutDuration($user);

            $user->update([
                'failed_login_attempts' => $attempts,
                'locked_until' => now()->addMinutes($lockoutDuration),
            ]);

            $this->logFailedAttempt($email, "Max attempts reached - account locked for {$lockoutDuration} minutes");

            return 0;
        } else {
            $user->update([
                'failed_login_attempts' => $attempts,
            ]);

            $this->logFailedAttempt($email, 'Invalid password');

            return $maxAttempts - $attempts;
        }
    }

    /**
     * Calculate progressive lockout duration.
     * More lockouts = longer wait time.
     *
     * @return int Minutes to lock account
     */
    protected function calculateLockoutDuration(User $user): int
    {
        // Check how recently the account was locked
        if ($user->locked_until && $user->locked_until->isPast()) {
            $timeSinceLastLock = now()->diffInHours($user->locked_until);

            // If last lock was within 24 hours, increase duration
            if ($timeSinceLastLock < 24) {
                // Progressive lockout: 5 min -> 15 min -> 60 min -> 1440 min (24 hours)
                if ($user->failed_login_attempts >= 15) {
                    return 1440; // 24 hours
                } elseif ($user->failed_login_attempts >= 10) {
                    return 60; // 1 hour
                } elseif ($user->failed_login_attempts >= 5) {
                    return 15; // 15 minutes
                }
            }
        }

        // First lockout: 5 minutes
        return 5;
    }

    /**
     * Handle successful login.
     */
    protected function handleSuccessfulLogin(User $user, LoginRequest $request): void
    {
        // Reset failed login attempts
        $user->update([
            'failed_login_attempts' => 0,
            'locked_until' => null,
            'last_login_at' => now(),
        ]);

        // Log in the user
        Auth::login($user, $request->boolean('remember'));

        // Regenerate session
        $request->session()->regenerate();

        // Create audit log
        AuditLog::create([
            'user_id' => $user->id,
            'action' => 'login',
            'description' => 'User logged in successfully',
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);
    }

    /**
     * Log failed login attempt.
     */
    protected function logFailedAttempt(string $email, string $reason): void
    {
        AuditLog::create([
            'action' => 'login_failed',
            'description' => "Failed login attempt for {$email}: {$reason}",
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }

    /**
     * Redirect user based on their role.
     */
    protected function redirectBasedOnRole(User $user): RedirectResponse
    {
        return match ($user->role) {
            'admin' => redirect()->route('admin.dashboard'),
            // 'staff' => redirect()->route('admin.dashboard'),
            'parent' => redirect()->route('parent.dashboard'),
            default => redirect()->route('home'),
        };
    }
}
