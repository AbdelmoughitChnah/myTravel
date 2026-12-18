<?php

namespace App\Http\Controllers;

use App\Actions\UpdateProfile;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class AccountController extends Controller
{
    public function update(Request $request, UpdateProfile $updateProfile)
    {
        $updateProfile->handle($request);

        return redirect()->route('userprofile')->with('success', 'Your profile has been updated.');
    }

    public function forgot()
    {
        return view('Authpages.forgot');
    }

    public function sendResetLink(Request $request)
    {
        $request->validate(['email' => 'required|email|max:255']);
        Password::sendResetLink($request->only('email'));

        return back()->with('success', 'If this email has an account, a password reset link has been sent.');
    }

    public function resetForm(Request $request, string $token)
    {
        return view('Authpages.reset', ['token' => $token, 'email' => $request->query('email')]);
    }

    public function reset(Request $request)
    {
        $data = $request->validate([
            'token' => 'required|string', 'email' => 'required|email',
            'password' => 'required|string|min:8|confirmed',
        ]);
        $status = Password::reset($data, function ($user, $password) {
            $user->forceFill(['password' => Hash::make($password), 'remember_token' => Str::random(60)])->save();
            // Password recovery also ends sessions created before the reset.
            if (config('session.driver') === 'database') {
                DB::table('sessions')->where('user_id', $user->id)->delete();
            }
            event(new PasswordReset($user));
        });

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('login')->with('success', __($status))
            : back()->withErrors(['email' => __($status)])->withInput($request->only('email'));
    }
}
