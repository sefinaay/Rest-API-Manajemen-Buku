<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Http\Resources\ProductResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    // GET /api/products - Tampilkan semua products
    public function index()
    {
        $products = Product::latest()->paginate(5);
        return new ProductResource(true, 'List Data Products', $products);
    }

    // POST /api/products - Tambah product baru
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'image'       => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'title'       => 'required',
            'description' => 'required',
            'price'       => 'required|numeric',
            'stock'       => 'required|numeric',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        // Upload image
        $image = $request->file('image');
        $image->storeAs('public/products', $image->hashName());

        // Simpan product
        $product = Product::create([
            'image'       => $image->hashName(),
            'title'       => $request->title,
            'description' => $request->description,
            'price'       => $request->price,
            'stock'       => $request->stock,
        ]);

        return new ProductResource(true, 'Data Product Berhasil Ditambahkan!', $product);
    }

    // GET /api/products/{id} - Detail product
    public function show($id)
    {
        $product = Product::find($id);
        return new ProductResource(true, 'Detail Data Product!', $product);
    }

    // PUT /api/products/{id} - Update product
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'image'       => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'title'       => 'required',
            'description' => 'required',
            'price'       => 'required|numeric',
            'stock'       => 'required|numeric',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $product = Product::find($id);

        if ($request->hasFile('image')) {
            // Upload gambar baru
            $image = $request->file('image');
            $image->storeAs('public/products', $image->hashName());

            // Hapus gambar lama
            Storage::delete('public/products/' . basename($product->image));

            // Update dengan gambar baru
            $product->update([
                'image'       => $image->hashName(),
                'title'       => $request->title,
                'description' => $request->description,
                'price'       => $request->price,
                'stock'       => $request->stock,
            ]);
        } else {
            // Update tanpa ganti gambar
            $product->update([
                'title'       => $request->title,
                'description' => $request->description,
                'price'       => $request->price,
                'stock'       => $request->stock,
            ]);
        }

        return new ProductResource(true, 'Data Product Berhasil Diubah!', $product);
    }

    // DELETE /api/products/{id} - Hapus product
    public function destroy($id)
    {
        $product = Product::find($id);

        // Hapus gambar dari storage
        Storage::delete('public/products/' . basename($product->image));

        $product->delete();

        return new ProductResource(true, 'Data Product Berhasil Dihapus!', null);
    }
}