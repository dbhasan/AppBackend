<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Chamber extends Model
{
    use HasFactory;
    protected $fillable = [
        'id',
        'name',
        'status',
    ];

    public function floors()
    {
        return $this->hasMany(Floor::class);
    }

    public function blocks()
    {
        return $this->hasMany(Block::class);
    }

}
