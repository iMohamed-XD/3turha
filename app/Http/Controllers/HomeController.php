<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\Perfume;

class HomeController extends Controller
{
    public function index (): View{
        $perfumes = Perfume::latest()->limit(6)->get();
        return view('pages.index',compact('perfumes'));
    }
}
