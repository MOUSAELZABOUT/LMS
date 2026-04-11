<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Borrow;
use App\Models\User;
use illuminate\Support\Facades\Auth;


class HomeController extends Controller
{
    public function index()
    {
        $data = Book::all();
        return view('home.index', compact('data'));
    }
    //
    public function book_details($id)
    {
        $data = Book::find($id);

        if (!$data) {
            abort(404);
        }

        return view('home.book_details', compact('data'));
    }
    public function borrow_books($id)
    {
        $data = Book::find($id);
        $quantity = $data->quantity;
        if ($quantity >= '1') {
            if (Auth::id()) {
                $borrow = new Borrow();
                $borrow->book_id = $id;
                $borrow->user_id = auth()->id();
                $borrow->status = 'Applied';
                $borrow->save();

                return redirect()->back()->with('success', 'A request to borrow this book has been sent. Please wait for approval.');
            } else {
                return redirect('/login')->with('error', 'Please log in to borrow this book.');
            }
        } else {
            return redirect()->back()->with('error', 'Sorry, this book is currently unavailable.');
        }
    }
    public function book_history()
    {
        if (Auth::id()) {
            $user_id = Auth::user()->id;
            $data = Borrow::where('user_id', $user_id)->get();
            return view('home.book_history', compact('data'));
        }
        return redirect()->back();
    }
    public function cancel_req($id)
    {
        $data = Borrow::find($id);
        $data->delete();

        return redirect()->back()->with('message', 'Book borrow request canceled successfully. You can restore it from Canceled Requests.');
    }
    public function explore()
    {
        $category = Category::all();
        $data = Book::all();
        return view('home.explore', compact('data','category'));
    }
    public function search(Request $request)
    {
        $category = Category::all();
        $search = $request->input('search');
        $data = Book::where('title', 'LIKE', '%' . $search . '%')
            ->orWhere('author', 'LIKE', '%' . $search . '%')
            ->orWhereHas('category', function ($query) use ($search) {
                $query->where('cat_title', 'LIKE', '%' . $search . '%');
            })
            ->get();

        return view('home.explore', compact('data', 'category'));
    }
    public function cat_search($id)
    {
        $category = Category::all();
        $data = Book::where('category_id', $id)->get();
        return view('home.explore', compact('data', 'category'));
    }

    public function canceled_requests()
    {
        if (Auth::id()) {
            $user_id = Auth::user()->id;
            $data = Borrow::onlyTrashed()->where('user_id', $user_id)->get();
            return view('home.canceled_requests', compact('data'));
        }
        return redirect()->back();
    }

    public function restore_request($id)
    {
        if (Auth::id()) {
            $user_id = Auth::user()->id;
            $data = Borrow::withTrashed()->where('user_id', $user_id)->find($id);
            if ($data) {
                $data->restore();
                return redirect()->back()->with('message', 'Request restored successfully');
            }
        }
        return redirect()->back();
    }

    public function force_delete_request($id)
    {
        if (Auth::id()) {
            $user_id = Auth::user()->id;
            $data = Borrow::withTrashed()->where('user_id', $user_id)->find($id);
            if ($data) {
                $data->forceDelete();
                return redirect()->back()->with('message', 'Request permanently deleted.');
            }
        }
        return redirect()->back();
    }
}