<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\Perfume;
use Illuminate\Http\RedirectResponse as HttpRedirectResponse;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class PerfumeController extends Controller
{
    use AuthorizesRequests;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $perfumes = Perfume::paginate(6);
        return view('Perfumes.index', compact('perfumes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('Perfumes.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request) : HttpRedirectResponse
    {

        $validatedData = $request->validate([
            'name'=>'required|string|max:255',
            'description'=>'nullable|string',
            'price'=>'required|integer|min:1|max:5000',
            'discount'=>'required|numeric|min:0|max:100',
            'ingreadiants'=>'nullable|string',
            'tags'=>'string|nullable',
            'season'=>'required|string',
            'perfume_image'=>'required|image|mimes:jpeg,png,jpg,gif',
            'address'=>'nullable|string',
            'city'=>'required|string',
            'state'=>'required|string',
            'zipcode'=>'nullable|string',
            'company_name'=>'required|string',
            'company_description'=>'nullable|string',
            'contact_email'=>'required|string',
            'contact_phone'=>'nullable|string',
            'company_logo'=>'nullable|image|mimes:jpeg,png,jpg,gif',

        ]);

        $validatedData['user_id'] = auth()->user()->id ;

        if($request->hasFile('company_logo')){
            $cpath = $request->file('company_logo')->store('logos','public') ;
            $validatedData['company_logo'] = $cpath;
        }

        if($request->hasFile('perfume_image')){
            $ppath = $request->file('perfume_image')->store('perfumes','public') ;
            $validatedData['perfume_image'] = $ppath;
        }

        Perfume::create($validatedData);
        return redirect()->route('perfumes.index')->with('success', 'Perfume Added successfully!') ;
    }

    /**
     * Display the specified resource.
     */
    public function show(Perfume $perfume) : View
    {
        return view('Perfumes.show', compact('perfume')) ;
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Perfume $perfume) : View
    {
        $this->authorize('update' , $perfume);
        return view('Perfumes.edit', compact('perfume'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Perfume $perfume) : HttpRedirectResponse
    {
        $this->authorize('update' , $perfume);
        $validatedData = $request->validate([
            'name'=>'required|string|max:255',
            'description'=>'nullable|string',
            'price'=>'required|integer|min:1|max:5000',
            'discount'=>'required|numeric|min:0|max:100',
            'ingreadiants'=>'nullable|string',
            'tags'=>'string|nullable',
            'season'=>'required|string',
            'perfume_image'=>'nullable|image|mimes:jpeg,png,jpg,gif',
            'address'=>'nullable|string',
            'city'=>'required|string',
            'state'=>'required|string',
            'zipcode'=>'nullable|string',
            'company_name'=>'required|string',
            'company_description'=>'nullable|string',
            'contact_email'=>'required|string',
            'contact_phone'=>'nullable|string',
            'company_logo'=>'nullable|image|mimes:jpeg,png,jpg,gif',

        ]);

        // perfume image
        if ($request->hasFile('perfume_image')) {
            $validatedData['perfume_image'] = $request->file('perfume_image')->store('perfumes', 'public');
        } else {
            $validatedData['perfume_image'] = $request->input('existing_perfume_image');
        }

        // company logo
        if ($request->hasFile('company_logo')) {
            $validatedData['company_logo'] = $request->file('company_logo')->store('logos', 'public');
        } else {
            $validatedData['company_logo'] = $request->input('existing_company_logo');
        }

        $perfume->update($validatedData);
        return redirect()->route('perfumes.index')->with('success', 'Perfume updated successfully!') ;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Perfume $perfume) : HttpRedirectResponse
    {
        $this->authorize('delete' , $perfume);
        // Delete company logo
        if ($perfume->company_logo) {
            Storage::disk('public')->delete($perfume->company_logo);
        }

        // Delete perfume image
        if ($perfume->perfume_image) {
            Storage::disk('public')->delete($perfume->perfume_image);
        }

        $perfume->delete();

        if(request()->query('from') == 'dashboard'){
            return redirect()
            ->route('dashboard')
            ->with('success', 'Perfume deleted successfully!');
        }

        return redirect()
            ->route('perfumes.index')
            ->with('success', 'Perfume deleted successfully!');
    }

    public function search(Request $request) : View
    {
        $query = strtolower($request->input('query'));
        $perfumes = Perfume::where('name', 'like', "%$query%")
            ->orWhere('description', 'like', "%$query%")
            ->orWhere('ingreadiants', 'like', "%$query%")
            ->orWhere('tags', 'like', "%$query%")
            ->paginate(6);
        return view('Perfumes.index', compact('perfumes'));
    }
}
