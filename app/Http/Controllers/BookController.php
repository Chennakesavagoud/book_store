<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    public function index()
{
    $books = Book::with('category')->get();
    return view('books.index', compact('books'));
}

    public function create()
    {
        $categories = Category::all();

        return view('books.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id'  => 'required',
            'title'        => 'required|string|max:255',
            'author'       => 'required|string|max:255',
            'description'  => 'required|string',
            'price'        => 'required|numeric|min:0',
            'availability' => 'required',
            'image'        => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
        ]);

        $imageName = null;

        if ($request->hasFile('image')) {
            $imageName = $request->file('image')
                                 ->store('books', 'public');
        }

        Book::create([
            'category_id'  => $request->category_id,
            'title'        => $request->title,
            'author'       => $request->author,
            'description'  => $request->description,
            'price'        => $request->price,
            'availability' => $request->availability,
            'image'        => $imageName,
        ]);

        return redirect()->route('books.index')
            ->with('success', 'Book added successfully.');
    }

    public function show($id)
    {
        $book = Book::with('category')->findOrFail($id);

        return view('books.show', compact('book'));
    }

    public function edit($id)
    {
        $book       = Book::findOrFail($id);
        $categories = Category::all();

        return view('books.edit', compact('book', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'category_id'  => 'required',
            'title'        => 'required|string|max:255',
            'author'       => 'required|string|max:255',
            'description'  => 'required|string',
            'price'        => 'required|numeric|min:0',
            'availability' => 'required',
            'image'        => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
        ]);

        $book      = Book::findOrFail($id);
        $imageName = $book->image;

        if ($request->hasFile('image')) {

            if ($book->image) {
                Storage::disk('public')->delete($book->image);
            }

            $imageName = $request->file('image')
                                 ->store('books', 'public');
        }

        $book->update([
            'category_id'  => $request->category_id,
            'title'        => $request->title,
            'author'       => $request->author,
            'description'  => $request->description,
            'price'        => $request->price,
            'availability' => $request->availability,
            'image'        => $imageName,
        ]);

        return redirect()->route('books.index')
            ->with('success', 'Book updated successfully.');
    }

    public function destroy($id)
    {
        $book = Book::findOrFail($id);

        if ($book->image) {
            Storage::disk('public')->delete($book->image);
        }

        $book->delete();

        return redirect()->route('books.index')
            ->with('success', 'Book deleted successfully.');
    }
}