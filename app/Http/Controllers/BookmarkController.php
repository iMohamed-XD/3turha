<?php

namespace App\Http\Controllers;

use App\Models\Perfume;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class BookmarkController extends Controller
{
    public function index() : View{
        $user = Auth::user();
        $bookmarks = $user->bookmarks()->orderBy('perfume_user_bookmark.created_at', 'desc')->paginate(6);
        return view('Bookmarks.index', compact('bookmarks'));
    }

    public function add(Perfume $perfume): RedirectResponse
    {
        $user = Auth::user();

        if ($user->bookmarks()->where('perfume_id', $perfume->id)->exists()) {
            return redirect()->back()->with('error', 'This perfume is already in your bookmarks.');
        }

        $user->bookmarks()->attach($perfume->id);

        return redirect()->back()->with('success', 'Perfume added to bookmarks successfully!');
    }

    public function remove(Perfume $perfume): RedirectResponse{
        $user = Auth::user();

        if ($user->bookmarks()->where('perfume_id', $perfume->id)->exists()) {
            $user->bookmarks()->detach($perfume->id);
            return redirect()->back()->with('success', 'Perfume removed from bookmarks successfully!');
        }
        return redirect()->back()->with('error', 'Perfume is not in your bookmarks.');
    }
}
