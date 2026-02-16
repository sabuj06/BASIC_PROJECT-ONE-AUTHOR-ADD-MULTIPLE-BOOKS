<?php

namespace App\Http\Controllers;

use App\Models\Author;
use Illuminate\Http\Request;
use App\Models\Book;

class BookController extends Controller
{
    public function index(){
        $books = Book::with('author')->get();
        $authors = Author::all();
        return view('books.index', compact('books','authors'));
    }

    public function create(){
        $authors = Author::all();
        return view('books.create', compact('authors'));
    }

    public function store(Request $request){

        $request->validate([
            'title' => 'required|string|max:255',
            'author_id' => 'required|exists:authors,id',
            'publication_year' => 'required|integer|min:1900|max:' . date('Y'),
            'price' => 'required|numeric|min:1',
        ],[
            'publication_year.max' => 'You have entered a year that is too large.',
            'publication_year.min' => 'The publication year must be after 1900.',
            'publication_year.integer' => 'The publication year must be a valid number.',
        ]);

        Book::create([
            'author_id' => $request->author_id,
            'title' => $request->title,
            'publication_year' => $request->publication_year,
            'price' => $request->price,
        ]);

        return redirect()->back()->with('success','Book added successfully');
    }

    public function edit(Book $book){
        $authors = Author::all();
        return view('books.edit', compact('book','authors'));
    }

    public function update(Request $request, Book $book){

        $request->validate([
            'title' => 'required|string|max:255',
            'author_id' => 'required|exists:authors,id',
            'publication_year' => 'required|integer|min:1900|max:' . date('Y'),
            'price' => 'required|numeric|min:1',
        ]);

        $book->update([
            'title' => $request->title,
            'author_id' => $request->author_id,
            'publication_year' => $request->publication_year,
            'price' => $request->price,
        ]);

        return redirect()->route('books.index')
                         ->with('success','Book updated successfully');
    }

    public function destroy($id){
        Book::findOrFail($id)->delete();
        return redirect()->back()->with('success','Book deleted successfully');
    }
}
