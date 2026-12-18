<?php

namespace App\Http\Controllers;

use App\Models\reservation;
use App\Models\Review;
use Illuminate\Http\Request;

class indexController extends Controller
{
    public function index()
    {
        return view('home.index', ['reviews' => Review::with('user')->latest('id')->take(6)->get()]);
    }

    public function aboutus()
    {
        return view('home.about');
    }

    public function userprofile(Request $request)
    {
        $user = $request->user();

        return view('home.userProfile', [
            'user' => $user,
            'reservations' => reservation::with('trip')->where('user_id', $user->id)->latest('id')->paginate(10),
        ]);
    }

    public function contactUs()
    {
        return view('home.contact');
    }
}
