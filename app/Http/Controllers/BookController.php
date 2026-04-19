<?php

namespace App\Http\Controllers;
use App\Models\Book;
use Illuminate\Http\Request;
use Symfony\Contracts\Service\Attribute\Required;


class BookController extends Controller
{
    
    public function index()
    {
        $books = Book::all(); // OOP & ORM nanti
        return view('books.index', compact('books'));
    }

    
    public function create()
    {
        return view('books.create');
    }

    
    public function store(Request $request)
    {
        
        $validated = $request->validate([
            'title' => 'required|min:3',
            'author' => 'required'
        ]);

        
        Book::create($validated);

        return redirect()->route('books.index')
                         ->with('success', 'Buku ditambahkan!');
    }
}