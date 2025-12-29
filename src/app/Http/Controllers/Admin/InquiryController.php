<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use Illuminate\Http\Request;

class InquiryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $inquiries = Inquiry::with('user', 'property')->latest()->paginate(10);
        return view('admin.inquiries.index', compact('inquiries'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Inquiry $inquiry)
    {
        $inquiry->load('user', 'property');
        return view('admin.inquiries.show', compact('inquiry'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Inquiry $inquiry)
    {
        $request->validate([
            'response' => 'required|string',
        ]);

        $inquiry->update([
            'response' => $request->response,
            'status' => 'responded',
        ]);

        // Optional: Send Email Notification here (e.g. Mail::to($inquiry->user)->send(...))

        return redirect()->route('admin.inquiries.show', $inquiry)->with('success', 'Response sent successfully.');
    }
}
