<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProductRequest;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::latest();
        if ($request->filled('search')) {
            $query->where('name', 'like', '%'.$request->search.'%');
        }
        $products = $query->paginate(10)->withQueryString();
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        return view('admin.products.create');
    }

    public function store(ProductRequest $request)
    {
        $data = $request->validated();
        $data['slug'] = Product::generateUniqueSlug($data['name']);
        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            $data['image'] = $this->uploadImage($request->file('image'), 'products');
        }

        Product::create($data);

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk/Layanan berhasil ditambahkan.');
    }

    public function show(Product $product)
    {
        return view('admin.products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        return view('admin.products.edit', compact('product'));
    }

    public function update(ProductRequest $request, Product $product)
    {
        $data = $request->validated();
        $data['slug'] = Product::generateUniqueSlug($data['name'], $product->id);
        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            $this->deleteImage($product->image, 'products');
            $data['image'] = $this->uploadImage($request->file('image'), 'products');
        }

        $product->update($data);

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk/Layanan berhasil diperbarui.');
    }

    public function destroy(Product $product)
    {
        $this->deleteImage($product->image, 'products');
        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk/Layanan berhasil dihapus.');
    }

    private function uploadImage($file, string $folder): string
    {
        $name = time().'_'.$file->getClientOriginalName();
        $file->move(public_path('uploads/'.$folder), $name);
        return $name;
    }

    private function deleteImage(?string $filename, string $folder): void
    {
        if ($filename) {
            $path = public_path('uploads/'.$folder.'/'.$filename);
            if (file_exists($path)) {
                unlink($path);
            }
        }
    }
}
