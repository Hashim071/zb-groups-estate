<?php

namespace App\Http\Controllers\Admin\Inquiry;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use App\Traits\BulkDeletable;
use Illuminate\Http\Request;

class InquiryController extends Controller
{
    use BulkDeletable;

    protected function getModelClass()
    {
        return Inquiry::class;
    }
    // Sabhi inquiries list karne ke liye
    public function index()
    {
        $inquiries = Inquiry::with('property')->latest()->paginate(10);
        return view('admin.inquiries.all_inquiries', compact('inquiries'));
    }

    // Inquiry ka status update karne ke liye (e.g. New -> Contacted)
    public function updateStatus(Request $request, Inquiry $inquiry)
    {
        $request->validate([
            'status' => 'required|in:new,contacted,resolved',
        ]);

        $inquiry->update(['status' => $request->status]);

        return redirect()->back()->with('success', 'Inquiry status updated successfully.');
    }

    // Inquiry delete karne ke liye
    public function destroy(Inquiry $inquiry)
    {
        $inquiry->delete();

        return redirect()->back()->with('success', 'Inquiry deleted successfully.');
    }
}
