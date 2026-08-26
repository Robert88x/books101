<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Services\FirebaseBookService;

class BookController extends Controller
{
    public function index(FirebaseBookService $books)
    {
        return view('welcome', ['books' => collect($books->all())]);
    }

    public function show($id, FirebaseBookService $books)
    {
        $book = $books->findOrFail($id);
        return view('books.show', compact('book'));
    }
}
