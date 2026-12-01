<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\DegreeDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class BookController extends Controller
{
    public const ITEMS_PER_PAGE = 8;

    public function index(Request $request) {
        $userBookIds = [];

        if (Auth::check()) {
            $userBookIds = Auth::user()?->books()
                ->wherePivot('is_favourite', true)
                ->pluck('id')->toArray();
        }

        if (!$request->has('tab'))
        {
            return redirect()->route('home', ['tab' => 'all']);
        }

        $tab = $request->query('tab');
        $sort = $request->query('sort', 'default');
        $search = $request->query('search');
        $filterGenres = $request->query('genre');
        $filterAuthors = $request->query('author');
        $currentPage = $request->query('page', 1);

        $query = Book::query();

        match ($tab) {
            'popular' => $query->withAvg('reviews', 'rating')
                ->orderByDesc('reviews_avg_rating')
                ->take(8)
                ->get(),
            'new' =>$query->latest()->take(8)->get(),
            default => $query
        };

        if ($sort !== 'default') {
            $query->reorder();

            match ($sort) {
                'rating_desc' => $query->withAvg('reviews', 'rating')->orderByDesc('reviews_avg_rating'),
                'newest' => $query->latest(),
                'oldest' => $query->oldest(),
                'title_asc' => $query->orderBy('title', 'asc'),
                'title_desc' => $query->orderBy('title', 'desc'),
                default => $query
            };
        }

        if ($search) {
            $query->where(function ($query) use ($search) {
                $query->where('title', 'like', '%' . $search . '%')
                    ->orWhere('description', 'like', '%' . $search . '%');
            });
        }

        if (!empty($filterGenres) && is_array($filterGenres)) {
            $query->whereHas('genre', function ($query) use ($filterGenres) {
                $query->whereIn('genre', $filterGenres);
            });
        }

        if (!empty($filterAuthors) && is_array($filterAuthors)) {
            $query->whereHas('author', function ($query) use ($filterAuthors) {
                $query->whereIn('last_name', $filterAuthors);
            });
        }

        $allBooks = $query->get();

        $books = $query->paginate(self::ITEMS_PER_PAGE, ['*'], 'page');

        return view('pages.book.index', ['books' => $books, 'userBookIds' => $userBookIds, 'currentPage' => $currentPage, 'totalPages' => ceil(count($allBooks) / self::ITEMS_PER_PAGE)]);
    }

    public function show($id) {
        $book = Book::findOrFail($id);
        $userBookFavouritesIds = [];
        $userBookReadIds = [];

        if (Auth::check()) {
            $userBookFavouritesIds = Auth::user()->books()
                ->wherePivot('is_favourite', true)
                ->pluck('id')->toArray();

            $userBookReadIds = Auth::user()->books()
                ->wherePivot('is_read', true)
                ->pluck('id')->toArray();
        }

        return view('pages.book.details', ['book' => $book, 'userBookFavouritesIds' => $userBookFavouritesIds, 'userBookReadIds' => $userBookReadIds]);
    }

    public function readBooks(Request $request) {
        $user = Auth::user();
        $userBookIds = [];
        $sort = $request->query('sort', 'default');
        $currentPage = $request->query('page', 1);

        $query = $user->books()
            ->wherePivot('is_read', true);

        if (Auth::check()) {
            $userBookIds = Auth::user()->books()
                ->wherePivot('is_favourite', true)
                ->pluck('id')->toArray();
        }

        match ($sort) {
            'rating_desc' => $query->withAvg('reviews', 'rating')->orderByDesc('reviews_avg_rating'),
            'newest' => $query->latest(),
            'oldest' => $query->oldest(),
            'title_asc' => $query->orderBy('title', 'asc'),
            'title_desc' => $query->orderBy('title', 'desc'),
            default => $query
        };

        $allReadBooks = $query->get();

        $readBooks = $query->paginate(self::ITEMS_PER_PAGE + 2, ['*'], 'page');

        return view('pages.book.user-read', ['readBooks' => $readBooks, 'userBookIds' => $userBookIds, 'currentPage' => $currentPage, 'totalPages' => ceil(count($allReadBooks) / (self::ITEMS_PER_PAGE + 2))]);
    }

    public function favourites(Request $request)
    {
        $user = Auth::user();
        $sort = $request->query('sort', 'default');
        $currentPage = $request->query('page', 1);

        $query = $user->books()
            ->wherePivot('is_favourite', true);

        match ($sort) {
            'rating_desc' => $query->withAvg('reviews', 'rating')->orderByDesc('reviews_avg_rating'),
            'newest' => $query->latest(),
            'oldest' => $query->oldest(),
            'title_asc' => $query->orderBy('title', 'asc'),
            'title_desc' => $query->orderBy('title', 'desc'),
            default => $query
        };

        $allFavouriteBooks = $query->get();

        $favouriteBooks = $query->paginate(self::ITEMS_PER_PAGE + 2, ['*'], 'page');

        return view('pages.book.favourites', ['favouriteBooks' => $favouriteBooks, 'currentPage' => $currentPage, 'totalPages' => ceil(count($allFavouriteBooks) / (self::ITEMS_PER_PAGE + 2))]);
    }

    public function toggleFavourite($id) {
        $user = Auth::user();
        $book = Book::findOrFail($id);

        $existingFavourites = $user->books()->where('book_id', $book->id)->first();

        if ($existingFavourites) {
            $user->books()->updateExistingPivot($book->id, [
                'is_favourite' => !$existingFavourites->pivot->is_favourite
            ]);
        } else {
            $user->books()->attach($book->id, [
                'book_id' => $book->id,
                'is_favourite' => true,
                'is_read' => false
            ]);
        }

        return back();
    }

    public function degreeDetail($id) {
        $book = Book::findOrFail($id);

        $bookContent = $book->degreeDetails()->where('status', 'Расширенная')->firstOrFail();

        return view('pages.degree-detail', ['id' => $id, 'bookContent' => $bookContent]);
    }

    public function reading($id, Request $request) {
        $degreeDetail = $request->query('degreeDetail');
        $book = Book::findOrFail($id);

        $content = $book->degreeDetails()->where('status', $degreeDetail)->firstOrFail();
        $userBookIds = [];

        if (Auth::check()) {
            $userBookIds = Auth::user()?->books()
                ->wherePivot('is_read', true)
                ->pluck('id')->toArray();
        }

        return view('pages.book.reading', ['id' => $id, 'content' => $content, 'book' => $book, 'userBookIds' => $userBookIds]);
    }

    public function markAsRead($book_id) {
        $user = Auth::user();
        $book = Book::findOrFail($book_id);

        $existingRead = $user->books()->where('book_id', $book->id)->first();

        if ($existingRead) {
            $user->books()->updateExistingPivot($book->id, [
                'is_read' => true
            ]);
        } else {
            $user->books()->attach($book->id, [
                'book_id' => $book->id,
                'is_read' => true,
                'is_favourite' => false
            ]);
        }

        return back();
    }
}
