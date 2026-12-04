<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\BookRequest;
use App\Models\Author;
use App\Models\Book;
use App\Models\Genre;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::with(['author', 'genre'])->latest()->get();

        return view('pages.admin.books', compact('books'));
    }

    public function create()
    {
        $authors = Author::all();
        $genres = Genre::all();

        return view('pages.admin.book-create', compact('authors', 'genres'));
    }

    public function store(BookRequest $request)
    {
        $file = $request->file('img');
        $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('images/books'), $filename);

        $book = Book::create([
            'title' => $request->title,
            'author_id' => $request->author_id,
            'genre_id' => $request->genre_id,
            'description' => $request->description,
            'img' => 'images/books/' . $filename,
        ]);

        foreach (['Краткая', 'Стандартная', 'Расширенная'] as $status) {
            $book->degreeDetails()->create([
                'status' => $status,
                'text' => $request->input("degrees.$status"),
            ]);
        }

        return redirect()->route('admin.books')->with('success', 'Книга успешно добавлена');
    }

    public function edit($id)
    {
        $book = Book::with('degreeDetails')->findOrFail($id);
        $authors = Author::all();
        $genres = Genre::all();
        $degrees = $book->degreeDetails->pluck('text', 'status');

        return view('pages.admin.book-edit', compact('book', 'authors', 'genres', 'degrees'));
    }

    public function update(BookRequest $request, $id)
    {
        $book = Book::findOrFail($id);
        $imgPath = $book->img;

        if ($request->hasFile('img')) {
            if ($book->img && Str::startsWith($book->img, 'images/books/') && !preg_match('/^images\/books\/img_\d+\.png$/', $book->img)) {
                File::delete(public_path($book->img));
            }

            $file = $request->file('img');
            $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/books'), $filename);
            $imgPath = 'images/books/' . $filename;
        }

        $book->update([
            'title' => $request->title,
            'author_id' => $request->author_id,
            'genre_id' => $request->genre_id,
            'description' => $request->description,
            'img' => $imgPath,
        ]);

        foreach (['Краткая', 'Стандартная', 'Расширенная'] as $status) {
            $book->degreeDetails()->updateOrCreate(
                ['status' => $status],
                ['text' => $request->input("degrees.$status")]
            );
        }

        return redirect()->route('admin.books')->with('success', 'Книга успешно обновлена');
    }

    public function delete($id)
    {
        $book = Book::findOrFail($id);

        if ($book->img && Str::startsWith($book->img, 'images/books/') && !preg_match('/^images\/books\/img_\d+\.png$/', $book->img)) {
            File::delete(public_path($book->img));
        }

        $book->delete();

        return redirect()->route('admin.books')->with('success', 'Книга удалена');
    }
}
