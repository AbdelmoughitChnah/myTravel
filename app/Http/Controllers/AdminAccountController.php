<?php

namespace App\Http\Controllers;

use App\Actions\UpdateProfile;
use App\Models\User;
use Illuminate\Http\Request;

class AdminAccountController extends Controller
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

    public function modifyaccountAdmin(Request $request, UpdateProfile $updateProfile)
    {
        $updateProfile->handle($request);

        return redirect()->route('accountAdmin')->with('success', 'Account updated.');
    }
}
