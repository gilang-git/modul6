<?php

namespace App\Http\Controllers;

use App\Http\Resources\BookResource;
use App\Models\Book;

class BookWebController extends Controller
{
    // Blade dirender di server, jadi data diambil langsung dari model (tanpa memanggil API lewat HTTP).
    // BookResource dipakai agar bentuk datanya sama dengan respons GET /api/books.
    public function index()
    {
        $books = Book::with('member')->paginate(10);
        $result = BookResource::collection($books)->response()->getData(true);

        return view('books.index', [
            'books' => $result['data'],
            'meta' => $result['meta'],
            'links' => $result['links'],
        ]);
    }
}
