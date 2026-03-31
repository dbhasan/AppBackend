<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Exception;

class SupplierController extends Controller
{
    /**
     * Display a paginated listing of suppliers.
     */
    public function indexSupplier(Request $request)
    {
        $search  = $request->query('search');
        $perPage = $request->query('per_page', 10);

        $suppliers = Supplier::when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'LIKE', "%$search%")
                      ->orWhere('phone', 'LIKE', "%$search%");
                });
            })
            ->orderBy('id', 'desc')
            ->paginate($perPage);

        return response()->json([
            'status'   => true,
            'data'     => $suppliers,
        ], 200);
    }

    /**
     * Store a newly created supplier.
     */
    public function storeSupplier(Request $request)
    {
        $request->validate([
            'name'      => 'required|string|max:255',
            'company'   => 'required|string|max:255',
            'phone'     => ['required','regex:/^01[3-9]\d{8}$/','unique:suppliers,phone'],
            'nid'       => ['nullable','digits_between:10,17','unique:customers,nid'],
            'address'   => 'nullable|string|max:255',
        ]);

        try {
            $supplier = Supplier::create([
                'name'      => $request->name,
                'company'   => $request->company,
                'phone'     => $request->phone,
                'nid'       => $request->nid,
                'address'   => $request->address,
                'status'    => 'Active',
            ]);

            return response()->json([
                'status'  => true,
                'message' => 'Supplier created successfully.',
                'data'    => $supplier
            ], 200);

        } catch (Exception $e) {
            Log::error('Error creating Supplier: ' . $e->getMessage());

            return response()->json([
                'status'  => false,
                'message' => 'Error creating Supplier.',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update the specified supplier.
     */
    public function updateSupplier(Request $request, $id)
    {
        $request->validate([
            'name'      => 'required|string|max:255',
            'company'   => 'required|string|max:255',
            'phone'     => ['required','regex:/^01[3-9]\d{8}$/','unique:suppliers,phone,' . $id],
            'nid'       => ['nullable','digits_between:10,17','unique:customers,nid,' . $id],
            'address'   => 'nullable|string|max:255',
            'status'    => 'required|in:Active,Inactive',
        ]);

        try {
            $supplier = Supplier::findOrFail($id);

            $supplier->update([
                'name'      => $request->name,
                'company'   => $request->company,
                'phone'     => $request->phone,
                'nid'       => $request->nid,
                'address'   => $request->address,
                'status'    => $request->status,
            ]);

            return response()->json([
                'status'  => true,
                'message' => 'Supplier updated successfully.',
                'data'    => $supplier
            ], 200);

        } catch (Exception $e) {
            Log::error('Error updating Supplier: ' . $e->getMessage());

            return response()->json([
                'status'  => false,
                'message' => 'Error updating Supplier.',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified supplier.
     */
    public function destroySupplier($id)
    {
        try {
            $supplier = Supplier::findOrFail($id);

            $supplier->delete();

            return response()->json([
                'status'  => true,
                'message' => 'Supplier deleted successfully.',
                'data'    => null
            ], 200);

        } catch (Exception $e) {
            Log::error('Error deleting Supplier: ' . $e->getMessage());

            return response()->json([
                'status'  => false,
                'message' => 'Error deleting Supplier.',
                'error'   => $e->getMessage()
            ], 500);
        }
    }
}