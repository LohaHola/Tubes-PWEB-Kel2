<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    // Public: show all products to visitors
    public function publicIndex()
    {
        $products = Product::all();
        return view('user.produk', compact('products'));
    }

    // Public: show single product detail to visitors
    public function show($id)
    {
        $product = Product::findOrFail($id);
        return view('user.detail', compact('product'));
    }

    // Admin: list all products
    public function index()
    {
        $products = Product::latest()->get();
        return view('admin.products.index', compact('products'));
    }

    // Admin: show create form
    public function create()
    {
        return view('admin.products.create');
    }

    // Admin: save new product
    public function store(Request $request)
    {
        $request->validate([
            'nama'     => 'required|string|max:255',
            'harga'    => 'required|integer|min:0',
            'deskripsi'=> 'required|string',
            'stok'     => 'required|integer|min:0',
            'gambar'   => 'nullable|image|max:2048',
        ]);

        $data = $request->only(['nama', 'harga', 'deskripsi', 'stok']);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('products', 'public');
        }

        Product::create($data);

        return redirect()->route('products.index')
                         ->with('success', 'Produk berhasil ditambahkan!');
    }

    // Admin: show edit form
    public function edit(Product $product)
    {
        return view('admin.products.edit', compact('product'));
    }

    // Admin: save edited product
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'nama'     => 'required|string|max:255',
            'harga'    => 'required|integer|min:0',
            'deskripsi'=> 'required|string',
            'stok'     => 'required|integer|min:0',
            'gambar'   => 'nullable|image|max:2048',
        ]);

        $data = $request->only(['nama', 'harga', 'deskripsi', 'stok']);

        if ($request->hasFile('gambar')) {
            if ($product->gambar) {
                Storage::disk('public')->delete($product->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('products', 'public');
        }

        $product->update($data);

        return redirect()->route('products.index')
                         ->with('success', 'Produk berhasil diperbarui!');
    }

    // Admin: delete product
    public function destroy(Product $product)
    {
        if ($product->gambar) {
            Storage::disk('public')->delete($product->gambar);
        }
        $product->delete();

        return redirect()->route('products.index')
                         ->with('success', 'Produk berhasil dihapus!');
    }
}
