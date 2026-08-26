<?php

namespace App\Http\Controllers;

use App\Services\FirebaseBookService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;

class WishlistController extends Controller
{
    public function index(FirebaseBookService $books)
    {
        $wishlist = collect(json_decode(Cookie::get('wishlist', '[]'), true));

        $books = $books->findMany($wishlist->all());

        return view('wishlist.index', compact('books'));
    }

    public function add(string $book, FirebaseBookService $books): RedirectResponse
    {
        $book = $books->findOrFail($book);
        $wishlist = collect(json_decode(Cookie::get('wishlist', '[]'), true));

        if (! $wishlist->contains($book->id)) {
            $wishlist->push($book->id);
        }

        return back()->withCookie(
            cookie('wishlist', json_encode($wishlist->values()), 60 * 24 * 30)
        )->with('success', $book->title.' added to your wishlist.');
    }

    public function remove(string $book, FirebaseBookService $books): RedirectResponse
    {
        $book = $books->findOrFail($book);
        $wishlist = collect(json_decode(Cookie::get('wishlist', '[]'), true));

        $wishlist = $wishlist->reject(fn ($id) => (int) $id === (int) $book->id)->values();

        return back()->withCookie(
            cookie('wishlist', json_encode($wishlist), 60 * 24 * 30)
        )->with('success', $book->title.' removed from your wishlist.');
    }
}
