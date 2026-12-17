<?php

namespace App\Http\Controllers\Admin\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Inquiry;
use App\Models\Property;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProperties = Property::count();
        $forSaleCount = Property::where('type', 'sale')->count();
        $forRentCount = Property::where('type', 'rent')->count();
        $newInquiriesCount = Inquiry::where('status', 'new')->count();
        $totalCategories = Category::count();
        $recentInquiries = Inquiry::with('property')->latest()->take(6)->get();

        return view('admin.admin_dashboard', compact(
            'totalProperties',
            'forSaleCount',
            'forRentCount',
            'newInquiriesCount',
            'totalCategories',
            'recentInquiries'
        ));
    }
}
