<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Http\Requests\StoreBookRequest;
use App\Http\Requests\UpdateBookRequest;
use App\Models\Phone;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Category;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Category::all();
        return view('Welcome', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $req)
    {
        $nama = $req->file('gambar')->getClientOriginalName();
        $req->file('gambar')->storeAs('/Images', $nama);

        $validated = $req->validate([
            'title' => 'required',
            'author' => 'required',
            'publisher' => 'required',
            'year' => 'required',
        ],[
            'title.required' => 'the title must be filled with a valid one',
        ]);

        if($validated){
            Book::create([
                'title' => $req->title,
                'author' => $req->author,
                'publisher' => $req->publisher,
                'year' => $req->year,
                'category_id' => $req->category_id,
                'book_gambar' => $nama,
            ]);
        }


        return back();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreBookRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show()
    {
        // $books = DB::table('books')->join('categories', 'books.category_id', '-', 'categories.id')->get();
        // $books = DB::table('books')->where('author', 'JK Rowling')->orderBy('created_at')->get();
        $books = Book::paginate(10);
        // dd($books);
        return view('list', compact('books'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $book = Book::findOrFail($id);
        return view('update', compact('book'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update($id, Request $req)
    {
        Book::findOrFail($id)->update([
            'title' => $req->title,
            'author' => $req->author,
            'publisher' => $req->publisher,
            'year' => $req->year,
        ]);

        $books = Book::all();
        return view('list', compact('books'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        Book::destroy($id);
        return back();
    }
}
