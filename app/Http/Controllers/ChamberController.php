<?php

namespace App\Http\Controllers;

use App\Models\Chamber;
use App\Models\Floor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Exception;

class ChamberController extends Controller
{
    /**
     * Display a paginated listing of chambers.
     */
    public function indexChamber(Request $request)
    {
        $search = $request->query('search');
        $perPage = $request->query('per_page', 10);

        $chambers = Chamber::when($search, function ($query, $search) {
            return $query->where('name', 'LIKE', "%$search%");
        })
            ->orderBy('id', 'desc')
            ->paginate($perPage);

        return response()->json([
            'status' => true,
            'data'   => $chambers
        ], 200);
    }

    /**
     * Store a newly created chamber in storage.
     */
    public function storeChamber(Request $request)
    {
        $request->validate([
            'name'   => 'required|string|max:255',
        ]);

        try {
            $chamber = Chamber::create([
                'name'   => $request->name,
                'status' => 'active',
            ]);

            return response()->json([
                'status'  => true,
                'message' => 'Chamber created successfully.',
                'data'    => $chamber
            ], 200);
        } catch (Exception $e) {
            Log::error('Error creating Chamber: ' . $e->getMessage());

            return response()->json([
                'status'  => false,
                'message' => 'Error creating Chamber.',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update the specified chamber in storage.
     */
    public function updateChamber(Request $request, $id)
    {
        $request->validate([
            'name'   => 'required|string|max:255',
            'status'     => 'required|in:Active,Inactive',
        ]);

        try {
            $chamber = Chamber::findOrFail($id);

            $chamber->update([
                'name'   => $request->name,
                'status' => $request->status,
            ]);

            return response()->json([
                'status'  => true,
                'message' => 'Chamber updated successfully.',
                'data'    => $chamber
            ], 200);
        } catch (Exception $e) {
            Log::error('Error updating Chamber: ' . $e->getMessage());

            return response()->json([
                'status'  => false,
                'message' => 'Error updating Chamber.',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified chamber from storage.
     */
    public function destroyChamber($id)
    {
        try {
            $chamber = Chamber::findOrFail($id);

            // Check if this chamber has related floors
            $exists = Floor::where('chamber_id', $chamber->id)->exists();

            if ($exists) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Cannot delete! Chamber has related floors.',
                    'data'    => null
                ], 409); // HTTP 409 Conflict
            }

            $chamber->delete();

            return response()->json([
                'status'  => true,
                'message' => 'Chamber deleted successfully.',
                'data'    => null
            ], 200);
        } catch (Exception $e) {
            Log::error('Error deleting Chamber: ' . $e->getMessage());

            return response()->json([
                'status'  => false,
                'message' => 'Error deleting Chamber.',
                'error'   => $e->getMessage()
            ], 500);
        }
    }
}
