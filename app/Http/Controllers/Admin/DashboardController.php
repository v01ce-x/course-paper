<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Genre;
use App\Models\Review;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $bookCount = Book::count();
        $reviewCount = Review::count();
        $genreCount = Genre::count();
        $userCount = User::count();

        return view ('pages.admin.index', compact('bookCount', 'reviewCount', 'genreCount', 'userCount'));
    }
}
