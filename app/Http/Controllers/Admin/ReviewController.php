<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index()
    {
        $reviews = Review::all()->sortByDesc('created_at');

        return view ('pages.admin.reviews', compact('reviews'));
    }

    public function delete($id)
    {
        $review = Review::findOrFail($id);

        $review->delete();

        return redirect()->route('admin.reviews');
    }
}
