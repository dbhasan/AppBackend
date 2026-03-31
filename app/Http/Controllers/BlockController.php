<?php

namespace App\Http\Controllers;

use App\Models\Block;
use App\Models\Chamber;
use App\Models\Floor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Exception;

class BlockController extends Controller
{
    /**
     * Display a paginated listing of blocks.
     */
    public function indexBlock(Request $request)
    {
        $search = $request->query('search');
        $perPage = $request->query('per_page', 10);

        // Load all chambers and floors for dropdowns or relations
        $chambers = Chamber::all();
        $floors = Floor::all();

        $blocks = Block::when($search, function ($query, $search) {
            return $query
                ->where('name', 'LIKE', "%$search%")
                ->orWhere('capacity', 'LIKE', "%$search%")
                ->orWhereHas('chamber', function ($q) use ($search) {
                    $q->where('name', 'LIKE', "%$search%");
                })
                ->orWhereHas('floor', function ($q) use ($search) {
                    $q->where('name', 'LIKE', "%$search%");
                });
        })
            ->with('chamber:id,name', 'floor:id,name')
            ->orderBy('id', 'desc')
            ->paginate($perPage);

        return response()->json([
            'status'   => true,
            'data'     => $blocks,
            'chambers' => $chambers,
            'floors'   => $floors,
        ], 200);
    }

    /**
     * Store a newly created block in storage.
     */
    public function storeBlock(Request $request)
    {
        $request->validate([
            'chamber_id' => 'required|exists:chambers,id',
            'floor_id'   => 'required|exists:floors,id',
            'name'       => 'required|string|max:255',
            'capacity'   => 'nullable|integer|min:0',
        ]);

        try {
            $block = Block::create([
                'chamber_id' => $request->chamber_id,
                'floor_id'   => $request->floor_id,
                'name'       => $request->name,
                'capacity'   => $request->capacity,
                'status'     => 'active',
            ]);

            return response()->json([
                'status'  => true,
                'message' => 'Block created successfully.',
                'data'    => $block,
            ], 200);
        } catch (Exception $e) {
            Log::error('Error creating Block: ' . $e->getMessage());
            return response()->json([
                'status'  => false,
                'message' => 'Error creating Block.',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update the specified block in storage.
     */
    public function updateBlock(Request $request, $id)
    {
        $request->validate([
            'chamber_id' => 'required|exists:chambers,id',
            'floor_id'   => 'required|exists:floors,id',
            'name'       => 'required|string|max:255',
            'capacity'   => 'nullable|integer|min:0',
            'status'     => 'required|in:Active,Inactive',
        ]);

        try {
            $block = Block::findOrFail($id);
            $block->update([
                'chamber_id' => $request->chamber_id,
                'floor_id'   => $request->floor_id,
                'name'       => $request->name,
                'capacity'   => $request->capacity,
                'status'     => $request->status,
            ]);

            return response()->json([
                'status'  => true,
                'message' => 'Block updated successfully.',
                'data'    => $block,
            ], 200);
        } catch (Exception $e) {
            Log::error('Error updating Block: ' . $e->getMessage());
            return response()->json([
                'status'  => false,
                'message' => 'Error updating Block.',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Remove the specified block from storage.
     */
    public function destroyBlock($id)
    {
        try {
            $block = Block::findOrFail($id);
            $block->delete();

            return response()->json([
                'status'  => true,
                'message' => 'Block deleted successfully.',
                'data'    => null,
            ], 200);
        } catch (Exception $e) {
            Log::error('Error deleting Block: ' . $e->getMessage());
            return response()->json([
                'status'  => false,
                'message' => 'Error deleting Block.',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }
}
