<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReviewRequest;
use App\Models\Book;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function reviews($id)
    {
        $book = Book::findOrFail($id);
        $reviews = $book->reviews;

        return view('pages.review.index', ['reviews' => $reviews, 'bookTitle' => $book->title]);
    }

    public function createModal($id)
    {
        return view('pages.review.create', ['book_id' => $id]);
    }

    public function create($id, ReviewRequest $request)
    {
        $book = Book::findOrFail($id);

        $book->reviews()->create([
            'user_id' => Auth::id(),
            'book_id' => $id,
            'rating' => $request->rating,
            'text' => $request->text,
        ]);

        return to_route('reviews', $id);
    }
}
