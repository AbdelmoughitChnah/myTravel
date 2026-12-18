<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class adminContoller extends Controller
{
    public function accountAdmin(Request $request)
    {
        return view('adminDashboard.accountadmin', ['user' => $request->user(), 'creating' => false]);
    }

    public function accountAdminUsers()
    {
        return view('adminDashboard.accountadmin', ['user' => new User, 'creating' => true]);
    }

    public function addaccountAdmin(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);
        User::create([...$data, 'isAdmin' => 1]);

        return redirect()->route('usersAdmin')->with('success', 'Administrator account created.');
    }

    public function modifyaccountAdmin(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($request->user()->id)],
            'password' => 'nullable|string|min:8|confirmed',
            'current_password' => 'required_with:password|current_password',
        ]);
        unset($data['current_password']);
        if ($data['email'] !== $request->user()->email) {
            $request->validate(['current_password' => 'required|current_password']);
            DB::table('password_reset_tokens')->where('email', $request->user()->email)->delete();
            $request->user()->email_verified_at = null;
        }
        if (empty($data['password'])) {
            unset($data['password']);
        } else {
            $request->user()->remember_token = Str::random(60);
            if (config('session.driver') === 'database') {
                DB::table('sessions')->where('user_id', $request->user()->id)->where('id', '!=', $request->session()->getId())->delete();
            }
        }
        $request->user()->update($data);
        $request->session()->regenerate();

        return redirect()->route('accountAdmin')->with('success', 'Account updated.');
    }
}
