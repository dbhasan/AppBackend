<?php

namespace App\Http\Controllers;

use App\Models\Block;
use App\Models\Floor;
use App\Models\Chamber;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Exception;

class FloorController extends Controller
{
    /**
     * Display a paginated listing of floors.
     */
    public function indexFloor(Request $request)
    {
        $search = $request->query('search');
        $perPage = $request->query('per_page', 10);
        $chambers = Chamber::all();

        $floors = Floor::when($search, function ($query, $search) {
            return $query->where('name', 'LIKE', "%$search%");
        })
            ->with('chamber:id,name')
            ->orderBy('id', 'desc')
            ->paginate($perPage);

        return response()->json([
            'status' => true,
            'data'   => $floors,
            'chambers' => $chambers
        ], 200);
    }

    /**
     * Store a newly created floor in storage.
     */
    public function storeFloor(Request $request)
    {
        $request->validate([
            'chamber_id' => 'required|exists:chambers,id',
            'name'       => 'required|string|max:255',
        ]);

        try {
            $floor = Floor::create([
                'chamber_id' => $request->chamber_id,
                'name'       => $request->name,
                'status'     => 'active'
            ]);

            return response()->json([
                'status'  => true,
                'message' => 'Floor created successfully.',
                'data'    => $floor
            ], 200);
        } catch (Exception $e) {
            Log::error('Error creating Floor: ' . $e->getMessage());

            return response()->json([
                'status'  => false,
                'message' => 'Error creating Floor.',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update the specified floor in storage.
     */
    public function updateFloor(Request $request, $id)
    {
        $request->validate([
            'chamber_id' => 'required|exists:chambers,id',
            'name'       => 'required|string|max:255',
            'status'     => 'required|in:Active,Inactive',
        ]);

        try {
            $floor = Floor::findOrFail($id);

            $floor->update([
                'chamber_id' => $request->chamber_id,
                'name'       => $request->name,
                'status'     => $request->status,
            ]);

            return response()->json([
                'status'  => true,
                'message' => 'Floor updated successfully.',
                'data'    => $floor
            ], 200);
        } catch (Exception $e) {
            Log::error('Error updating Floor: ' . $e->getMessage());

            return response()->json([
                'status'  => false,
                'message' => 'Error updating Floor.',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified floor from storage.
     */
    public function destroyFloor($id)
    {
        try {
            $floor = Floor::findOrFail($id);

            // Check if the floor has any related blocks
            $exists = Block::where('floor_id', $floor->id)->exists();

            if ($exists) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Cannot delete! Floor has related blocks.',
                    'data'    => null
                ], 409); // HTTP 409 Conflict
            }

            $floor->delete();

            return response()->json([
                'status'  => true,
                'message' => 'Floor deleted successfully.',
                'data'    => null
            ], 200);
        } catch (Exception $e) {
            Log::error('Error deleting Floor: ' . $e->getMessage());

            return response()->json([
                'status'  => false,
                'message' => 'Error deleting Floor.',
                'error'   => $e->getMessage()
            ], 500);
        }
    }



    public function floorByChamber(Request $request)
    {
        try {

            $floors = Floor::where('chamber_id', $request->chamber_id)->get();
            return response()->json([
                'status' => true,
                'data'   => $floors
            ], 200);
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    // public function blockByFloor(Request $request)
    // {
    //     try {

    //         $blocks = Block::where('floor_id', $request->floor_id)->get();
    //         return response()->json([
    //             'status' => true,
    //             'data'   => $blocks
    //         ], 200);
    //     } catch (\Throwable $th) {
    //         throw $th;
    //     }
    // }
}
