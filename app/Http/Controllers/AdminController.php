<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\User;
use App\Models\Book;
use App\Models\Borrow;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;
use illuminate\Support\Facades\Auth;
class AdminController extends Controller
{
    public function index()
    {
        if (Auth::id()) {
            $usertype = Auth::user()->usertype;

            if ($usertype == 'admin') {
                $user = User::all()->count();
                $book = Book::all()->count();
                $borrow = Borrow::where('status', 'Approved')->count();
                $returned = Borrow::where('status', 'Returned')->count();
                return view('admin.index', compact('user', 'book', 'borrow', 'returned'));


            } else if ($usertype == 'user') {
                $data = Book::all();
                return view('home.index', compact('data'));
            } else {
                return redirect()->back();
            }
        }

    }


    public function category_page()
    {
        $data = Category::all();
        return view('admin.category', compact('data'));
    }
    public function add_category(Request $request)
    {
        $data = new Category;
        $data->cat_title = $request->category;
        $data->save();
        return redirect()->back()->with('message', 'Category added successfully');
    }
    public function cat_delete($id)
    {
        $data = Category::find($id);
        $data->delete();
        return redirect()->back()->with('message', 'Category deleted successfully');
    }
    public function edit_category($id)
    {
        $data = Category::find($id);
        return view('admin.edit_category', compact('data'));
    }
    public function update_category(Request $request, $id)
    {
        $data = Category::find($id);
        $data->cat_title = $request->cat_name;
        $data->save();
        return redirect('/category_page')->with('message', 'Category updated successfully');
    }
    public function add_book()
    {
        $data = Category::all();
        return view('admin.add_book', compact('data'));
    }
    public function store_book(Request $request)
    {
        $book = new Book;
        $book->title = $request->title;
        $book->author = $request->author;
        $book->price = $request->price;
        $book->description = $request->description;
        $book->quantity = $request->quantity;
        $book->category_id = $request->category;

        if ($request->hasFile('book_img')) {
            $file = $request->file('book_img');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('books', $filename, 'public');
            $book->book_img = 'books/' . $filename;
        }

        if ($request->hasFile('author_img')) {
            $file = $request->file('author_img');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('authors', $filename, 'public');
            $book->author_img = 'authors/' . $filename;
        }

        $book->save();

        return redirect()->back()->with('message', 'Book added successfully');
    }
    public function show_book()
    {
        $categories = Category::all();
        $books = Book::all();
        return view('admin.show_book', compact('books', 'categories'));
    }
    public function book_delete($id)
    {
        $book = Book::find($id);
        if ($book) {
            // Keep the book and author images so the record can be restored with its images.
            $book->delete();
            return redirect()->back()->with('message', 'Book deleted successfully');
        } else {
            return redirect()->back()->with('error', 'Book not found');
        }
    }
    public function edit_book($id)
    {
        $data = Book::find($id);
        $category = Category::all();
        return view('admin.edit_book', compact('data', 'category'));
    }
    public function update_book(Request $request, $id)
    {
        $book = Book::find($id);
        $book->title = $request->title;
        $book->author = $request->author;
        $book->price = $request->price;
        $book->description = $request->description;
        $book->quantity = $request->quantity;
        $book->category_id = $request->category;

        if ($request->hasFile('book_img')) {
            // Delete old book image
            if ($book->book_img) {
                Storage::disk('public')->delete($book->book_img);
            }
            // Store new book image
            $file = $request->file('book_img');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('books', $filename, 'public');
            $book->book_img = 'books/' . $filename;
        }

        if ($request->hasFile('author_img')) {
            // Delete old author image
            if ($book->author_img) {
                Storage::disk('public')->delete($book->author_img);
            }
            // Store new author image
            $file = $request->file('author_img');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('authors', $filename, 'public');
            $book->author_img = 'authors/' . $filename;
        }

        $book->save();

        return redirect('/show_book')->with('message', 'Book updated successfully');
    }
    public function borrowed_books()
    {
        $borrows = Borrow::all();
        return view('admin.borrowed_books', compact('borrows'));
    }

    public function approve_book($id)
    {
        $data = Borrow::find($id);
        $status = $data->status;

        if ($status == 'Approved') {
            return redirect()->back();
        } else {
            $data->status = 'Approved';
            $data->save();

            $book = Book::find($data->book_id);
            $book->quantity = $book->quantity - 1;
            $book->save();

            return redirect()->back();
        }
    }

    public function rejected_book($id)
    {
        $data = Borrow::find($id);
        $data->status = 'Rejected';
        $data->save();
        return redirect()->back();
    }
    public function return_book($id)
    {
        $data = Borrow::find($id);
        $status = $data->status;

        if ($status == 'Returned') {
            return redirect()->back();
        } else {
            $data->status = 'Returned';
            $data->save();

            $book = Book::find($data->book_id);
            $book->quantity = $book->quantity + 1;
            $book->save();

            return redirect()->back();
        }
    }

    public function deleted_categories()
    {
        $data = Category::onlyTrashed()->get();
        return view('admin.deleted_categories', compact('data'));
    }

    public function restore_category($id)
    {
        $data = Category::withTrashed()->find($id);
        $data->restore();
        return redirect()->back()->with('message', 'Category restored successfully');
    }

    public function force_delete_category($id)
    {
        $category = Category::withTrashed()->find($id);
        if ($category) {
            $category->forceDelete();
            return redirect()->back()->with('message', 'Category permanently deleted');
        }
        return redirect()->back()->with('error', 'Category not found');
    }

    public function deleted_books()
    {
        $books = Book::onlyTrashed()->get();
        $categories = Category::all();
        return view('admin.deleted_books', compact('books', 'categories'));
    }

    public function restore_book($id)
    {
        $book = Book::withTrashed()->find($id);
        $book->restore();
        return redirect()->back()->with('message', 'Book restored successfully');
    }

    public function force_delete_book($id)
    {
        $book = Book::withTrashed()->find($id);
        if ($book) {
            if ($book->book_img) {
                Storage::disk('public')->delete($book->book_img);
            }
            if ($book->author_img) {
                Storage::disk('public')->delete($book->author_img);
            }
            $book->forceDelete();
            return redirect()->back()->with('message', 'Book permanently deleted');
        }
        return redirect()->back()->with('error', 'Book not found');
    }
}