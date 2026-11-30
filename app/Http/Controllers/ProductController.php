<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\SaleItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    // Display all products
    public function index()
    {
        $products = Product::orderBy('created_at', 'desc')->get();

        return view('products.index', compact('products'));
    }

    // Show create product form
    public function create()
    {
        return view('products.create');
    }

    // Generate a unique product SKU
    private function generateSKU()
    {
        do {
            $sku = 'SKU-' . strtoupper(Str::random(8));
        } while (Product::where('sku', $sku)->exists());

        return $sku;
    }

    // Save a new product
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|min:2|max:100',
            'price' => 'required|numeric|gt:0',
            'stock_quantity' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ], [
            'name.required' => 'Product name is required.',
            'name.min' => 'Product name must be at least 2 characters.',
            'name.max' => 'Product name cannot exceed 100 characters.',
            'price.required' => 'Price is required.',
            'price.numeric' => 'Price must be a number.',
            'price.gt' => 'Price must be greater than 0.',
            'stock_quantity.required' => 'Stock quantity is required.',
            'stock_quantity.integer' => 'Stock quantity must be a whole number.',
            'stock_quantity.min' => 'Stock quantity cannot be negative.',
            'image.image' => 'The uploaded file must be an image.',
            'image.mimes' => 'Image must be JPG, JPEG, or PNG.',
            'image.max' => 'The image must not exceed 2MB.',
        ]);

        $imageName = null;

        // Upload product image
        if ($request->hasFile('image')) {
            $uploadPath = public_path('uploads/products');

            File::ensureDirectoryExists($uploadPath);

            $image = $request->file('image');

            $imageName = time() . '_' . uniqid() . '.' .
                $image->getClientOriginalExtension();

            $image->move($uploadPath, $imageName);
        }

        // Create product with automatically generated SKU
        Product::create([
            'sku' => $this->generateSKU(),
            'name' => $validated['name'],
            'price' => $validated['price'],
            'stock_quantity' => $validated['stock_quantity'],
            'image' => $imageName,
            'created_at' => now(),
        ]);

        return redirect('/products')
            ->with('success', 'Product added successfully.');
    }

    // Show edit product form
    public function edit($id)
    {
        $product = Product::findOrFail($id);

        return view('products.edit', compact('product'));
    }

    // Update an existing product
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|min:2|max:100',
            'price' => 'required|numeric|gt:0',
            'stock_quantity' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ], [
            'name.required' => 'Product name is required.',
            'name.min' => 'Product name must be at least 2 characters.',
            'name.max' => 'Product name cannot exceed 100 characters.',
            'price.required' => 'Price is required.',
            'price.numeric' => 'Price must be a number.',
            'price.gt' => 'Price must be greater than 0.',
            'stock_quantity.required' => 'Stock quantity is required.',
            'stock_quantity.integer' => 'Stock quantity must be a whole number.',
            'stock_quantity.min' => 'Stock quantity cannot be negative.',
            'image.image' => 'The uploaded file must be an image.',
            'image.mimes' => 'Image must be JPG, JPEG, or PNG.',
            'image.max' => 'The image must not exceed 2MB.',
        ]);

        $data = [
            'name' => $validated['name'],
            'price' => $validated['price'],
            'stock_quantity' => $validated['stock_quantity'],
        ];

        // Replace image if a new image is uploaded
        if ($request->hasFile('image')) {
            $uploadPath = public_path('uploads/products');

            File::ensureDirectoryExists($uploadPath);

            // Delete previous image
            if ($product->image) {
                $oldImage = $uploadPath . '/' . $product->image;

                if (File::exists($oldImage)) {
                    File::delete($oldImage);
                }
            }

            $image = $request->file('image');

            $imageName = time() . '_' . uniqid() . '.' .
                $image->getClientOriginalExtension();

            $image->move($uploadPath, $imageName);

            $data['image'] = $imageName;
        }

        // Existing SKU remains unchanged
        $product->update($data);

        return redirect('/products')
            ->with('success', 'Product updated successfully.');
    }

    // Delete a product
    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        // Check sale_items instead of sales
        $hasSales = SaleItem::where('product_id', $product->id)->exists();

        if ($hasSales) {
            return redirect('/products')
                ->with(
                    'error',
                    'This product cannot be deleted because it has sales records.'
                );
        }

        // Delete product image
        if ($product->image) {
            $imagePath = public_path(
                'uploads/products/' . $product->image
            );

            if (File::exists($imagePath)) {
                File::delete($imagePath);
            }
        }

        // Delete product
        $product->delete();

        return redirect('/products')
            ->with('success', 'Product deleted successfully.');
    }
}
