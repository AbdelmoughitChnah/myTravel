<?php

namespace App\Actions;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class UpdateProfile
{
    public function handle(Request $request): void
    {
        $user = $request->user();
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'password' => 'nullable|string|min:8|confirmed',
            'current_password' => 'required_with:password|current_password',
        ]);
        unset($data['current_password']);

        if (empty($data['password'])) {
            unset($data['password']);
        }
        if ($data['email'] !== $user->email) {
            $request->validate(['current_password' => 'required|current_password']);
            DB::table('password_reset_tokens')->where('email', $user->email)->delete();
            $user->email_verified_at = null;
        }
        if (! empty($data['password'])) {
            $user->remember_token = Str::random(60);
            if (config('session.driver') === 'database') {
                DB::table('sessions')->where('user_id', $user->id)->where('id', '!=', $request->session()->getId())->delete();
            }
        }

        $user->fill($data)->save();
        $request->session()->regenerate();
    }
}
