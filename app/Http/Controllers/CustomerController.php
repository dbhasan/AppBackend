<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Exception;

class CustomerController extends Controller
{
    /**
     * Display a paginated listing of customers.
     */
    public function indexCustomer(Request $request)
    {
        $search = $request->query('search');
        $perPage = $request->query('per_page', 10);

        $customers = Customer::when($search, function ($query, $search) {
                return $query->where('name', 'LIKE', "%$search%")
                             ->orWhere('phone', 'LIKE', "%$search%")
                             ->orWhere('nid', 'LIKE', "%$search%");
            })
            ->orderBy('id', 'desc')
            ->paginate($perPage);

        return response()->json([
            'status'    => true,
            'data'      => $customers,
        ], 200);
    }

    /**
     * Store a newly created customer in storage.
     */
    public function storeCustomer(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'father'  => 'required|string|max:255',
            'phone'   => ['required','regex:/^01[3-9]\d{8}$/','unique:customers,phone'],
            'nid'     => ['nullable','digits_between:10,17','unique:customers,nid'],
            'address' => 'nullable|string|max:255',
        ]);

        try {
            $customer = Customer::create([
                'name'    => $request->name,
                'father'  => $request->father,
                'phone'   => $request->phone,
                'nid'     => $request->nid,
                'address' => $request->address,
                'status'  => 'active',
            ]);

            return response()->json([
                'status'  => true,
                'message' => 'Customer created successfully.',
                'data'    => $customer
            ], 200);
        } catch (Exception $e) {
            Log::error('Error creating Customer: ' . $e->getMessage());

            return response()->json([
                'status'  => false,
                'message' => 'Error creating Customer.',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update the specified customer in storage.
     */
    public function updateCustomer(Request $request, $id)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'father'  => 'required|string|max:255',
            'phone'   => ['required','regex:/^01[3-9]\d{8}$/','unique:customers,phone,' . $id],
            'nid'     => ['nullable','digits_between:10,17','unique:customers,nid,' . $id],
            'address' => 'nullable|string|max:255',
            'status'  => 'required|in:Active,Inactive',
        ]);

        try {
            $customer = Customer::findOrFail($id);

            $customer->update([
                'name'    => $request->name,
                'father'  => $request->father,
                'phone'   => $request->phone,
                'nid'     => $request->nid,
                'address' => $request->address,
                'status'  => $request->status,
            ]);

            return response()->json([
                'status'  => true,
                'message' => 'Customer updated successfully.',
                'data'    => $customer
            ], 200);
        } catch (Exception $e) {
            Log::error('Error updating Customer: ' . $e->getMessage());

            return response()->json([
                'status'  => false,
                'message' => 'Error updating Customer.',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified customer from storage.
     */
    public function destroyCustomer($id)
    {
        try {
            $customer = Customer::findOrFail($id);

            if ($customer->stocks()->exists()) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Cannot delete customer. Stocks are assigned to this customer.'
                ], 409);
            }

            $customer->delete();

            return response()->json([
                'status'  => true,
                'message' => 'Customer deleted successfully.',
                'data'    => null
            ], 200);

        } catch (Exception $e) {
            Log::error('Error deleting Customer: ' . $e->getMessage());

            return response()->json([
                'status'  => false,
                'message' => 'Error deleting Customer.',
                'error'   => $e->getMessage()
            ], 500);
        }
    }
}