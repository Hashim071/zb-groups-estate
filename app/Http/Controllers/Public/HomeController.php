<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use App\Models\Property;
use Illuminate\Http\Request;
class HomeController extends Controller
{
    public function index()
    {
        // Database se latest properties fetch karna (e.g., 4 properties)
        $properties = Property::with('images')->latest()->take(4)->get();
        return view('public.home', compact('properties'));
    }
    public function propertyDetail(string $id)
    {
        $property = Property::with(['images', 'category'])->findOrFail($id);            $relatedProperties = Property::with(['images', 'category'])
                                    ->where('category_id', $property->category_id)
                                    ->where('id', '!=', $property->id)
                                    ->take(3)
                                    ->get();

        return view('public.property.property_detail', compact('property', 'relatedProperties'));
    }
    public function inquiry(Request $request)
    {
        $validated = $request->validate([
            'property_id' => ['nullable', 'exists:properties,id'],
            'name'        => ['required', 'string', 'max:120'],
            'email'       => ['required', 'email', 'max:150'],
            'phone'       => ['required', 'string', 'max:30'],
            'message'     => ['required', 'string', 'max:3000'],
        ]);

        $inquiry = Inquiry::create([
            'property_id' => $validated['property_id'] ?? null,
            'name'        => $validated['name'],
            'email'       => $validated['email'],
            'phone'       => $validated['phone'],
            'message'     => $validated['message'],
            'status'      => 'new',
        ]);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success'    => true,
                'message'    => 'Your message has been delivered! Our team will contact you shortly.',
                'inquiry_id' => $inquiry->id,
            ], 201);
        }

        return back()->with('inquiry_submitted', 'AYour message has been delivered! Our team will contact you shortly.');
    }
}
