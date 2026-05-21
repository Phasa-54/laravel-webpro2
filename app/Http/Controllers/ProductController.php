<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index()
    {
        $produk = Product::all();

        return view('katalog', compact('produk'));
    }
    public function create(){
        return view('tambah_produk');
    }
    public function store(Request $request){
        $validatedData  = $request->validate([
            'kode_barang' => 'required|unique:products,kode_barang|max:20',
            'nama_barang' => 'required|string|max:100',
            'kategori' => 'required|string|max:50',
            'stok_tersedia' => 'required|integer|min:0',
            'harga_satuan' => 'required|numeric|min:0',
            'satuan' => 'required|string|max:50'
                
        ],
        [
            'kode_barang.unique'=> 'Kode Barang Sudah Terdaftar',
            'required' => 'Bagian :attribute wajib diisi'   
        ]);

        Product::create($validatedData);
        return redirect('/katalog')->with('success', 'Produk berhasil ditambahkan ke katalog!');
    }
}
