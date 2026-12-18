<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\Review;
use App\Models\Trip;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TravelController extends Controller
{
    public function catalog(Request $request, ?string $category = null)
    {
        abort_if($category !== null && ! array_key_exists($category, Trip::CATEGORIES), 404);
        $filters = $request->validate([
            'q' => 'nullable|string|max:100',
            'category' => ['nullable', Rule::in(array_keys(Trip::CATEGORIES))],
        ]);
        $category ??= $filters['category'] ?? null;
        $query = Trip::where('is_active', true);
        if ($category) {
            $query->where('category', $category);
        }
        if ($search = trim($filters['q'] ?? '')) {
            $query->where(function ($query) use ($search) {
                $query->where('title', 'like', '%'.$search.'%')
                    ->orWhere('description', 'like', '%'.$search.'%');
            });
        }

        return view('home.catalog', [
            'trips' => $query->orderBy('title')->paginate(9)->withQueryString(),
            'category' => $category,
            'search' => $search,
        ]);
    }

    public function show(Trip $trip)
    {
        abort_unless($trip->is_active, 404);

        return view('home.trip', compact('trip'));
    }

    public function contact(Request $request)
    {
        ContactMessage::create($request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'website' => 'nullable|url:http,https|max:255',
            'message' => 'required|string|min:10|max:10000',
        ]));

        return redirect()->route('contactUsUser')->with('success', 'Your message has been received. Our team will get back to you.');
    }

    public function reviews(Request $request)
    {
        return view('home.reviews', [
            'reviews' => Review::with('user')->latest('id')->paginate(10),
            'myReview' => $request->user() ? Review::where('user_id', $request->user()->id)->first() : null,
        ]);
    }

    public function addReview(Request $request)
    {
        abort_if(Review::where('user_id', $request->user()->id)->exists(), 409, 'You already have a review. Please edit it below.');
        Review::create([...$this->reviewData($request), 'user_id' => $request->user()->id]);

        return redirect()->route('reviewsUser')->with('success', 'Thank you. Your review has been published.');
    }

    public function updateReview(Request $request)
    {
        $review = Review::where('user_id', $request->user()->id)->firstOrFail();
        $review->update($this->reviewData($request));

        return redirect()->route('reviewsUser')->with('success', 'Your review has been updated.');
    }

    public function deleteReview(Request $request, Review $review)
    {
        abort_unless($review->user_id === $request->user()->id || $request->user()->isAdmin === 1, 403);
        $review->delete();

        return back()->with('success', 'Review deleted.');
    }

    private function reviewData(Request $request): array
    {
        return $request->validate(['rating' => 'required|integer|between:1,5', 'body' => 'required|string|min:10|max:2000']);
    }
}
