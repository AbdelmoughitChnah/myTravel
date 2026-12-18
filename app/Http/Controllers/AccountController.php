<?php

namespace App\Http\Controllers;

use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AccountController extends Controller
{
    public function update(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($request->user()->id)],
            'password' => 'nullable|string|min:8|confirmed',
            'current_password' => 'required_with:password|current_password',
        ]);
        unset($data['current_password']);
        if (empty($data['password'])) {
            unset($data['password']);
        }
        if ($data['email'] !== $request->user()->email) {
            $request->validate(['current_password' => 'required|current_password']);
            DB::table('password_reset_tokens')->where('email', $request->user()->email)->delete();
            $request->user()->email_verified_at = null;
        }
        if (! empty($data['password'])) {
            $request->user()->remember_token = Str::random(60);
            if (config('session.driver') === 'database') {
                DB::table('sessions')->where('user_id', $request->user()->id)->where('id', '!=', $request->session()->getId())->delete();
            }
        }
        $request->user()->fill($data)->save();
        $request->session()->regenerate();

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
                \Illuminate\Support\Facades\DB::table('sessions')->where('user_id', $user->id)->delete();
            }
            event(new PasswordReset($user));
        });

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('login')->with('success', __($status))
            : back()->withErrors(['email' => __($status)])->withInput($request->only('email'));
    }
}
