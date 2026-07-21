<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::all();

        return view('admin.pages.products', compact('products'));
    }

    public function create()
    {
        return view('admin.pages.products');
    }

    public function store(Request $request)
    {
        $validated = $request->validateWithBag('storeProduct', [
            'name' => 'required|string|max:191',
            'category' => 'nullable|string|max:191',
            'price' => 'required|numeric|min:0',
            'old_price' => 'nullable|numeric|min:0',
            'rating' => 'nullable|integer|min:0|max:100',
            'badge' => 'nullable|string|max:191',
            'description' => 'required|string',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
            'hover_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'stock' => 'required|integer|min:0',
        ]);

        if ($request->hasFile('image')) {
            $validated['image_url'] = 'storage/'.$request->file('image')->store('products', 'public');
        }

        if ($request->hasFile('hover_image')) {
            $validated['hover_image_url'] = 'storage/'.$request->file('hover_image')->store('products', 'public');
        }

        unset($validated['image'], $validated['hover_image']);

        Product::create($validated);

        return redirect()->route('admin.products.index')->with('success', 'Product created successfully.');
    }

    public function show(Product $product)
    {
        return view('admin.pages.products', compact('product'));
    }

    public function edit(Product $product)
    {
        return view('admin.pages.products', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:191',
            'category' => 'nullable|string|max:191',
            'price' => 'required|numeric|min:0',
            'old_price' => 'nullable|numeric|min:0',
            'rating' => 'nullable|integer|min:0|max:100',
            'badge' => 'nullable|string|max:191',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'hover_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'stock' => 'required|integer|min:0',
        ]);

        if ($request->hasFile('image')) {
            $this->deleteUploadedImage($product->image_url);
            $validated['image_url'] = 'storage/'.$request->file('image')->store('products', 'public');
        }

        if ($request->hasFile('hover_image')) {
            $this->deleteUploadedImage($product->hover_image_url);
            $validated['hover_image_url'] = 'storage/'.$request->file('hover_image')->store('products', 'public');
        }

        unset($validated['image'], $validated['hover_image']);

        $product->update($validated);

        return redirect()->route('admin.products.index')->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product)
    {
        $this->deleteUploadedImage($product->image_url);
        $this->deleteUploadedImage($product->hover_image_url);
        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Product deleted successfully.');
    }

    private function deleteUploadedImage(?string $imagePath): void
    {
        if ($imagePath && str_starts_with($imagePath, 'storage/')) {
            Storage::disk('public')->delete(substr($imagePath, strlen('storage/')));
        }
    }
}
