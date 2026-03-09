<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductLoss;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductLossController extends Controller
{
    public function index()
    {
        return view('admin.kerugian.index');
    }

    /**
     * Mendapatkan data menggunakan Eloquent 
     */
    public function getDataEloquent(Request $request)
    {
        $query = ProductLoss::with(['product', 'outlet']);

        if ($request->outlet_id && $request->outlet_id !== 'semua') {
            $query->where('outlet_id', $request->outlet_id);
        }

        if ($request->status && $request->status !== 'semua') {
            $query->where('status', $request->status);
        }

        $losses = $query->orderBy('created_at', 'desc')->get();
        return response()->json($losses);
    }

    /**
     * Mendapatkan data menggunakan Query Builder
     */
    public function getDataQB(Request $request)
    {
        $query = DB::table('product_losses')
            ->join('products', 'product_losses.product_id', '=', 'products.id')
            ->join('outlets', 'product_losses.outlet_id', '=', 'outlets.id')
            ->select(
                'product_losses.*', 
                'products.name as product_name', 
                'products.barcode as product_barcode', 
                'outlets.name as outlet_name'
            );

        if ($request->outlet_id && $request->outlet_id !== 'semua') {
            $query->where('product_losses.outlet_id', $request->outlet_id);
        }

        if ($request->status && $request->status !== 'semua') {
            $query->where('product_losses.status', $request->status);
        }

        $losses = $query->orderBy('product_losses.created_at', 'desc')->get();
        return response()->json($losses);
    }

    
    public function store(Request $request)
    {
        $request->validate([
            'outlet_id'  => 'required|exists:outlets,id',
            'product_id' => 'required|exists:products,id',
            'quantity'   => 'required|integer|min:1',
            'reason'     => 'required|string',
        ]);

        $product = Product::findOrFail($request->product_id);
        $lossValue = $product->buy_price * $request->quantity;

        ProductLoss::create([
            'outlet_id'  => $request->outlet_id,
            'product_id' => $request->product_id,
            'quantity'   => $request->quantity,
            'loss_value' => $lossValue,
            'reason'     => $request->reason,
            'status'     => 'Pending', 
        ]);

        return response()->json(['success' => true, 'message' => 'Data kerugian berhasil dicatat!']);
    }


    public function verify(Request $request, $id)
    {
        $loss = ProductLoss::findOrFail($id);
        $loss->update(['status' => $request->status]);
        
        return response()->json(['success' => true, 'message' => 'Status verifikasi diperbarui!']);
    }
}
