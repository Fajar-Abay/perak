<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Kategori;
use App\Models\Harga;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $kategoris = Kategori::all();
        // Ambil products dengan relasi kategori dan harga
        $products = Product::with(['kategori', 'harga'])->latest()->get();
        return view('admin.product.index', compact('products', 'kategoris'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'harga_id' => 'required|exists:hargas,id', // validasi relasi harga
            'stok' => 'required|numeric',
            'kategori_id' => 'required|exists:kategoris,id',
            'deskripsi' => 'nullable|string',
            'gambar' => 'nullable|image|max:2048',
        ]);

        $data = $request->only(['nama', 'harga_id', 'stok', 'kategori_id', 'deskripsi']);

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar')->store('produk', 'public');
            $data['gambar'] = $file;
        }

        Product::create($data);

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil ditambahkan!');
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'harga_id' => 'required|exists:hargas,id', // validasi relasi harga
            'stok' => 'required|numeric',
            'kategori_id' => 'required|exists:kategoris,id',
            'deskripsi' => 'nullable|string',
            'gambar' => 'nullable|image|max:2048',
        ]);

        $data = $request->only(['nama', 'harga_id', 'stok', 'kategori_id', 'deskripsi']);

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar')->store('produk', 'public');
            $data['gambar'] = $file;
        }

        $product->update($data);

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil diperbarui!');
    }

    public function destroy(Product $product)
    {
        // Jika ada gambar, hapus file gambarnya
        if ($product->gambar) {
            \Storage::disk('public')->delete($product->gambar);
        }

        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil dihapus!');
    }
}
