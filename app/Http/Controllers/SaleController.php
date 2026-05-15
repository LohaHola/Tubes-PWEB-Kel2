<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sale;
use App\Models\Product;

class SaleController extends Controller
{
    public function store(Request $request)
    {
        $product = Product::find($request->product_id);

        // simpan penjualan
        Sale::create([
            'product_id' => $product->id,
            'jumlah_terjual' => $request->jumlah,
            'tanggal' => now(),
        ]);

        // kurangi stok otomatis
        $product->stok -= $request->jumlah;
        $product->save();

        return back();
    }
}
