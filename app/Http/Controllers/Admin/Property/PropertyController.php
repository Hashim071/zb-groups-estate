<?php

namespace App\Http\Controllers\Admin\Property;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Property;
use App\Models\PropertyImage;
use App\Traits\BulkDeletable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class PropertyController extends Controller
{
    use BulkDeletable;

    protected function getModelClass()
    {
        return Property::class;
    }

    // Properties ke liye specific image folder cleanup
    public function handleBulkImageCleanup($ids)
    {
        $properties = Property::with('images')->whereIn('id', $ids)->get();

        foreach ($properties as $property) {
            foreach ($property->images as $img) {
                $imagePath = public_path('uploads/properties/' . $img->image);
                if (File::exists($imagePath)) {
                    File::delete($imagePath);
                }
            }
            // Database image records relation ke zariye cascade ya delete ho jayenge
            $property->images()->delete();
        }
    }


    // 1. All Properties List Show Karne Ke Liye
    public function index()
    {
        $properties = Property::with('category', 'images')->latest()->get();
        return view('admin.properties.all_properties', compact('properties'));
    }

    // 2. New Property Add Form Show Karne Ke Liye
    public function create()
    {
        $categories = Category::all();
        return view('admin.properties.add_properties', compact('categories'));
    }

    // 3. Property Database Me Store Karne Ke Liye
    public function store(Request $request)
    {
        // 1. Validation
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'price'       => 'required|numeric',
            'location'    => 'required|string|max:255',
            'type'        => 'required|in:sale,rent,lease,installment',
            'status'      => 'required|in:available,sold,rented,pending,inactive',
            'images.*'    => 'image|mimes:jpeg,png,jpg,webp,jfif|max:2048',
        ]);

        // 2. Property Basic Data Store karna
        $property = Property::create([
            'category_id' => $request->category_id,
            'title'       => $request->title,
            'description' => $request->description,
            'price'       => $request->price,
            'location'    => $request->location,
            'bedrooms'    => $request->bedrooms ?? 0,
            'bathrooms'   => $request->bathrooms ?? 0,
            'area'        => $request->area,
            'type'        => $request->type,
            'status'      => $request->status,
        ]);

        // 3. Multiple Images Handle Karna
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $image) {
                $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                $image->move(public_path('uploads/properties'), $imageName);

                PropertyImage::create([
                    'property_id' => $property->id,
                    'image'       => $imageName,
                    'is_primary'  => $index === 0 ? true : false,
                ]);
            }
        }

        return redirect()->route('admin.properties.index')->with('success', 'Property created successfully!');
    }

    // 4. Single Property Detail Show Karne Ke Liye
    public function show(Property $property)
    {
        $property->load('category', 'images');
        return view('admin.properties.view_properties', compact('property'));
    }

    // 5. Edit Form Show Karne Ke Liye
    public function edit(Property $property)
    {
        $property->load('images');
        $categories = Category::all();
        return view('admin.properties.edit_properties', compact('property', 'categories'));
    }

    // 6. Property Update Karne Ke Liye
    public function update(Request $request, Property $property)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'price'       => 'required|numeric',
            'location'    => 'required|string|max:255',
            'type'        => 'required|in:sale,rent,lease,installment',
            'status'      => 'required|in:available,sold,rented,pending,inactive',
            'images.*'    => 'image|mimes:jpeg,png,jpg,webp,jfif|max:2048',
        ]);

        // 1. Property Data Update
        $property->update([
            'category_id' => $request->category_id,
            'title'       => $request->title,
            'description' => $request->description,
            'price'       => $request->price,
            'location'    => $request->location,
            'bedrooms'    => $request->bedrooms ?? 0,
            'bathrooms'   => $request->bathrooms ?? 0,
            'area'        => $request->area,
            'type'        => $request->type,
            'status'      => $request->status,
        ]);

        // 2. Agar user ne specific purani images delete karne ko tick kiya hai
        if ($request->has('delete_images')) {
            $imagesToDelete = PropertyImage::whereIn('id', $request->delete_images)->get();
            foreach ($imagesToDelete as $img) {
                $imagePath = public_path('uploads/properties/' . $img->image);
                if (File::exists($imagePath)) {
                    File::delete($imagePath); // Physical file delete from folder
                }
                $img->delete(); // Database record delete
            }
        }

        // 3. Handle New Images Upload
        if ($request->hasFile('images')) {
            // Check if property has any remaining primary image
            $hasPrimary = $property->images()->where('is_primary', true)->exists();

            foreach ($request->file('images') as $index => $image) {
                $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                $image->move(public_path('uploads/properties'), $imageName);

                $isPrimary = (!$hasPrimary && $index === 0) ? true : false;

                PropertyImage::create([
                    'property_id' => $property->id,
                    'image'       => $imageName,
                    'is_primary'  => $isPrimary,
                ]);
            }
        }

        return redirect()->route('admin.properties.index')->with('success', 'Property updated successfully!');
    }

    // 7. Property Delete Karne Ke Liye
    public function destroy(Request $request, Property $property)
    {
        foreach ($property->images as $img) {
            if (!empty($img->image)) {
                $imagePath = public_path('uploads/properties/' . $img->image);
                if (File::exists($imagePath)) {
                    File::delete($imagePath);
                }
            }
            $img->delete();
        }

        $property->delete();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'status'  => true,
                'message' => 'Property deleted successfully!',
            ]);
        }

        return redirect()->route('admin.properties.index')
            ->with('success', 'Property deleted successfully!');
    }
}
