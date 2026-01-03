<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query();

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where('name', 'like', "%{$search}%");
        }

        $products = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('products.index', compact('products'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        // 1. Validasi dengan Pesan Bahasa Indonesia
        $request->validate([
            'name' => 'required|string|max:255|unique:products,name',
            'price' => 'required|numeric|gt:1',
            'stock' => 'required|integer|gt:1',
            'image' => 'nullable|image|max:2048',
        ], [
            // Custom Messages (Bahasa Indonesia)
            'name.required' => 'Nama produk wajib diisi!',
            'name.unique' => 'Nama produk ini sudah ada, silakan gunakan nama lain.',
            'price.required' => 'Harga jual wajib diisi!',
            'price.numeric' => 'Harga harus berupa angka.',
            'price.gt' => 'Harga harus lebih dari 1 rupiah.',
            'stock.required' => 'Stok awal wajib diisi!',
            'stock.integer' => 'Stok harus berupa angka bulat.',
            'stock.gt' => 'Stok minimal harus lebih dari 1 unit.',
            'image.image' => 'File harus berupa gambar (JPG/PNG).',
            'image.max' => 'Ukuran gambar tidak boleh lebih dari 2MB.',
        ]);

        $data = $request->all();

        // 2. Upload Gambar (Direct ke Public)
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();

            // Pindah ke public/uploads/products
            $file->move(public_path('uploads/products'), $filename);

            $data['image'] = $filename;
        }

        Product::create($data);

        return redirect()->route('products.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        // Validasi Update (Bahasa Indonesia)
        $request->validate([
            'name' => 'required|string|max:255|unique:products,name,' . $product->id,
            'price' => 'required|numeric|gt:1',
            'stock' => 'required|integer|gt:1',
            'image' => 'nullable|image|max:2048',
        ], [
            'name.required' => 'Nama produk wajib diisi!',
            'name.unique' => 'Nama produk ini sudah ada.',
            'price.required' => 'Harga jual wajib diisi!',
            'price.gt' => 'Harga harus lebih dari 1 rupiah.',
            'stock.required' => 'Stok wajib diisi!',
            'stock.gt' => 'Stok minimal harus lebih dari 1 unit.',
            'image.image' => 'File harus berupa gambar.',
            'image.max' => 'Ukuran gambar maksimal 2MB.',
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            // Hapus gambar lama
            if ($product->image && file_exists(public_path('uploads/products/' . $product->image))) {
                unlink(public_path('uploads/products/' . $product->image));
            }

            // Upload baru
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/products'), $filename);

            $data['image'] = $filename;
        }

        $product->update($data);

        return redirect()->route('products.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product)
    {
        if ($product->image && file_exists(public_path('uploads/products/' . $product->image))) {
            unlink(public_path('uploads/products/' . $product->image));
        }

        $product->delete();

        return redirect()->route('products.index')->with('success', 'Produk berhasil dihapus.');
    }
}