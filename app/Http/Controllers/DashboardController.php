<?php

namespace App\Http\Controllers;

use App\Models\Perfume;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View{
        $user = Auth::user();

        $perfumes = Perfume::where('user_id',$user->id)->with('buyers')->paginate(4);
        return view('dashboard.index',compact('user','perfumes'));
    }
}
