<?php

namespace App\Http\Controllers;
use App\Models\Book;
use Illuminate\Http\Request;
use Symfony\Contracts\Service\Attribute\Required;
use Illuminate\Support\Facades\Auth;


class BookController extends Controller
{
    
    public function index()
    {
        $books = Book::all();
        return response()->json($books);    }

    
    public function create()
    {
        return view('books.create');
    }

    
 
public function store(Request $request)
{
    $validated = $request->validate([
        'title' => 'required|min:3',
        'author' => 'required',
        'file' => 'nullable|file|mimes:pdf,doc,docx|max:10240'
    ]);

    $validated['user_id'] = Auth::id();

    if ($request->hasFile('file')) {
        $path = $request->file('file')->store('books', 'public');
        $validated['file_path'] = $path;
    }

    unset($validated['file']);
    $book = Book::create($validated);

    return response()->json($book, 201);
}

 public function destroy($id)
{
    $book = Book::find($id);

    if (!$book) {
        return response()->json(['message' => 'Buku tidak ditemukan'], 404);
    }

    if ($book->user_id !== Auth::id()) {
        return response()->json(['message' => 'Kamu bukan pemilik buku ini'], 403);
    }

    $book->delete();

    return response()->json(['message' => 'Buku berhasil dihapus']);
}

public function update(Request $request, $id)
{
    $book = Book::find($id);

    if (!$book) {
        return response()->json(['message' => 'Buku tidak ditemukan'], 404);
    }

    if ($book->user_id !== Auth::id()) {
        return response()->json(['message' => 'Kamu bukan pemilik buku ini'], 403);
    }

    $validated = $request->validate([
        'title' => 'required|min:3',
        'author' => 'required',
        'docs_url' => 'nullable|url'

    ]);

    $book->update($validated);

    return response()->json($book);
}

}