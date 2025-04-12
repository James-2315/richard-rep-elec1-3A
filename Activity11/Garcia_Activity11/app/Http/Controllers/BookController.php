<?php

namespace App\Http\Controllers;
use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function create()
{
    return view('Create');
}

public function store(Request $request)
{
    $request->validate([
        'title' => 'required|string|max:255',
        'author' => 'required|string|max:255',
        'published_date' => 'required|date',
    ]);

    Book::create([
        'title' => $request->title,
        'author' => $request->author,
        'published_date' => $request->published_date,
    ]);

    return redirect()->route('books.index');
}

public function index()
{
    $books = Book::all();
    return view('List', compact('books'));
}

public function edit($id)
{
    $book = Book::findOrFail($id);
    return view('Edit', compact('book'));
}

public function update(Request $request, $id)
{
    $request->validate([
        'title' => 'required|string|max:255',
        'author' => 'required|string|max:255',
        'published_date' => 'required|date',
    ]);

    $book = Book::findOrFail($id);
    $book->update([
        'title' => $request->title,
        'author' => $request->author,
        'published_date' => $request->published_date,
    ]);

    return redirect()->route('books.index');
}

public function destroy($id)
{
    $book = Book::findOrFail($id);
    $book->delete();

    return redirect()->route('books.index');
}


}


