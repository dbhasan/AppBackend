<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Block extends Model
{
    use HasFactory;

    protected $fillable = [
        'chamber_id',
        'floor_id',
        'name',
        'capacity',
        'stock',
        'balance',
        'status',
    ];

    /**
     * Relationships
     */

    public function chamber()
    {
        return $this->belongsTo(Chamber::class);
    }

    public function floor()
    {
        return $this->belongsTo(Floor::class);
    }
}
