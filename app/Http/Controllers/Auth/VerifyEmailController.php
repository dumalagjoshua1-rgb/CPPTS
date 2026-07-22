<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Auth\Events\Verified;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Models\User;

class VerifyEmailController extends Controller
{
    /**
     * Mark the user's email address as verified.
     */
    public function __invoke(Request $request, $id, $hash): RedirectResponse
    {
        $user = User::findOrFail($id);

        if (!hash_equals((string) $hash, sha1($user->getEmailForVerification()))) {
            return redirect('/login')->withErrors(['email' => 'Invalid or expired verification link.']);
        }

        if ($user->hasVerifiedEmail()) {
            if (auth()->check()) {
                return redirect()->intended(route('dashboard', absolute: false).'?verified=1');
            }
            return redirect('/login')->with('status', 'Your email is already verified. You can now login.');
        }

        if ($user->markEmailAsVerified()) {
            event(new Verified($user));
        }

        if (auth()->check()) {
            return redirect()->intended(route('dashboard', absolute: false).'?verified=1');
        }

        return redirect('/login')->with('status', 'Your email has been successfully verified! You can now login.');
    }
}
