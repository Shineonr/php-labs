<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WorkshopType extends Model
{
    protected $fillable = ['name', 'description', 'image'];

    public function workshops(): HasMany
    {
        return $this->hasMany(Workshop::class);
    }
}
