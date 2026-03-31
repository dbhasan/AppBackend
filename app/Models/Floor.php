<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Floor extends Model
{
    use HasFactory;
    protected $fillable = [
        'id',
        'chamber_id',
        'name',
        'status',
    ];

    public function chamber()
    {
        return $this->belongsTo(Chamber::class);
    }

    public function blocks() {
        return $this->hasMany(Block::class);
    }
}
