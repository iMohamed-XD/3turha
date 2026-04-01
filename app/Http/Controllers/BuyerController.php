<?php

namespace App\Http\Controllers;

use App\Models\Perfume;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Models\Buyer;
use Illuminate\Support\Facades\Storage;
use App\Mail\PerfumePurchesed;
use Illuminate\Support\Facades\Mail;


class BuyerController extends Controller
{
    public function store(Request $request, Perfume $perfume): RedirectResponse
    {
        $existingBuyer = Buyer::where('perfume_id', $perfume->id)
            ->where('user_id', auth()->id())
            ->exists();
        if ($existingBuyer) {
            return redirect()->back()->with('error', 'You have already submitted a purchase request for this perfume.');
        }
        $validatedData = $request->validate([
            'fullname' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'message' => 'nullable|string',
            'location' => 'nullable|string|max:255',
            'resume' => 'required|file|mimes:pdf',
        ]);

        // Handle file upload if resume is provided
        if ($request->hasFile('resume')) {
            $resumePath = $request->file('resume')->store('resumes', 'public');
            $validatedData['resume'] = $resumePath;
        }

        // Create a new buyer record
        $buyer = new Buyer($validatedData);
        $buyer->perfume_id = $perfume->id;
        $buyer->user_id = auth()->id();
        $buyer->save();

        // Mail::to($perfume->user->email)->send(new PerfumePurchesed($buyer,$perfume));
        // Redirect back with success message
        return redirect()->back()->with('success', 'Your purchase request has been submitted successfully!');
    }
    public function destroy(Buyer $buyer): RedirectResponse
    {
        if($buyer->resume){
            Storage::delete('public/' . $buyer->resume);
        }
        $buyer->delete();
        return redirect()->back()->with('success', 'Buyer record deleted successfully!');
    }
}
