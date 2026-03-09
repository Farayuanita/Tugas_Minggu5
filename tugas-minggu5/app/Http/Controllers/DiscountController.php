<?php

namespace App\Http\Controllers;

use App\Models\Discount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DiscountController extends Controller
{
    public function index()
    {
        return view('admin.diskon.index');
    }

    /**
     * Mendapatkan data menggunakan Eloquent ORM.
     */
    public function getDataEloquent(Request $request)
    {
        $query = Discount::with('products');

        if ($request->status && $request->status !== 'semua') {
            $query->where('status', $request->status);
        }

        if ($request->target_type && $request->target_type !== 'semua_jenis') {
            $query->where('target_type', $request->target_type);
        }

        $discounts = $query->orderBy('created_at', 'desc')->get();
            
        return response()->json($discounts);
    }

    /**
     * Mendapatkan data menggunakan Query Builder.
     */
    public function getDataQB(Request $request)
    {
        $query = DB::table('discounts');

        if ($request->status && $request->status !== 'semua') {
            $query->where('status', $request->status);
        }

        if ($request->target_type && $request->target_type !== 'semua_jenis') {
            $query->where('target_type', $request->target_type);
        }

        $discounts = $query->orderBy('created_at', 'desc')->get();
        
        foreach($discounts as $d) {
            $d->products = DB::table('products')
                ->join('discount_product', 'products.id', '=', 'discount_product.product_id')
                ->where('discount_product.discount_id', $d->id)
                ->select('products.*')
                ->get();
        }

        return response()->json($discounts);
    }

    /**
     * Menyimpan data diskon baru (menggunakan Eloquent).
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'percentage'  => 'required|numeric|min:1|max:100',
            'start_date'  => 'required|date',
            'end_date'    => 'required|date|after_or_equal:start_date',
            'target_type' => 'required|in:semua_produk,produk_spesifik',
        ]);

        $discount = Discount::create([
            'name'        => $request->name,
            'percentage'  => $request->percentage,
            'start_date'  => $request->start_date . ' ' . ($request->start_time ?? '00:00:00'),
            'end_date'    => $request->end_date . ' ' . ($request->end_time ?? '23:59:59'),
            'target_type' => $request->target_type,
            'status'      => 'Aktif',
        ]);

        if ($request->target_type === 'produk_spesifik' && $request->has('product_ids')) {
            $discount->products()->sync($request->product_ids);
        }

        return response()->json(['success' => true, 'message' => 'Diskon berhasil disimpan!']);
    }

    /**
     * Mencari produk berdasarkan nama atau barcode (menggunakan Query Builder).
     */
    public function searchProduct(Request $request)
    {
        $q = $request->query('q');
        
        $products = DB::table('products')
            ->where('name', 'LIKE', "%$q%")
            ->orWhere('barcode', 'LIKE', "%$q%")
            ->limit(10)
            ->get();
        
        return response()->json($products);
    }

    
    // Perbarui data diskon yang sudah ada
    public function update(Request $request, $id)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'percentage'  => 'required|numeric|min:1|max:100',
            'start_date'  => 'required|date',
            'end_date'    => 'required|date|after_or_equal:start_date',
            'target_type' => 'required|in:semua_produk,produk_spesifik',
            'status'      => 'required|in:Aktif,Nonaktif',
        ]);

        $discount = Discount::findOrFail($id);
        $discount->update([
            'name'        => $request->name,
            'percentage'  => $request->percentage,
            'start_date'  => $request->start_date . ' ' . ($request->start_time ?? '00:00:00'),
            'end_date'    => $request->end_date . ' ' . ($request->end_time ?? '23:59:59'),
            'target_type' => $request->target_type,
            'status'      => $request->status,
        ]);

        // Jika diskon cuma buat produk tertentu, sinkronkan lagi ke tabel pivot
        if ($request->target_type === 'produk_spesifik' && $request->has('product_ids')) {
            $discount->products()->sync($request->product_ids);
        } else {
            // Kalau ganti jadi Semua Produk, hapus relasi produk spesifik yang lama
            $discount->products()->detach();
        }

        return response()->json(['success' => true, 'message' => 'Diskon berhasil diperbarui!']);
    }

    public function delete($id)
    {
        $discount = Discount::find($id);
        if ($discount) {
            $discount->delete();
            return response()->json(['success' => true]);
        }
        return response()->json(['success' => false], 404);
    }
}
