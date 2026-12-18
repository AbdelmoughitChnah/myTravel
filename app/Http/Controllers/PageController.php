<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Review;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function index()
    {
        return view('home.index', ['reviews' => Review::with('user:id,name')->latest('id')->take(6)->get()]);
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
            'reservations' => Reservation::with('trip')->where('user_id', $user->id)->latest('id')->paginate(10),
        ]);
    }

    public function contactUs()
    {
        return view('home.contact');
    }
}
