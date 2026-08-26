<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\FirebaseBookService;
use App\Services\FirebaseService;
use Illuminate\Http\Request;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(FirebaseBookService $books)
    {
        return view('admin.books.index', ['books' => $books->paginate()]);
    }

    public function create()
    {
        return view('admin.books.create');
    }

    public function store(Request $request, FirebaseService $firebase, FirebaseBookService $books)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'category' => 'nullable|string|max:100',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        if ($request->hasFile('cover_image')) {
            $validated['cover_image'] = $firebase->upload($request->file('cover_image'));
        }

        $books->create($validated);

        return redirect()->route('admin.books.index')->with('success', 'Book created successfully.');
    }

    public function edit(string $book, FirebaseBookService $books)
    {
        $book = $books->findOrFail($book);
        return view('admin.books.edit', compact('book'));
    }

    public function update(Request $request, string $book, FirebaseService $firebase, FirebaseBookService $books)
    {
        $bookModel = $books->findOrFail($book);
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'category' => 'nullable|string|max:100',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        if ($request->hasFile('cover_image')) {
            // Delete old image if exists
            if ($bookModel->cover_image) {
                $firebase->delete($bookModel->cover_image);
            }
            $validated['cover_image'] = $firebase->upload($request->file('cover_image'));
        }

        $books->update($book, $validated);

        return redirect()->route('admin.books.index')->with('success', 'Book updated successfully.');
    }

    public function destroy(string $book, FirebaseService $firebase, FirebaseBookService $books)
    {
        $bookModel = $books->findOrFail($book);

        if ($bookModel->cover_image) {
            $firebase->delete($bookModel->cover_image);
        }
        $books->delete($book);

        return redirect()->route('admin.books.index')->with('success', 'Book deleted successfully.');
    }
}
