<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $data_toko = [
            'nama_toko' => 'Kedai Berpikir',
            'alamat'    => 'Jl. Telekomunikasi No. 1, Bandung',
            'type'      => 'Aktif'
        ];
        $produk = Product::all();

        return view('pages.produk.show', [
            'data_toko'   => $data_toko,
            'data_produk' => $produk,
        ]);
    }

    public function addProduct()
    {
        return view('pages.produk.add');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name_product'  => 'required|min:4|max:20',
            'stock_product' => 'required|integer|min:0',
            'price_product' => 'required|integer|min:0',
            'desc_product'  => 'required',
        ], [
            'name_product.required'  => 'Nama produk wajib diisi.',
            'name_product.min'       => 'Nama produk minimal 4 karakter.',
            'name_product.max'       => 'Nama produk maksimal 20 karakter.',
            'stock_product.required' => 'Stok produk wajib diisi.',
            'stock_product.integer'  => 'Stok produk harus berupa angka bulat.',
            'stock_product.min'      => 'Stok produk minimal 0.',
            'price_product.required' => 'Harga produk wajib diisi.',
            'price_product.integer'  => 'Harga produk harus berupa angka bulat.',
            'price_product.min'      => 'Harga produk minimal 0.',
            'desc_product.required'  => 'Deskripsi produk wajib diisi.',
        ]);

        Product::create([
            'name_product'  => $request->name_product,
            'stock_product' => $request->stock_product,
            'price_product' => $request->price_product,
            'desc_product'  => $request->desc_product,
        ]);

        return redirect('/product')->with('message', 'Data Berhasil Ditambahkan');
    }

    public function show($id)
    {
        $data = Product::findOrFail($id);
        return view('pages.produk.detail', [
            'produk' => $data
        ]);
    }

    public function edit($id)
    {
        $data = Product::findOrFail($id);
        return view('pages.produk.edit', [
            'data' => $data
        ]);
    }

    public function update($id, Request $request)
    {
        $request->validate([
            'name_product'  => 'required|min:4|max:20',
            'stock_product' => 'required|integer|min:0',
            'price_product' => 'required|integer|min:0',
            'desc_product'  => 'required',
        ]);

        Product::where('id', $id)->update([
            'name_product'  => $request->name_product,
            'stock_product' => $request->stock_product,
            'price_product' => $request->price_product,
            'desc_product'  => $request->desc_product,
        ]);

        return redirect('/product')->with('message', 'Data Berhasil Diupdate');
    }

    public function destroy($id)
    {
        Product::findOrFail($id)->delete();
        return redirect('/product')->with('message', 'Data Berhasil Dihapus');
    }
}