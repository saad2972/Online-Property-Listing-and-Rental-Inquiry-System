<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InquiryController extends Controller
{
    public function index()
    {
        $inquiries = Auth::user()->inquiries()->with('property')->latest()->paginate(10);
        return view('user.inquiries.index', compact('inquiries'));
    }

    public function store(Request $request, Property $property)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        Inquiry::create([
            'user_id' => Auth::id(),
            'property_id' => $property->id,
            'message' => $request->message,
        ]);

        return back()->with('success', 'Inquiry sent successfully!');
    }
}
