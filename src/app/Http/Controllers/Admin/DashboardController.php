<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Property;
use App\Models\User;
use App\Models\Inquiry;
use App\Models\Wishlist;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'properties' => Property::count(),
            'users' => User::where('role', 'user')->count(),
            'inquiries' => Inquiry::count(),
            'wishlists' => Wishlist::count(),
        ];

        $recentInquiries = Inquiry::with('property', 'user')->latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentInquiries'));
    }
}
