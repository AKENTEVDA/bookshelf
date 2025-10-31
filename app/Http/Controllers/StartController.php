<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Category;

class StartController extends Controller
{
    public function index()
    {
        $users = User::with('books')->get();
        return view("index", ['users' => $users]);
    }
    public function books()
    {
        $books = Book::with('categories')->get();
        dd($books);
    }
    public function categories()
    {
        $categories = Category::with('books')->get();
        dd($categories);
    }
}
