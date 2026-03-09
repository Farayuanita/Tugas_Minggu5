<?php

namespace App\Http\Controllers;

use App\Models\Outlet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OutletController extends Controller
{
    public function index()
    {
        return view('admin.outlet.index');
    }

    /**
     * Mendapatkan data menggunakan Eloquent ORM.
     */
    public function getDataEloquent(Request $request)
    {
        $query = Outlet::query();
        if ($request->status && $request->status !== 'semua') {
            $query->where('is_active', $request->status === 'true');
        }
        $outlets = $query->orderBy('name', 'asc')->get();
        return response()->json($outlets);
    }

    /**
     * Mendapatkan data menggunakan Query Builder.
     */
    public function getDataQB(Request $request)
    {
        $query = DB::table('outlets');
        if ($request->status && $request->status !== 'semua') {
            $query->where('is_active', $request->status === 'true');
        }
        $outlets = $query->orderBy('name', 'asc')->get();
            
        return response()->json($outlets);
    }

    /**
     * Menyimpan data outlet baru menggunakan Eloquent.
     */
    public function store(Request $request)
    {
        $request->validate([
            'code'     => 'required|string|max:20|unique:outlets,code',
            'name'     => 'required|string|max:255',
            'location' => 'required|string',
        ]);

        Outlet::create([
            'code'      => $request->code,
            'name'      => $request->name,
            'location'  => $request->location,
            'phone'     => $request->phone,
            'is_active' => true,
        ]);

        return response()->json(['success' => true, 'message' => 'Outlet berhasil ditambahkan!']);
    }


    public function update(Request $request, $id)
    {
        $request->validate([
            'code' => 'required|string|max:20|unique:outlets,code,' . $id,
            'name' => 'required|string|max:255',
        ]);

        $outlet = Outlet::findOrFail($id);
        $outlet->update([
            'code'      => $request->code,
            'name'      => $request->name,
            'location'  => $request->location,
            'phone'     => $request->phone,
            'is_active' => $request->status === 'true',
        ]);

        return response()->json(['success' => true, 'message' => 'Outlet diperbarui!']);
    }

    
    public function delete($id)
    {
        $outlet = Outlet::find($id);
        if ($outlet) {
            $outlet->delete();
            return response()->json(['success' => true]);
        }
        return response()->json(['success' => false], 404);
    }
}
